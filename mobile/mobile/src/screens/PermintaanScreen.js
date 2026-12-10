import { useCallback, useEffect, useRef, useState } from 'react';
import { Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { api } from '../api/Client';
import { useAuth } from '../context/AuthContext';
import { colors, fonts, space } from '../theme';
import {
  STATUS_COLOR,
  STATUS_VALID,
  duaDigit,
  errorMessage,
  formatAngka,
  formatTanggal,
  teks,
} from '../utils/permintaan';
import TambahSheet from '../components/TambahSheet';

const PER_HALAMAN = 10;

const TABS = [
  { label: 'Semua', value: '' },
  { label: 'Diajukan', value: 'diajukan' },
  { label: 'Diverifikasi', value: 'diverifikasi' },
  { label: 'Ditolak', value: 'ditolak' },
  { label: 'Disetujui', value: 'disetujui' },
  { label: 'Dikerjakan', value: 'dikerjakan' },
  { label: 'Selesai', value: 'selesai' },
];

/* ---------- Ubin bento ---------- */

function Tile({ label, value, note, marker, onPress, active, dark, big, loading, style }) {
  const content = (
    <>
      <View style={styles.tileLabelRow}>
        <View style={[styles.marker, { backgroundColor: dark ? colors.red : marker || colors.ink }]} />
        <Text style={[styles.tileLabel, dark && { color: colors.paper }]}>{label}</Text>
      </View>
      <Text
        style={[styles.tileValue, big && styles.tileValueBig, dark && { color: colors.paper }, loading && styles.dim]}
        numberOfLines={1}
        adjustsFontSizeToFit
      >
        {value}
      </Text>
      {!!note && (
        <Text style={[styles.tileNote, dark && { color: '#BDBDBD' }, loading && styles.dim]}>{note}</Text>
      )}
      {active && <View style={[styles.activeBar, { backgroundColor: dark ? colors.paper : colors.red }]} />}
    </>
  );

  const base = [styles.tile, dark && { backgroundColor: colors.ink }, big && styles.tileBig, style];

  if (!onPress) return <View style={base}>{content}</View>;
  return (
    <Pressable
      onPress={onPress}
      accessibilityRole="button"
      accessibilityState={{ selected: !!active }}
      style={({ pressed }) => [base, pressed && { backgroundColor: dark ? colors.red : '#F3F3F3' }]}
    >
      {content}
    </Pressable>
  );
}

function Stats({ data, loading, error, status, onFilter }) {
  const n = (k) => Number(data?.[k] || 0);
  const total = n('total');
  const diajukan = n('diajukan');
  const diproses = n('diproses');
  const selesai = n('selesai');
  const ditolak = n('ditolak');
  const lainnya = Math.max(0, total - (diajukan + diproses + selesai + ditolak));
  const persen = (v) => (total > 0 ? Math.round((v / total) * 100) : 0);
  const val = (v) => (data ? formatAngka(v) : '–');

  const groups = [
    { key: 'diajukan', nama: 'Diajukan', nilai: diajukan, color: STATUS_COLOR.diajukan },
    { key: 'diproses', nama: 'Diproses', nilai: diproses, color: '#8A5300' },
    { key: 'selesai', nama: 'Selesai', nilai: selesai, color: STATUS_COLOR.selesai },
    { key: 'ditolak', nama: 'Ditolak', nilai: ditolak, color: STATUS_COLOR.ditolak },
    { key: 'lainnya', nama: 'Lainnya', nilai: lainnya, color: '#BDBDBD' },
  ].filter((g) => g.key !== 'lainnya' || g.nilai > 0);

  return (
    <View style={styles.section}>
      <View style={styles.sectionHead}>
        <Text style={styles.sectionLabel}>02 — Ringkasan</Text>
        <Text style={styles.sectionLabel}>Khusus admin</Text>
      </View>

      {!!error && (
        <Text style={styles.error} accessibilityLiveRegion="polite">
          {error}
        </Text>
      )}

      <View style={styles.bento}>
        <Tile
          dark
          big
          label="Total permintaan"
          value={val(total)}
          note="Semua status. Ketuk untuk menampilkan semua."
          active={status === ''}
          loading={loading}
          onPress={() => onFilter('')}
        />
        <View style={styles.bentoRow}>
          <Tile
            label="Diajukan"
            marker={STATUS_COLOR.diajukan}
            value={val(diajukan)}
            note={data ? `${persen(diajukan)}% dari total` : 'Menunggu verifikasi'}
            active={status === 'diajukan'}
            loading={loading}
            onPress={() => onFilter('diajukan')}
          />
          <Tile
            label="Diproses"
            marker="#8A5300"
            value={val(diproses)}
            note={data ? `${persen(diproses)}% dari total` : 'Sedang ditangani'}
            loading={loading}
          />
        </View>
        <View style={styles.bentoRow}>
          <Tile
            label="Selesai"
            marker={STATUS_COLOR.selesai}
            value={val(selesai)}
            note={data ? `${persen(selesai)}% dari total` : 'Sudah diserahkan'}
            active={status === 'selesai'}
            loading={loading}
            onPress={() => onFilter('selesai')}
          />
          <Tile
            label="Ditolak"
            marker={STATUS_COLOR.ditolak}
            value={val(ditolak)}
            note={data ? `${persen(ditolak)}% dari total` : 'Tidak dilanjutkan'}
            active={status === 'ditolak'}
            loading={loading}
            onPress={() => onFilter('ditolak')}
          />
        </View>

        <View style={[styles.tile, { minHeight: 0 }]}>
          <View style={styles.sebaranTop}>
            <View style={styles.tileLabelRow}>
              <View style={styles.marker} />
              <Text style={styles.tileLabel}>Sebaran status</Text>
            </View>
            <Text style={styles.sebaranAngka}>
              {data ? `${persen(selesai)}%` : '–'} <Text style={styles.tileNote}>selesai</Text>
            </Text>
          </View>

          <View style={styles.sebaranBar} accessibilityRole="image" accessibilityLabel="Sebaran status permintaan">
            {total > 0 &&
              groups
                .filter((g) => g.nilai > 0)
                .map((g) => <View key={g.key} style={{ flex: g.nilai, backgroundColor: g.color }} />)}
          </View>

          <View style={styles.legend}>
            {groups.map((g) => (
              <View key={g.key} style={styles.legendItem}>
                <View style={[styles.legendDot, { backgroundColor: g.color }]} />
                <Text style={styles.legendText}>
                  {g.nama} <Text style={styles.legendNum}>{formatAngka(g.nilai)}</Text>
                </Text>
              </View>
            ))}
          </View>
        </View>
      </View>
    </View>
  );
}

/* ---------- Baris permintaan ---------- */

function PriorityTag({ value }) {
  const v = teks(value).toLowerCase();
  if (!['rendah', 'sedang', 'tinggi'].includes(v)) return null;
  const fill = v === 'tinggi' ? colors.red : v === 'sedang' ? colors.ink : colors.paper;
  const border = v === 'tinggi' ? colors.red : colors.ink;
  return (
    <View style={styles.priority}>
      <View style={[styles.priorityDot, { backgroundColor: fill, borderColor: border }]} />
      <Text style={styles.metaText}>{v.charAt(0).toUpperCase() + v.slice(1)}</Text>
    </View>
  );
}

function Row({ item, onOpen }) {
  const statusTeks = teks(item.status);
  const st = statusTeks.toLowerCase();
  const color = STATUS_VALID.includes(st) ? STATUS_COLOR[st] : colors.grey;
  return (
    <View style={styles.row}>
      <View style={styles.rowTop}>
        <Text style={styles.nomor}>{teks(item.nomor)}</Text>
        <View style={styles.statusWrap}>
          <View style={[styles.marker, { backgroundColor: color }]} />
          <Text style={[styles.statusText, { color }]}>{statusTeks}</Text>
        </View>
      </View>

      <Pressable onPress={() => onOpen(item)} accessibilityRole="link">
        <Text style={styles.rowTitle}>{teks(item.judul)}</Text>
      </Pressable>
      {!!teks(item.perangkat_daerah) && <Text style={styles.rowOpd}>{teks(item.perangkat_daerah)}</Text>}

      <View style={styles.rowBottom}>
        <View style={{ flex: 1 }}>
          <PriorityTag value={item.prioritas} />
          <Text style={[styles.metaText, { color: colors.grey, marginTop: 4 }]}>
            Target {formatTanggal(item.target_tanggal)}
          </Text>
        </View>
        <Pressable
          onPress={() => onOpen(item)}
          accessibilityRole="button"
          accessibilityLabel={`Detail ${teks(item.judul)}`}
          style={({ pressed }) => [styles.detailBtn, pressed && { backgroundColor: colors.ink }]}
        >
          {({ pressed }) => <Text style={[styles.detailText, pressed && { color: colors.paper }]}>Detail →</Text>}
        </Pressable>
      </View>
    </View>
  );
}

function SkeletonRows() {
  return [0, 1, 2, 3].map((i) => (
    <View key={i} style={styles.row}>
      <View style={[styles.sk, { width: 90 }]} />
      <View style={[styles.sk, { width: '75%', height: 18, marginTop: 14 }]} />
      <View style={[styles.sk, { width: '45%', marginTop: 10 }]} />
    </View>
  ));
}

/* ---------- Layar ---------- */

export default function PermintaanScreen({ onOpen, refreshKey = 0 }) {
  const { user } = useAuth();
  const insets = useSafeAreaInsets();
  const isAdmin = String(user?.peran || '').toLowerCase() === 'admin';

  const [status, setStatus] = useState('');
  const [page, setPage] = useState(1);
  const [items, setItems] = useState([]);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  const [stats, setStats] = useState(null);
  const [statsLoading, setStatsLoading] = useState(isAdmin);
  const [statsError, setStatsError] = useState('');
  const [statsHidden, setStatsHidden] = useState(false);

  const [refreshing, setRefreshing] = useState(false);
  const [tambah, setTambah] = useState(false);
  const isOperator = String(user?.peran || '').toLowerCase() === 'operator';
  const scrollRef = useRef(null);
  const listY = useRef(0);
  const listReq = useRef(0);

  // GET /api/permintaan
  const loadList = useCallback(async () => {
    const id = ++listReq.current;
    setLoading(true);
    setError('');
    try {
      const { data: body } = await api.get('/api/permintaan', {
        params: { page, per_page: PER_HALAMAN, ...(status ? { status } : {}) },
      });
      if (id !== listReq.current) return;
      setItems(Array.isArray(body?.data) ? body.data : []);
      setTotal(Number(body?.meta?.total ?? 0));
    } catch (e) {
      if (id !== listReq.current) return;
      setItems([]);
      setError(errorMessage(e));
    } finally {
      if (id === listReq.current) setLoading(false);
    }
  }, [page, status]);

  // GET /api/data-statistik-admin (khusus admin)
  const loadStats = useCallback(async () => {
    if (!isAdmin) return;
    setStatsLoading(true);
    setStatsError('');
    try {
      const { data: body } = await api.get('/api/data-statistik-admin');
      setStats(body?.data || {});
    } catch (e) {
      if (e?.response?.status === 403) setStatsHidden(true);
      else setStatsError(errorMessage(e));
    } finally {
      setStatsLoading(false);
    }
  }, [isAdmin]);

  useEffect(() => {
    loadList();
  }, [loadList]);

  useEffect(() => {
    loadStats();
  }, [loadStats]);

  // Muat ulang saat status diubah dari halaman detail.
  const firstKey = useRef(refreshKey);
  useEffect(() => {
    if (refreshKey === firstKey.current) return;
    loadList();
    loadStats();
  }, [refreshKey, loadList, loadStats]);

  const applyStatus = (value) => {
    setStatus(STATUS_VALID.includes(value) ? value : '');
    setPage(1);
    scrollRef.current?.scrollTo({ y: listY.current, animated: true });
  };

  const refresh = async () => {
    setRefreshing(true);
    await Promise.all([loadList(), loadStats()]);
    setRefreshing(false);
  };

  const totalPages = Math.max(1, Math.ceil(total / PER_HALAMAN));
  const summary = status
    ? `${formatAngka(total)} permintaan berstatus ${status}`
    : `${formatAngka(total)} permintaan ditemukan`;

  return (
    <>
    <ScrollView
      ref={scrollRef}
      style={styles.flex}
      contentContainerStyle={{ paddingTop: 32, paddingBottom: insets.bottom + 40 }}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={refresh} tintColor={colors.ink} />}
    >
      {/* Kepala */}
      <View style={styles.page}>
        <View style={styles.topBar}>
          <Text style={styles.sectionLabel}>01 — Permintaan</Text>
        </View>
        <Text style={styles.title} accessibilityRole="header">
          Daftar{'\n'}permintaan
        </Text>
        <Text style={[styles.sectionLabel, { marginTop: 16 }]}>
          {user?.name} • {user?.peran || '-'}
        </Text>
        {!loading && !error && <Text style={styles.summary}>{summary}</Text>}
        {isOperator && (
          <Pressable onPress={() => setTambah(true)} accessibilityRole="button" style={[styles.pageBtn, { marginTop: 20, flex: 0, alignSelf: 'flex-start', paddingHorizontal: 16, minHeight: 44 }]}>
            <Text style={styles.pageBtnText}>+ Tambah permintaan</Text>
          </Pressable>
        )}
      </View>

      {/* Statistik admin */}
      {isAdmin && !statsHidden && (
        <View style={[styles.page, { marginTop: 48 }]}>
          <Stats data={stats} loading={statsLoading} error={statsError} status={status} onFilter={applyStatus} />
        </View>
      )}

      {/* Daftar */}
      <View style={[styles.page, { marginTop: 48 }]} onLayout={(e) => (listY.current = e.nativeEvent.layout.y)}>
        <View style={styles.sectionHead}>
          <Text style={styles.sectionLabel}>03 — Daftar</Text>
          <Text style={styles.sectionLabel}>
            {duaDigit(page)} / {duaDigit(totalPages)}
          </Text>
        </View>

        <ScrollView
          horizontal
          showsHorizontalScrollIndicator={false}
          style={styles.tabs}
          contentContainerStyle={{ paddingRight: space.page }}
        >
          {TABS.map((t) => {
            const active = t.value === status;
            return (
              <Pressable
                key={t.label}
                onPress={() => applyStatus(t.value)}
                accessibilityRole="button"
                accessibilityState={{ selected: active }}
                style={[styles.tab, active && styles.tabActive]}
              >
                <Text style={[styles.tabText, active && { color: colors.ink }]}>{t.label}</Text>
              </Pressable>
            );
          })}
        </ScrollView>

        {!!error && (
          <Text style={[styles.error, { marginTop: 16 }]} accessibilityLiveRegion="polite">
            {error}
          </Text>
        )}

        {loading ? (
          <SkeletonRows />
        ) : items.length === 0 ? (
          <Text style={styles.empty}>
            {error ? 'Gagal memuat data.' : status ? 'Tidak ada permintaan dengan status ini.' : 'Belum ada data permintaan.'}
          </Text>
        ) : (
          items.map((item) => <Row key={String(item.id)} item={item} onOpen={onOpen} />)
        )}

        {!!error && (
          <Pressable onPress={loadList} style={[styles.pageBtn, { marginTop: 16 }]} accessibilityRole="button">
            <Text style={styles.pageBtnText}>Coba lagi</Text>
          </Pressable>
        )}

        {/* Paginasi */}
        <View style={styles.pager}>
          <Pressable
            disabled={page <= 1 || loading}
            onPress={() => setPage((p) => p - 1)}
            accessibilityRole="button"
            style={[styles.pageBtn, (page <= 1 || loading) && styles.disabled]}
          >
            <Text style={styles.pageBtnText}>← Sebelumnya</Text>
          </Pressable>
          <Pressable
            disabled={page >= totalPages || loading}
            onPress={() => setPage((p) => p + 1)}
            accessibilityRole="button"
            style={[styles.pageBtn, (page >= totalPages || loading) && styles.disabled]}
          >
            <Text style={styles.pageBtnText}>Berikutnya →</Text>
          </Pressable>
        </View>
      </View>
    </ScrollView>

    <TambahSheet
      visible={tambah}
      onClose={() => setTambah(false)}
      onSaved={() => {
        setTambah(false);
        setStatus('');
        setPage(1);
        // Kalau sudah di halaman 1 tanpa filter, muat ulang manual.
        if (page === 1 && !status) loadList();
      }}
    />
    </>
  );
}

const styles = StyleSheet.create({
  flex: { flex: 1, backgroundColor: colors.paper },
  page: { paddingHorizontal: space.page },
  topBar: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 12 },
  title: { fontFamily: fonts.bold, fontSize: 48, lineHeight: 50, letterSpacing: -2.5, color: colors.ink },
  summary: { fontFamily: fonts.regular, fontSize: 14, color: colors.grey, marginTop: 8 },
  signOut: { fontFamily: fonts.medium, fontSize: 13, color: colors.ink, textDecorationLine: 'underline' },

  section: {},
  sectionHead: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'baseline', marginBottom: 8 },
  sectionLabel: {
    fontFamily: fonts.bold,
    fontSize: 11,
    letterSpacing: 0.9,
    textTransform: 'uppercase',
    color: colors.ink,
  },
  error: { fontFamily: fonts.medium, fontSize: 14, lineHeight: 20, color: colors.red, marginBottom: 8 },

  /* Bento */
  bento: { backgroundColor: colors.ink, borderWidth: 1, borderColor: colors.ink, gap: 1 },
  bentoRow: { flexDirection: 'row', gap: 1 },
  tile: {
    flex: 1,
    minHeight: 136,
    padding: 16,
    justifyContent: 'space-between',
    gap: 12,
    backgroundColor: colors.paper,
    overflow: 'hidden',
  },
  tileBig: { flex: 0, minHeight: 220 },
  tileLabelRow: { flexDirection: 'row', alignItems: 'center' },
  marker: { width: 9, height: 9, marginRight: 8, backgroundColor: colors.ink },
  tileLabel: {
    fontFamily: fonts.bold,
    fontSize: 11,
    letterSpacing: 0.9,
    textTransform: 'uppercase',
    color: colors.ink,
  },
  tileValue: { fontFamily: fonts.bold, fontSize: 44, lineHeight: 48, letterSpacing: -2, color: colors.ink },
  tileValueBig: { fontSize: 96, lineHeight: 100, letterSpacing: -5 },
  tileNote: { fontFamily: fonts.regular, fontSize: 12, color: colors.grey },
  dim: { opacity: 0.35 },
  activeBar: { position: 'absolute', left: 0, right: 0, bottom: 0, height: 4 },

  sebaranTop: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'baseline' },
  sebaranAngka: { fontFamily: fonts.bold, fontSize: 24, letterSpacing: -0.7, color: colors.ink },
  sebaranBar: { flexDirection: 'row', gap: 1, height: 16, backgroundColor: colors.rule },
  legend: { flexDirection: 'row', flexWrap: 'wrap', columnGap: 20, rowGap: 6 },
  legendItem: { flexDirection: 'row', alignItems: 'center' },
  legendDot: { width: 9, height: 9, marginRight: 7 },
  legendText: { fontFamily: fonts.regular, fontSize: 12, color: colors.ink },
  legendNum: { fontFamily: fonts.bold },

  /* Tab */
  tabs: { borderBottomWidth: 1, borderBottomColor: colors.rule, flexGrow: 0, marginHorizontal: -space.page, paddingLeft: space.page },
  tab: { paddingVertical: 12, paddingRight: 20, marginRight: 0, borderBottomWidth: 3, borderBottomColor: 'transparent' },
  tabActive: { borderBottomColor: colors.red },
  tabText: {
    fontFamily: fonts.bold,
    fontSize: 12,
    letterSpacing: 0.9,
    textTransform: 'uppercase',
    color: colors.grey,
  },

  /* Baris */
  row: { paddingVertical: 20, borderBottomWidth: 1, borderBottomColor: colors.rule },
  rowTop: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' },
  nomor: { fontFamily: fonts.bold, fontSize: 13, color: colors.ink },
  statusWrap: { flexDirection: 'row', alignItems: 'center' },
  statusText: { fontFamily: fonts.bold, fontSize: 11, letterSpacing: 0.9, textTransform: 'uppercase' },
  rowTitle: { fontFamily: fonts.bold, fontSize: 19, lineHeight: 25, letterSpacing: -0.4, color: colors.ink, marginTop: 10 },
  rowOpd: { fontFamily: fonts.regular, fontSize: 14, color: colors.grey, marginTop: 4 },
  rowBottom: { flexDirection: 'row', alignItems: 'flex-end', marginTop: 16 },
  priority: { flexDirection: 'row', alignItems: 'center' },
  priorityDot: { width: 9, height: 9, marginRight: 7, borderWidth: 1 },
  metaText: { fontFamily: fonts.regular, fontSize: 13, color: colors.ink },
  detailBtn: {
    height: 40,
    paddingHorizontal: 16,
    borderWidth: 2,
    borderColor: colors.ink,
    alignItems: 'center',
    justifyContent: 'center',
  },
  detailText: { fontFamily: fonts.medium, fontSize: 14, color: colors.ink },

  sk: { height: 12, backgroundColor: '#ECECEC' },
  empty: { fontFamily: fonts.bold, fontSize: 15, textAlign: 'center', color: colors.ink, paddingVertical: 48 },

  pager: { flexDirection: 'row', gap: 12, marginTop: 24 },
  pageBtn: {
    flex: 1,
    height: 48,
    borderWidth: 2,
    borderColor: colors.ink,
    alignItems: 'center',
    justifyContent: 'center',
  },
  pageBtnText: { fontFamily: fonts.medium, fontSize: 14, color: colors.ink },
  disabled: { opacity: 0.3 },
});