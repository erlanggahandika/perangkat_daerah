import { useEffect, useState } from 'react';
import { BackHandler, View } from 'react-native';
import { colors } from '../theme';
import DetailScreen from './DetailScreen';
import PermintaanScreen from './PermintaanScreen';

// Navigasi sederhana: daftar -> detail. Daftar tetap terpasang (hanya disembunyikan)
// supaya halaman, filter, dan posisi gulir tidak hilang saat kembali dari detail.
export default function HomeScreen() {
  const [selected, setSelected] = useState(null);

  // Tombol kembali Android menutup detail, bukan keluar dari aplikasi.
  useEffect(() => {
    if (!selected) return undefined;
    const sub = BackHandler.addEventListener('hardwareBackPress', () => {
      setSelected(null);
      return true;
    });
    return () => sub.remove();
  }, [selected]);

  return (
    <View style={{ flex: 1, backgroundColor: colors.paper }}>
      <View style={{ flex: 1, display: selected ? 'none' : 'flex' }}>
        <PermintaanScreen onOpen={setSelected} />
      </View>
      {selected && <DetailScreen key={String(selected.id)} item={selected} onBack={() => setSelected(null)} />}
    </View>
  );
}