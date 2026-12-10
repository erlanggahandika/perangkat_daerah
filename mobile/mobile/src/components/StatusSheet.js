import { useEffect, useMemo, useRef, useState } from 'react';
import {
  ActivityIndicator,
  Animated,
  Modal,
  PanResponder,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  View,
  useWindowDimensions,
} from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { colors, fonts, space } from '../theme';
import { STATUS_COLOR, STATUS_VALID } from '../utils/permintaan';

const LABEL = {
  diajukan: 'Diajukan',
  diverifikasi: 'Diverifikasi',
  ditolak: 'Ditolak',
  disetujui: 'Disetujui',
  dikerjakan: 'Dikerjakan',
  selesai: 'Selesai',
};

const CATATAN = {
  diajukan: 'Permintaan baru masuk, menunggu pemeriksaan.',
  diverifikasi: 'Berkas dan kebutuhan sudah diperiksa.',
  ditolak: 'Permintaan tidak dilanjutkan.',
  disetujui: 'Permintaan disetujui untuk dikerjakan.',
  dikerjakan: 'Sedang dikembangkan oleh tim developer.',
  selesai: 'Aplikasi sudah diserahkan.',
};

// Bottom sheet seperti komentar Instagram: muncul setengah layar,
// tarik ke atas untuk memperbesar, tarik ke bawah untuk menutup.
export default function StatusSheet({ visible, current, saving, error, onClose, onSave }) {
  const insets = useSafeAreaInsets();
  const { height: layar } = useWindowDimensions();

  const FULL = Math.round(layar * 0.92);
  const HALF = Math.round(layar * 0.55);

  const [mounted, setMounted] = useState(visible);
  const [selected, setSelected] = useState(current);

  const tinggi = useRef(new Animated.Value(0)).current;
  const mulai = useRef(0);
  const savingRef = useRef(saving);
  const onCloseRef = useRef(onClose);
  savingRef.current = saving;
  onCloseRef.current = onClose;

  const animasi = (ke, selesai) =>
    Animated.spring(tinggi, {
      toValue: ke,
      useNativeDriver: false,
      bounciness: 0,
      speed: 18,
    }).start(({ finished }) => finished && selesai?.());

  // Buka / tutup mengikuti prop `visible`.
  useEffect(() => {
    if (visible) {
      setSelected(current);
      setMounted(true);
      tinggi.setValue(0);
      animasi(HALF);
    } else if (mounted) {
      animasi(0, () => setMounted(false));
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [visible]);

  const tutup = () => {
    if (savingRef.current) return;
    animasi(0, () => {
      setMounted(false);
      onCloseRef.current?.();
    });
  };

  const pan = useMemo(
    () =>
      PanResponder.create({
        onStartShouldSetPanResponder: () => true,
        onMoveShouldSetPanResponder: (_, g) => Math.abs(g.dy) > 4,
        onPanResponderGrant: () => {
          tinggi.stopAnimation((v) => {
            mulai.current = v;
          });
        },
        onPanResponderMove: (_, g) => {
          tinggi.setValue(Math.min(FULL, Math.max(0, mulai.current - g.dy)));
        },
        onPanResponderRelease: (_, g) => {
          // Tarik ke atas => dy negatif => tinggi bertambah.
          const proyeksi = mulai.current - g.dy - g.vy * 150;
          const titik = [0, HALF, FULL];
          const tujuan = titik.reduce((a, b) => (Math.abs(b - proyeksi) < Math.abs(a - proyeksi) ? b : a));
          if (tujuan === 0) tutup();
          else animasi(tujuan);
        },
        onPanResponderTerminate: () => animasi(HALF),
      }),
    // eslint-disable-next-line react-hooks/exhaustive-deps
    [FULL, HALF]
  );

  if (!mounted) return null;

  const backdrop = tinggi.interpolate({
    inputRange: [0, HALF, FULL],
    outputRange: [0, 0.4, 0.6],
    extrapolate: 'clamp',
  });

  const berubah = selected !== current;

  return (
    <Modal transparent visible animationType="none" statusBarTranslucent onRequestClose={tutup}>
      <View style={styles.root}>
        <Animated.View style={[StyleSheet.absoluteFill, { backgroundColor: '#000', opacity: backdrop }]}>
          <Pressable style={StyleSheet.absoluteFill} onPress={tutup} accessibilityLabel="Tutup" />
        </Animated.View>

        <Animated.View style={[styles.sheet, { height: tinggi }]}>
          {/* Area tarik */}
          <View {...pan.panHandlers} style={styles.header}>
            <View style={styles.grip} accessibilityLabel="Tarik untuk mengubah ukuran" />
            <View style={styles.headerRow}>
              <Text style={styles.title} accessibilityRole="header">
                Ubah status
              </Text>
              <Pressable onPress={tutup} hitSlop={12} accessibilityRole="button">
                <Text style={styles.close}>Tutup</Text>
              </Pressable>
            </View>
          </View>

          <ScrollView
            style={{ flex: 1 }}
            contentContainerStyle={{ paddingHorizontal: space.page, paddingBottom: 16 }}
            showsVerticalScrollIndicator={false}
            bounces={false}
          >
            {STATUS_VALID.map((s) => {
              const aktif = s === selected;
              return (
                <Pressable
                  key={s}
                  onPress={() => !saving && setSelected(s)}
                  accessibilityRole="radio"
                  accessibilityState={{ selected: aktif }}
                  style={({ pressed }) => [styles.option, pressed && { backgroundColor: '#F3F3F3' }]}
                >
                  <View style={[styles.radio, aktif && { borderColor: colors.ink }]}>
                    {aktif && <View style={styles.radioDot} />}
                  </View>
                  <View style={{ flex: 1 }}>
                    <View style={styles.optionTop}>
                      <View style={[styles.marker, { backgroundColor: STATUS_COLOR[s] }]} />
                      <Text style={styles.optionLabel}>{LABEL[s]}</Text>
                      {s === current && <Text style={styles.now}>Saat ini</Text>}
                    </View>
                    <Text style={styles.optionNote}>{CATATAN[s]}</Text>
                  </View>
                </Pressable>
              );
            })}
          </ScrollView>

          {/* Aksi */}
          <View style={[styles.footer, { paddingBottom: insets.bottom + 16 }]}>
            {!!error && (
              <Text style={styles.error} accessibilityLiveRegion="polite">
                {error}
              </Text>
            )}
            <Pressable
              disabled={!berubah || saving}
              onPress={() => onSave(selected)}
              accessibilityRole="button"
              style={({ pressed }) => [
                styles.save,
                (!berubah || saving) && { opacity: 0.35 },
                pressed && { backgroundColor: colors.red, borderColor: colors.red },
              ]}
            >
              {saving ? (
                <ActivityIndicator color={colors.paper} />
              ) : (
                <Text style={styles.saveText}>Simpan status</Text>
              )}
            </Pressable>
          </View>
        </Animated.View>
      </View>
    </Modal>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, justifyContent: 'flex-end' },
  sheet: {
    backgroundColor: colors.paper,
    borderTopWidth: 2,
    borderTopColor: colors.ink,
    overflow: 'hidden',
  },
  header: { paddingTop: 10, paddingHorizontal: space.page, paddingBottom: 14, backgroundColor: colors.paper },
  grip: { alignSelf: 'center', width: 44, height: 4, backgroundColor: colors.rule, marginBottom: 14 },
  headerRow: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'baseline' },
  title: { fontFamily: fonts.bold, fontSize: 24, letterSpacing: -1, color: colors.ink },
  close: { fontFamily: fonts.medium, fontSize: 13, color: colors.ink, textDecorationLine: 'underline' },

  option: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    paddingVertical: 16,
    borderTopWidth: 1,
    borderTopColor: colors.rule,
  },
  radio: {
    width: 20,
    height: 20,
    borderWidth: 2,
    borderColor: colors.rule,
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 14,
    marginTop: 1,
  },
  radioDot: { width: 10, height: 10, backgroundColor: colors.red },
  optionTop: { flexDirection: 'row', alignItems: 'center' },
  marker: { width: 9, height: 9, marginRight: 8 },
  optionLabel: {
    fontFamily: fonts.bold,
    fontSize: 13,
    letterSpacing: 0.9,
    textTransform: 'uppercase',
    color: colors.ink,
  },
  now: { fontFamily: fonts.medium, fontSize: 11, color: colors.grey, marginLeft: 10 },
  optionNote: { fontFamily: fonts.regular, fontSize: 14, lineHeight: 20, color: colors.grey, marginTop: 4 },

  footer: {
    paddingTop: 12,
    paddingHorizontal: space.page,
    borderTopWidth: 1,
    borderTopColor: colors.rule,
    backgroundColor: colors.paper,
  },
  error: { fontFamily: fonts.medium, fontSize: 14, lineHeight: 20, color: colors.red, marginBottom: 10 },
  save: {
    height: 52,
    backgroundColor: colors.ink,
    borderWidth: 2,
    borderColor: colors.ink,
    alignItems: 'center',
    justifyContent: 'center',
  },
  saveText: { fontFamily: fonts.medium, fontSize: 15, color: colors.paper },
});