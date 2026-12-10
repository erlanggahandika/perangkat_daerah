import { useEffect, useState } from 'react';
import { ActivityIndicator, Pressable, StyleSheet, Text, TextInput, View } from 'react-native';
import { api } from '../api/Client';
import { colors, fonts } from '../theme';
import { JENIS_LABEL, errorMessage } from '../utils/permintaan';
import BottomSheet from './BottomSheet';

const KOSONG = { judul: '', jenis: 'aplikasi_baru', deskripsi: '', target_tanggal: '' };

export default function TambahSheet({ visible, onClose, onSaved }) {
  const [form, setForm] = useState(KOSONG);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState('');
  const isi = (key) => (value) => setForm((f) => ({ ...f, [key]: value }));

  useEffect(() => {
    if (!visible) return;
    setForm(KOSONG);
    setError('');
  }, [visible]);

  const simpan = async () => {
    const payload = {
      ...form,
      judul: form.judul.trim(),
      deskripsi: form.deskripsi.trim(),
      target_tanggal: form.target_tanggal.trim(),
    };
    if (payload.judul.length < 5) return setError('Judul minimal 5 karakter.');
    if (payload.deskripsi.length < 10) return setError('Deskripsi minimal 10 karakter.');
    if (payload.target_tanggal && !/^\d{4}-\d{2}-\d{2}$/.test(payload.target_tanggal)) {
      return setError('Format tanggal: TTTT-BB-HH, contoh 2027-01-31.');
    }

    setSaving(true);
    setError('');
    try {
      await api.post('/api/permintaan', payload);
      onSaved();
    } catch (e) {
      setError(errorMessage(e));
    } finally {
      setSaving(false);
    }
  };

  const input = (label, key, props) => (
    <View style={styles.field}>
      <Text style={styles.label}>{label}</Text>
      <TextInput
        value={form[key]}
        onChangeText={isi(key)}
        editable={!saving}
        placeholderTextColor={colors.grey}
        style={[styles.input, props?.multiline && styles.area]}
        {...props}
      />
    </View>
  );

  return (
    <BottomSheet
      visible={visible}
      title="Tambah permintaan"
      onClose={onClose}
      locked={saving}
      footer={
        <>
          {!!error && <Text style={styles.error}>{error}</Text>}
          <Pressable onPress={simpan} disabled={saving} accessibilityRole="button" style={styles.save}>
            {saving ? <ActivityIndicator color={colors.paper} /> : <Text style={styles.saveText}>Ajukan permintaan</Text>}
          </Pressable>
        </>
      }
    >
      {input('Judul permintaan', 'judul', { maxLength: 200 })}

      <View style={styles.field}>
        <Text style={styles.label}>Jenis permintaan</Text>
        <View style={styles.chips}>
          {Object.entries(JENIS_LABEL).map(([value, label]) => {
            const on = form.jenis === value;
            return (
              <Pressable key={value} onPress={() => isi('jenis')(value)} disabled={saving} style={[styles.chip, on && styles.chipOn]}>
                <Text style={[styles.chipText, on && { color: colors.paper }]}>{label}</Text>
              </Pressable>
            );
          })}
        </View>
      </View>

      {input('Deskripsi', 'deskripsi', { multiline: true })}
      {input('Target tanggal (opsional)', 'target_tanggal', { placeholder: 'TTTT-BB-HH', maxLength: 10 })}
    </BottomSheet>
  );
}

const styles = StyleSheet.create({
  field: { marginBottom: 20 },
  label: { fontFamily: fonts.bold, fontSize: 13, color: colors.ink, marginBottom: 8 },
  input: { borderWidth: 1, borderColor: colors.ink, padding: 12, fontFamily: fonts.regular, fontSize: 16, color: colors.ink },
  area: { minHeight: 110, textAlignVertical: 'top' },
  chips: { flexDirection: 'row', flexWrap: 'wrap', gap: 8 },
  chip: { borderWidth: 1, borderColor: colors.ink, paddingHorizontal: 12, paddingVertical: 10 },
  chipOn: { backgroundColor: colors.ink },
  chipText: { fontFamily: fonts.medium, fontSize: 13, color: colors.ink },
  error: { fontFamily: fonts.medium, fontSize: 14, color: colors.red, marginBottom: 8 },
  save: { height: 48, backgroundColor: colors.ink, alignItems: 'center', justifyContent: 'center' },
  saveText: { fontFamily: fonts.medium, fontSize: 15, color: colors.paper },
});