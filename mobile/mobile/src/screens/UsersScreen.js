import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { ActivityIndicator, FlatList, Pressable, RefreshControl, StyleSheet, Text, TextInput, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { api } from '../api/Client';
import { colors, fonts, space } from '../theme';
import { errorMessage, formatAngka, teks } from '../utils/permintaan';

// Endpoint yang sama dengan halaman web.
const API_URL = '/api/get-data-users';

const PERAN = [
  { value: '', label: 'Semua' },
  { value: 'admin', label: 'Administrator' },
  { value: 'developer', label: 'Developer' },
  { value: 'operator', label: 'Operator' },
];

const LABEL_PERAN = { admin: 'Administrator', developer: 'Developer', operator: 'Operator' };

/* ---------- Bagian kecil ---------- */

function Summary({ label, value, dark, loading }) {
  return (
    <View style={[styles.sum, dark && { backgroundColor: colors.ink }]}>
      <View style={styles.sumLabelRow}>
        <View style={[styles.marker, { backgroundColor: dark ? colors.red : colors.ink }]} />
        <Text style={[styles.sumLabel, dark && { color: colors.paper }]}>{label}</Text>
      </View>
      <Text style={[styles.sumValue, dark && { color: colors.paper }, loading && { opacity: 0.35 }]}>{value}</Text>
    </View>
  );
}

function RoleBadge({ peran }) {
  const admin = peran === 'admin';
  return (
    <View style={[styles.badge, admin && { backgroundColor: colors.ink, borderColor: colors.ink }]}>
      <Text style={[styles.badgeText, admin && { color: colors.paper }, !LABEL_PERAN[peran] && { color: colors.grey }]}>
        {LABEL_PERAN[peran] || peran || 'Tidak diketahui'}
      </Text>
    </View>
  );
}

function UserRow({ user }) {
  return (
    <View style={styles.row}>
      <View style={styles.rowTop}>
        <Text style={styles.userId}>#{teks(user.id)}</Text>
        <RoleBadge peran={user.peran} />
      </View>
      <Text style={styles.userName}>{teks(user.nama, '-')}</Text>
      <Text style={styles.userEmail}>{teks(user.email, '-')}</Text>
      <Text style={styles.userOpd}>{teks(user.nama_perangkat_daerah, '-')}</Text>
    </View>
  );
}

/* ---------- Layar ---------- */

export default function UsersScreen() {
  const insets = useSafeAreaInsets();

  const [semua, setSemua] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [kata, setKata] = useState('');
  const [peran, setPeran] = useState('');
  const [refreshing, setRefreshing] = useState(false);
  const req = useRef(0);

  // GET /api/get-data-users
  const muatUser = useCallback(async () => {
    const id = ++req.current;
    setLoading(true);
    setError('');
    try {
      const { data: body } = await api.get(API_URL, { headers: { Accept: 'application/json' } });
      if (id !== req.current) return;
      if (body?.status !== true) throw new Error(body?.message || 'Gagal mengambil data pengguna.');
      if (!Array.isArray(body.data)) throw new Error('Format data pengguna tidak sesuai.');
      setSemua(body.data.map((u) => ({ ...u, peran: String(u.peran || '').toLowerCase() })));
    } catch (e) {
      if (id !== req.current) return;
      // Error jaringan/HTTP dari axios ditangani errorMessage; selain itu pakai pesan sendiri.
      setError(e?.response || e?.isAxiosError ? errorMessage(e) : e?.message || 'Terjadi kesalahan saat mengambil data.');
      setSemua([]);
    } finally {
      if (id === req.current) setLoading(false);
    }
  }, []);

  useEffect(() => {
    muatUser();
  }, [muatUser]);

  const refresh = async () => {
    setRefreshing(true);
    await muatUser();
    setRefreshing(false);
  };

  const hitung = (p) => semua.filter((u) => u.peran === p).length;
  const val = (v) => (loading && semua.length === 0 ? '—' : formatAngka(v));

  const hasil = useMemo(() => {
    const q = kata.trim().toLowerCase();
    return semua.filter((u) => {
      const cocokKata =
        !q ||
        [u.nama, u.email, u.nama_perangkat_daerah].some((v) => String(v || '').toLowerCase().includes(q));
      return cocokKata && (!peran || u.peran === peran);
    });
  }, [semua, kata, peran]);

  const jumlahLabel = loading && semua.length === 0
    ? 'Memuat data...'
    : error
      ? 'Gagal memuat data'
      : hasil.length === 0
        ? 'Tidak ada data'
        : `${formatAngka(hasil.length)} pengguna ditampilkan`;

  const header = (
    <View>
      {/* Judul */}
      <Text style={styles.label}>Diskominfo · Manajemen pengguna</Text>
      <Text style={styles.title} accessibilityRole="header">
        Kelola{'\n'}pengguna.
      </Text>
      <Text style={styles.desc}>
        Informasi seluruh pengguna yang terdaftar dalam sistem pengelolaan permintaan pengembangan aplikasi perangkat
        daerah Kabupaten Lampung Utara.
      </Text>

      <Pressable
        onPress={muatUser}
        disabled={loading}
        accessibilityRole="button"
        style={({ pressed }) => [styles.refresh, loading && { opacity: 0.6 }, pressed && { backgroundColor: colors.red, borderColor: colors.red }]}
      >
        {loading ? (
          <ActivityIndicator size="small" color={colors.paper} />
        ) : (
          <Text style={styles.refreshText}>↻  Muat ulang data</Text>
        )}
      </Pressable>

      {/* Statistik */}
      <View style={styles.summary}>
        <View style={styles.sumRow}>
          <Summary dark label="Total pengguna" value={val(semua.length)} loading={loading} />
          <Summary label="Administrator" value={val(hitung('admin'))} loading={loading} />
        </View>
        <View style={styles.sumRow}>
          <Summary label="Developer" value={val(hitung('developer'))} loading={loading} />
          <Summary label="Operator" value={val(hitung('operator'))} loading={loading} />
        </View>
      </View>

      {/* Daftar + filter */}
      <View style={styles.sectionHead}>
        <Text style={styles.sectionTitle}>Daftar pengguna</Text>
        <Text style={styles.label}>{jumlahLabel}</Text>
      </View>

      <TextInput
        value={kata}
        onChangeText={setKata}
        placeholder="Cari nama, email, atau perangkat daerah..."
        placeholderTextColor={colors.grey}
        selectionColor={colors.ink}
        autoCapitalize="none"
        autoCorrect={false}
        returnKeyType="search"
        clearButtonMode="while-editing"
        style={styles.search}
      />

      <View style={styles.chips}>
        {PERAN.map((p) => {
          const on = p.value === peran;
          return (
            <Pressable
              key={p.label}
              onPress={() => setPeran(p.value)}
              accessibilityRole="button"
              accessibilityState={{ selected: on }}
              style={[styles.chip, on && styles.chipOn]}
            >
              <Text style={[styles.chipText, on && { color: colors.paper }]}>{p.label}</Text>
            </Pressable>
          );
        })}
      </View>

      {!!error && (
        <View style={styles.message} accessibilityLiveRegion="polite">
          <Text style={styles.messageText}>{error}</Text>
          <Pressable onPress={muatUser} accessibilityRole="button" style={styles.retry}>
            <Text style={styles.retryText}>Coba lagi</Text>
          </Pressable>
        </View>
      )}

      <View style={styles.ruleTop} />
    </View>
  );

  const kosong = (
    <Text style={styles.empty}>
      {loading
        ? 'Memuat data pengguna...'
        : error
          ? 'Data pengguna gagal dimuat.'
          : 'Tidak ada pengguna yang sesuai dengan pencarian.'}
    </Text>
  );

  return (
    <FlatList
      style={styles.flex}
      data={loading && semua.length === 0 ? [] : hasil}
      keyExtractor={(u, i) => String(u.id ?? i)}
      renderItem={({ item }) => <UserRow user={item} />}
      ListHeaderComponent={header}
      ListEmptyComponent={kosong}
      ListFooterComponent={
        <View style={styles.footer}>
          <Text style={styles.footerText}>DATA PENGGUNA · DISKOMINFO</Text>
          <Text style={styles.footerText}>{formatAngka(hasil.length)} pengguna</Text>
        </View>
      }
      keyboardShouldPersistTaps="handled"
      contentContainerStyle={{ paddingHorizontal: space.page, paddingTop: 32, paddingBottom: insets.bottom + 40 }}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={refresh} tintColor={colors.ink} />}
    />
  );
}

const styles = StyleSheet.create({
  flex: { flex: 1, backgroundColor: colors.paper },
  label: {
    fontFamily: fonts.bold,
    fontSize: 11,
    letterSpacing: 0.9,
    textTransform: 'uppercase',
    color: colors.ink,
  },
  title: { fontFamily: fonts.bold, fontSize: 48, lineHeight: 50, letterSpacing: -2.5, color: colors.ink, marginTop: 12 },
  desc: { fontFamily: fonts.regular, fontSize: 14, lineHeight: 24, color: colors.grey, marginTop: 16 },
  refresh: {
    height: 48,
    marginTop: 24,
    backgroundColor: colors.ink,
    borderWidth: 2,
    borderColor: colors.ink,
    alignItems: 'center',
    justifyContent: 'center',
  },
  refreshText: { fontFamily: fonts.medium, fontSize: 14, color: colors.paper },

  /* Statistik (bento) */
  summary: { marginTop: 40, backgroundColor: colors.ink, borderWidth: 1, borderColor: colors.ink, gap: 1 },
  sumRow: { flexDirection: 'row', gap: 1 },
  sum: { flex: 1, minHeight: 112, padding: 16, justifyContent: 'space-between', backgroundColor: colors.paper },
  sumLabelRow: { flexDirection: 'row', alignItems: 'center' },
  marker: { width: 9, height: 9, marginRight: 8 },
  sumLabel: { fontFamily: fonts.bold, fontSize: 11, letterSpacing: 0.9, textTransform: 'uppercase', color: colors.ink },
  sumValue: { fontFamily: fonts.bold, fontSize: 40, lineHeight: 44, letterSpacing: -2, color: colors.ink },

  /* Toolbar */
  sectionHead: { marginTop: 48, marginBottom: 14 },
  sectionTitle: { fontFamily: fonts.bold, fontSize: 24, letterSpacing: -1, color: colors.ink, marginBottom: 4 },
  search: {
    height: 48,
    paddingHorizontal: 14,
    borderWidth: 1,
    borderColor: colors.rule,
    fontFamily: fonts.regular,
    fontSize: 14,
    color: colors.ink,
  },
  chips: { flexDirection: 'row', flexWrap: 'wrap', gap: 8, marginTop: 10, marginBottom: 24 },
  chip: { height: 36, paddingHorizontal: 14, borderWidth: 1, borderColor: colors.ink, justifyContent: 'center' },
  chipOn: { backgroundColor: colors.ink },
  chipText: { fontFamily: fonts.bold, fontSize: 11, letterSpacing: 0.9, textTransform: 'uppercase', color: colors.ink },

  /* Pesan */
  message: { borderLeftWidth: 3, borderLeftColor: colors.red, backgroundColor: '#FEF2F2', padding: 16, marginBottom: 16 },
  messageText: { fontFamily: fonts.medium, fontSize: 14, lineHeight: 20, color: '#991B1B' },
  retry: { height: 40, marginTop: 12, borderWidth: 2, borderColor: colors.ink, alignItems: 'center', justifyContent: 'center' },
  retryText: { fontFamily: fonts.medium, fontSize: 14, color: colors.ink },

  /* Baris pengguna */
  ruleTop: { borderTopWidth: 2, borderTopColor: colors.ink },
  row: { paddingVertical: 18, borderBottomWidth: 1, borderBottomColor: colors.rule },
  rowTop: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' },
  userId: { fontFamily: fonts.bold, fontSize: 12, color: colors.grey },
  userName: { fontFamily: fonts.bold, fontSize: 18, letterSpacing: -0.4, color: colors.ink, marginTop: 10 },
  userEmail: { fontFamily: fonts.regular, fontSize: 13, color: colors.grey, marginTop: 2 },
  userOpd: { fontFamily: fonts.regular, fontSize: 14, color: colors.ink, marginTop: 10 },
  badge: { paddingHorizontal: 9, paddingVertical: 5, borderWidth: 1, borderColor: colors.ink },
  badgeText: { fontFamily: fonts.bold, fontSize: 10, letterSpacing: 0.9, textTransform: 'uppercase', color: colors.ink },
  empty: { fontFamily: fonts.bold, fontSize: 15, textAlign: 'center', color: colors.ink, paddingVertical: 48 },

  footer: { flexDirection: 'row', justifyContent: 'space-between', paddingTop: 16 },
  footerText: { fontFamily: fonts.regular, fontSize: 11, color: colors.grey },
});