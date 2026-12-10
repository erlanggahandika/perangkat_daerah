import { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { api } from '../api/Client';
import StatusSheet from '../components/StatusSheet';
import { useAuth } from '../context/AuthContext';
import { colors, fonts, space } from '../theme';
import { JENIS_LABEL, STATUS_COLOR, STATUS_VALID, errorMessage, formatTanggal, teks } from '../utils/permintaan';

// Peran yang boleh mengubah status. Server tetap memvalidasi (403 jika ditolak).
const PERAN_UBAH_STATUS = ['admin', 'developer'];

function Field({ index, label, children }) {
  return (
    <View style={styles.field}>
      <Text style={styles.fieldLabel}>
        <Text style={{ color: colors.red }}>{index}  </Text>
        {label}
      </Text>
      {children}
    </View>
  );
}

// `item` = data dari daftar, dipakai sebagai tampilan awal selagi detail dimuat.
export default function DetailScreen({ item, onBack, onStatusChanged }) {
  const insets = useSafeAreaInsets();
  const { user } = useAuth();
  const peran = String(user?.peran || '').toLowerCase();
  const bolehUbah = PERAN_UBAH_STATUS.includes(peran);
  const [developers, setDevelopers] = useState([]);
  const [developersFailed, setDevelopersFailed] = useState(false);
  const [sheetOpen, setSheetOpen] = useState(false);
  const [saving, setSaving] = useState(false);
  const [saveError, setSaveError] = useState('');
  const [data, setData] = useState(item);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  // GET /api/permintaan/{id}
  const load = useCallback(async () => {
    setLoading(true);
    setError('');
    try {
      const { data: body } = await api.get(`/api/permintaan/${encodeURIComponent(item.id)}`);
      setData({ ...item, ...(body?.data ?? {}) });
    } catch (e) {
      setError(errorMessage(e));
    } finally {
      setLoading(false);
    }
  }, [item]);

  useEffect(() => {
    load();
  }, [load]);

  // Daftar developer hanya untuk admin.
  useEffect(() => {
    if (peran !== 'admin') return;
    api
      .get('/api/getdeveloper')
      .then(({ data: body }) => {
        setDevelopers(Array.isArray(body?.data) ? body.data : []);
        setDevelopersFailed(false);
      })
      .catch(() => setDevelopersFailed(true));
  }, [peran]);

  const simpanStatus = async ({ penugasan, payload }) => {
    setSaving(true);
    setSaveError('');
    try {
      const aksi = penugasan ? 'penugasan' : 'status';
      await api.patch(`/api/permintaan/${encodeURIComponent(item.id)}/${aksi}`, payload);
      setSheetOpen(false);
      onStatusChanged?.();
      await load();
    } catch (e) {
      setSaveError(errorMessage(e));
    } finally {
      setSaving(false);
    }
  };

  const bukaSheet = () => {
    setSaveError('');
    setSheetOpen(true);
  };

  const statusTeks = teks(data.status);
  const st = statusTeks.toLowerCase();
  const color = STATUS_VALID.includes(st) ? STATUS_COLOR[st] : colors.grey;
  const lampiran = Array.isArray(data.lampiran) ? data.lampiran : [];

  return (
    <>
    <ScrollView
      style={styles.flex}
      contentContainerStyle={{ paddingTop: insets.top + 24, paddingBottom: insets.bottom + 40, paddingHorizontal: space.page }}
    >
      <Pressable onPress={onBack} hitSlop={12} accessibilityRole="button" style={styles.back}>
        <Text style={styles.backText}>← Kembali</Text>
      </Pressable>

      <Text style={styles.nomor}>{teks(data.nomor)}</Text>
      <Text style={styles.title} accessibilityRole="header">
        {teks(data.judul)}
      </Text>

      <View style={styles.statusRow}>
        <View style={[styles.marker, { backgroundColor: color }]} />
        <Text style={[styles.statusText, { color }]}>{statusTeks}</Text>
        {loading && <ActivityIndicator size="small" color={colors.ink} style={{ marginLeft: 12 }} />}
      </View>

      {bolehUbah && (
        <Pressable
          onPress={bukaSheet}
          accessibilityRole="button"
          accessibilityLabel="Ubah status permintaan"
          style={({ pressed }) => [styles.editBtn, pressed && { backgroundColor: colors.ink }]}
        >
          {({ pressed }) => <Text style={[styles.editText, pressed && { color: colors.paper }]}>Ubah status ↑</Text>}
        </Pressable>
      )}

      {!!error && (
        <View style={{ marginTop: 24 }}>
          <Text style={styles.error} accessibilityLiveRegion="polite">
            {error}
          </Text>
          <Pressable onPress={load} accessibilityRole="button" style={styles.retry}>
            <Text style={styles.retryText}>Coba lagi</Text>
          </Pressable>
        </View>
      )}

      <View style={styles.fields}>
        <Field index="01" label="Jenis permintaan">
          <Text style={styles.value}>{JENIS_LABEL[teks(data.jenis)] || teks(data.jenis, '-')}</Text>
        </Field>
        <Field index="02" label="Perangkat daerah">
          <Text style={styles.value}>{teks(data.perangkat_daerah, '-')}</Text>
        </Field>
        <Field index="03" label="Prioritas">
          <Text style={[styles.value, { textTransform: 'capitalize' }]}>{teks(data.prioritas, '-')}</Text>
        </Field>
        <Field index="04" label="Target tanggal">
          <Text style={styles.value}>{formatTanggal(data.target_tanggal)}</Text>
        </Field>
        <Field index="05" label="Deskripsi">
          <Text style={[styles.value, { lineHeight: 24 }]}>{teks(data.deskripsi, '-')}</Text>
        </Field>
        {lampiran.length > 0 && (
          <Field index="06" label="Lampiran">
            {lampiran.map((l, i) => (
              <Text key={String(l?.id ?? i)} style={[styles.value, { marginBottom: 4 }]}>
                {teks(l, `Lampiran ${i + 1}`)}
              </Text>
            ))}
          </Field>
        )}
      </View>
    </ScrollView>

    <StatusSheet
      visible={sheetOpen}
      data={data}
      peran={peran}
      developers={developers}
      developersFailed={developersFailed}
      saving={saving}
      error={saveError}
      onClose={() => setSheetOpen(false)}
      onSubmit={simpanStatus}
    />
    </>
  );
}

const styles = StyleSheet.create({
  flex: { flex: 1, backgroundColor: colors.paper },
  back: { alignSelf: 'flex-start', marginBottom: 40 },
  backText: { fontFamily: fonts.medium, fontSize: 14, color: colors.ink, textDecorationLine: 'underline' },
  nomor: { fontFamily: fonts.bold, fontSize: 13, letterSpacing: 0.9, color: colors.red },
  title: { fontFamily: fonts.bold, fontSize: 36, lineHeight: 40, letterSpacing: -1.6, color: colors.ink, marginTop: 12 },
  statusRow: { flexDirection: 'row', alignItems: 'center', marginTop: 20 },
  marker: { width: 9, height: 9, marginRight: 8 },
  statusText: { fontFamily: fonts.bold, fontSize: 12, letterSpacing: 0.9, textTransform: 'uppercase' },
  editBtn: {
    alignSelf: 'flex-start',
    height: 40,
    marginTop: 20,
    paddingHorizontal: 16,
    borderWidth: 2,
    borderColor: colors.ink,
    alignItems: 'center',
    justifyContent: 'center',
  },
  editText: { fontFamily: fonts.medium, fontSize: 14, color: colors.ink },
  error: { fontFamily: fonts.medium, fontSize: 14, lineHeight: 20, color: colors.red },
  retry: { height: 44, marginTop: 12, borderWidth: 2, borderColor: colors.ink, alignItems: 'center', justifyContent: 'center' },
  retryText: { fontFamily: fonts.medium, fontSize: 14, color: colors.ink },
  fields: { marginTop: 40, borderTopWidth: 2, borderTopColor: colors.ink },
  field: { paddingVertical: 18, borderBottomWidth: 1, borderBottomColor: colors.rule },
  fieldLabel: {
    fontFamily: fonts.bold,
    fontSize: 11,
    letterSpacing: 0.9,
    textTransform: 'uppercase',
    color: colors.grey,
    marginBottom: 8,
  },
  value: { fontFamily: fonts.regular, fontSize: 17, color: colors.ink },
});