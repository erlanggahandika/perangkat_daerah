import { useEffect, useState } from 'react';
import { ActivityIndicator, Pressable, StyleSheet, Text, TextInput, View } from 'react-native';
import { colors, fonts } from '../theme';
import { STATUS_COLOR, STATUS_VALID } from '../utils/permintaan';
import BottomSheet from './BottomSheet';

const LABEL = {
  diajukan: 'Diajukan',
  diverifikasi: 'Diverifikasi',
  ditolak: 'Ditolak',
  disetujui: 'Disetujui',
  dikerjakan: 'Dikerjakan',
  selesai: 'Selesai',
};

const PRIORITAS = [
  { value: 'rendah', label: 'Rendah' },
  { value: 'sedang', label: 'Sedang' },
  { value: 'tinggi', label: 'Tinggi' },
];

// Status yang menampilkan pilihan prioritas + developer (sama dengan web).
const STATUS_PENUGASAN = ['diverifikasi', 'disetujui', 'dikerjakan'];
// Pada status ini, admin boleh hanya mengubah prioritas/developer.
const STATUS_UBAH_PENUGASAN = ['disetujui', 'dikerjakan'];

function Label({ children, hint }) {
  return (
    <View style={{ marginTop: 22, marginBottom: 8 }}>
      <Text style={styles.label}>{children}</Text>
      {!!hint && <Text style={styles.hint}>{hint}</Text>}
    </View>
  );
}

function Radio({ on, label, note, color, tag, onPress, disabled }) {
  return (
    <Pressable
      onPress={onPress}
      disabled={disabled}
      accessibilityRole="radio"
      accessibilityState={{ selected: on, disabled }}
      style={({ pressed }) => [styles.option, pressed && { backgroundColor: '#F3F3F3' }, disabled && { opacity: 0.4 }]}
    >
      <View style={[styles.radio, on && { borderColor: colors.ink }]}>{on && <View style={styles.radioDot} />}</View>
      <View style={{ flex: 1 }}>
        <View style={styles.optionTop}>
          {!!color && <View style={[styles.marker, { backgroundColor: color }]} />}
          <Text style={styles.optionLabel}>{label}</Text>
          {!!tag && <Text style={styles.tag}>{tag}</Text>}
        </View>
        {!!note && <Text style={styles.optionNote}>{note}</Text>}
      </View>
    </Pressable>
  );
}

// Logika mengikuti form "Ubah status permintaan" di web.
// onSubmit({ url, payload }) dipanggil jika validasi lolos.
export default function StatusSheet({
  visible,
  data,
  peran,
  developers,
  developersFailed,
  saving,
  error,
  onClose,
  onSubmit,
}) {
  const sekarang = String(data?.status || '').toLowerCase();
  const prioritasSekarang = String(data?.prioritas || '').toLowerCase();
  const admin = peran === 'admin';

  const tampilkanPenugasan = admin && STATUS_PENUGASAN.includes(sekarang);
  const bisaUbahPenugasan = admin && STATUS_UBAH_PENUGASAN.includes(sekarang);

  const [status, setStatus] = useState(sekarang);
  const [prioritas, setPrioritas] = useState(prioritasSekarang);
  const [developerId, setDeveloperId] = useState('');
  const [catatan, setCatatan] = useState('');
  const [galat, setGalat] = useState('');

  // Reset isian setiap kali sheet dibuka.
  useEffect(() => {
    if (!visible) return;
    setStatus(sekarang);
    setPrioritas(['rendah', 'sedang', 'tinggi'].includes(prioritasSekarang) ? prioritasSekarang : '');
    setDeveloperId(data?.developer_id ? String(data.developer_id) : '');
    setCatatan('');
    setGalat('');
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [visible]);

  const kirim = () => {
    const fail = (t) => setGalat(t);
    setGalat('');

    const hanyaPenugasan = status === sekarang;
    if (hanyaPenugasan && !bisaUbahPenugasan) return fail('Status tujuan sama dengan status saat ini.');

    const persetujuan = admin && sekarang === 'diverifikasi' && status === 'disetujui';
    const teksCatatan = catatan.trim();

    if (persetujuan && developersFailed) return fail('Data developer belum berhasil dimuat.');
    if (persetujuan && !developerId) return fail('Silakan pilih developer terlebih dahulu.');
    if (persetujuan && !prioritas) return fail('Silakan pilih prioritas permintaan terlebih dahulu.');
    if (hanyaPenugasan && !prioritas && !developerId) return fail('Pilih prioritas atau developer yang ingin diubah.');
    if (status === 'ditolak' && !teksCatatan) return fail('Isi catatan sebagai alasan penolakan.');

    const payload = {};
    if (teksCatatan) payload.catatan = teksCatatan;
    if (!hanyaPenugasan) payload.status = status;
    if (persetujuan || hanyaPenugasan) {
      if (prioritas) payload.prioritas = prioritas;
      if (developerId) payload.developer_id = Number(developerId);
    }
    if (status === 'ditolak') payload.alasan_penolakan = teksCatatan;

    onSubmit({ penugasan: hanyaPenugasan, payload });
  };

  const nonaktif = saving || (status === sekarang && !bisaUbahPenugasan) || (tampilkanPenugasan && developersFailed);
  const pesan = galat || error;

  return (
    <BottomSheet
      visible={visible}
      title="Ubah status"
      onClose={onClose}
      locked={saving}
      footer={
        <>
          {!!pesan && (
            <Text style={styles.error} accessibilityLiveRegion="polite">
              {pesan}
            </Text>
          )}
          <Pressable
            disabled={nonaktif}
            onPress={kirim}
            accessibilityRole="button"
            style={({ pressed }) => [
              styles.save,
              nonaktif && { opacity: 0.35 },
              pressed && { backgroundColor: colors.red, borderColor: colors.red },
            ]}
          >
            {saving ? <ActivityIndicator color={colors.paper} /> : <Text style={styles.saveText}>Simpan perubahan status</Text>}
          </Pressable>
        </>
      }
    >
      <Label hint={bisaUbahPenugasan ? 'Untuk hanya mengubah prioritas atau developer, pilih status yang sama dengan status saat ini.' : ''}>
        Status tujuan
      </Label>
      {STATUS_VALID.map((s) => (
        <Radio
          key={s}
          on={s === status}
          label={LABEL[s]}
          color={STATUS_COLOR[s]}
          tag={s === sekarang ? 'Saat ini' : ''}
          disabled={saving}
          onPress={() => setStatus(s)}
        />
      ))}

      {tampilkanPenugasan && (
        <>
          <Label hint="Prioritas wajib dipilih ketika permintaan disetujui.">Prioritas permintaan</Label>
          <View style={styles.chips}>
            {PRIORITAS.map((p) => {
              const on = prioritas === p.value;
              return (
                <Pressable
                  key={p.value}
                  disabled={saving}
                  onPress={() => setPrioritas(p.value)}
                  accessibilityRole="button"
                  accessibilityState={{ selected: on }}
                  style={[styles.chip, on && styles.chipOn]}
                >
                  <Text style={[styles.chipText, on && { color: colors.paper }]}>{p.label}</Text>
                </Pressable>
              );
            })}
          </View>

          <Label hint="Pilih developer yang akan menangani permintaan ini.">Developer</Label>
          {developersFailed ? (
            <Text style={styles.error}>Gagal memuat data developer. Tutup lalu buka halaman ini lagi.</Text>
          ) : (
            <>
              <Radio
                on={developerId === ''}
                label="Tidak ada developer dipilih"
                disabled={saving}
                onPress={() => setDeveloperId('')}
              />
              {developers.map((d) => (
                <Radio
                  key={String(d.id)}
                  on={developerId === String(d.id)}
                  label={d.nama}
                  disabled={saving}
                  onPress={() => setDeveloperId(String(d.id))}
                />
              ))}
            </>
          )}
        </>
      )}

      <Label hint="Saat menolak permintaan, catatan ini dipakai sebagai alasan penolakan (wajib).">Catatan</Label>
      <TextInput
        value={catatan}
        onChangeText={setCatatan}
        editable={!saving}
        multiline
        placeholder="Catatan perubahan status (jika diperlukan)"
        placeholderTextColor={colors.grey}
        selectionColor={colors.ink}
        textAlignVertical="top"
        style={styles.textarea}
      />
    </BottomSheet>
  );
}

const styles = StyleSheet.create({
  label: { fontFamily: fonts.bold, fontSize: 11, letterSpacing: 0.9, textTransform: 'uppercase', color: colors.grey },
  hint: { fontFamily: fonts.regular, fontSize: 12, lineHeight: 17, color: colors.grey, marginTop: 4 },

  option: { flexDirection: 'row', alignItems: 'flex-start', paddingVertical: 14, borderTopWidth: 1, borderTopColor: colors.rule },
  radio: {
    width: 20,
    height: 20,
    borderWidth: 2,
    borderColor: colors.rule,
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 14,
  },
  radioDot: { width: 10, height: 10, backgroundColor: colors.red },
  optionTop: { flexDirection: 'row', alignItems: 'center', flexWrap: 'wrap' },
  marker: { width: 9, height: 9, marginRight: 8 },
  optionLabel: { fontFamily: fonts.bold, fontSize: 13, letterSpacing: 0.6, color: colors.ink },
  optionNote: { fontFamily: fonts.regular, fontSize: 13, color: colors.grey, marginTop: 3 },
  tag: { fontFamily: fonts.medium, fontSize: 11, color: colors.grey, marginLeft: 10 },

  chips: { flexDirection: 'row', gap: 8 },
  chip: { flex: 1, height: 44, borderWidth: 1, borderColor: colors.ink, alignItems: 'center', justifyContent: 'center' },
  chipOn: { backgroundColor: colors.ink },
  chipText: { fontFamily: fonts.bold, fontSize: 12, letterSpacing: 0.9, textTransform: 'uppercase', color: colors.ink },

  textarea: {
    minHeight: 96,
    padding: 12,
    borderWidth: 1,
    borderColor: colors.rule,
    fontFamily: fonts.regular,
    fontSize: 15,
    color: colors.ink,
  },

  error: { fontFamily: fonts.medium, fontSize: 14, lineHeight: 20, color: colors.red, marginBottom: 10 },
  save: { height: 52, backgroundColor: colors.ink, borderWidth: 2, borderColor: colors.ink, alignItems: 'center', justifyContent: 'center' },
  saveText: { fontFamily: fonts.medium, fontSize: 15, color: colors.paper },
});