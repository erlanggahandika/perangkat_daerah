import { useEffect, useMemo, useRef, useState } from 'react';
import {
  Animated,
  Keyboard,
  Modal,
  PanResponder,
  Platform,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  View,
  useWindowDimensions,
} from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { colors, fonts, space } from '../theme';

// Bottom sheet seperti komentar Instagram: muncul setengah layar, tarik ke atas
// untuk memperbesar, tarik ke bawah untuk menutup. Tanpa library tambahan.
//
// Props:
//  - visible, title, onClose
//  - locked  : true = tidak bisa ditutup (mis. sedang menyimpan)
//  - footer  : node yang menempel di bawah (tombol simpan)
//  - children: isi yang bisa digulir
export default function BottomSheet({ visible, title, onClose, locked = false, footer, children }) {
  const insets = useSafeAreaInsets();
  const { height: layar } = useWindowDimensions();

  const FULL = Math.round(layar * 0.92);
  const HALF = Math.round(layar * 0.55);

  const [mounted, setMounted] = useState(visible);
  const [kb, setKb] = useState(0);

  const tinggi = useRef(new Animated.Value(0)).current;
  const mulai = useRef(0);
  const lockedRef = useRef(locked);
  const onCloseRef = useRef(onClose);
  lockedRef.current = locked;
  onCloseRef.current = onClose;

  const animasi = (ke, selesai) =>
    Animated.spring(tinggi, { toValue: ke, useNativeDriver: false, bounciness: 0, speed: 18 }).start(
      ({ finished }) => finished && selesai?.()
    );

  // Buka / tutup mengikuti prop `visible`.
  useEffect(() => {
    if (visible) {
      setMounted(true);
      tinggi.setValue(0);
      animasi(HALF);
    } else if (mounted) {
      Keyboard.dismiss();
      animasi(0, () => setMounted(false));
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [visible]);

  // Saat keyboard muncul: sheet naik penuh dan ikut terangkat di atas keyboard.
  useEffect(() => {
    if (!visible) {
      setKb(0);
      return undefined;
    }
    const show = Keyboard.addListener(Platform.OS === 'ios' ? 'keyboardWillShow' : 'keyboardDidShow', (e) => {
      setKb(e.endCoordinates?.height || 0);
      animasi(FULL);
    });
    const hide = Keyboard.addListener(Platform.OS === 'ios' ? 'keyboardWillHide' : 'keyboardDidHide', () => setKb(0));
    return () => {
      show.remove();
      hide.remove();
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [visible, FULL]);

  const tutup = () => {
    if (lockedRef.current) return;
    Keyboard.dismiss();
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
          const akhir = Math.min(FULL, Math.max(0, mulai.current - g.dy));
          const cepatTurun = g.vy > 0.8;
          const cepatNaik = g.vy < -0.8;

          if (cepatNaik) return animasi(FULL);

          if (cepatTurun) {
            // Dari posisi penuh turun ke setengah dulu, dari setengah langsung tutup.
            if (akhir > HALF) return animasi(HALF);
            return lockedRef.current ? animasi(HALF) : tutup();
          }

          // Geseran pelan: pilih posisi terdekat.
          if (akhir < HALF * 0.7) return lockedRef.current ? animasi(HALF) : tutup();
          return animasi(akhir > (HALF + FULL) / 2 ? FULL : HALF);
        },
        onPanResponderTerminate: () => animasi(HALF),
      }),
    // eslint-disable-next-line react-hooks/exhaustive-deps
    [FULL, HALF]
  );

  if (!mounted) return null;

  const gelap = tinggi.interpolate({
    inputRange: [0, HALF],
    outputRange: [0, 1],
    extrapolate: 'clamp',
  });

  const bawah = kb > 0 ? 12 : insets.bottom + 12;

  return (
    <Modal visible transparent statusBarTranslucent animationType="none" onRequestClose={tutup}>
      <View style={styles.root}>
        <Animated.View style={[StyleSheet.absoluteFill, styles.backdrop, { opacity: gelap }]}>
          <Pressable style={StyleSheet.absoluteFill} onPress={tutup} accessibilityLabel="Tutup" />
        </Animated.View>

        <Animated.View
          style={[styles.sheet, { height: tinggi, maxHeight: layar - kb - insets.top, marginBottom: kb }]}
        >
          {/* Hanya area header yang bisa ditarik, supaya scroll isi tidak terganggu */}
          <View {...pan.panHandlers} style={styles.header}>
            <View style={styles.handle} />
            {!!title && <Text style={styles.title}>{title}</Text>}
          </View>

          <ScrollView
            style={styles.isi}
            contentContainerStyle={[styles.isiKonten, !footer && { paddingBottom: bawah }]}
            keyboardShouldPersistTaps="handled"
          >
            {children}
          </ScrollView>

          {!!footer && <View style={[styles.footer, { paddingBottom: bawah }]}>{footer}</View>}
        </Animated.View>
      </View>
    </Modal>
  );
}

const jarak = space?.md ?? 16;
const garis = colors?.border ?? '#e2e2e2';

const styles = StyleSheet.create({
  root: { flex: 1, justifyContent: 'flex-end' },
  backdrop: { backgroundColor: 'rgba(0,0,0,0.5)' },
  sheet: {
    backgroundColor: colors?.surface ?? '#fff',
    borderTopLeftRadius: 16,
    borderTopRightRadius: 16,
    overflow: 'hidden',
  },
  header: {
    alignItems: 'center',
    paddingTop: 8,
    paddingBottom: 12,
    borderBottomWidth: StyleSheet.hairlineWidth,
    borderBottomColor: garis,
  },
  handle: { width: 40, height: 4, borderRadius: 2, backgroundColor: garis },
  title: {
    marginTop: 10,
    fontSize: 16,
    fontFamily: fonts?.bold,
    color: colors?.text ?? '#111',
  },
  isi: { flex: 1 },
  isiKonten: { padding: jarak },
  footer: {
    paddingTop: 12,
    paddingHorizontal: jarak,
    borderTopWidth: StyleSheet.hairlineWidth,
    borderTopColor: garis,
  },
});