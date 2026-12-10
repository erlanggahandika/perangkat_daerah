import { useEffect, useState } from 'react';
import { BackHandler, View } from 'react-native';
import TopBar from '../components/TopBar';
import { useAuth } from '../context/AuthContext';
import { colors } from '../theme';
import DetailScreen from './DetailScreen';
import PermintaanScreen from './PermintaanScreen';
import UsersScreen from './UsersScreen';

// Navigasi sederhana: topbar (Permintaan / Pengguna) -> detail permintaan.
// Layar yang sudah dibuka tetap terpasang (hanya disembunyikan) supaya halaman,
// filter, dan posisi gulir tidak hilang saat berpindah.
export default function HomeScreen() {
  const { user, signOut } = useAuth();
  const isAdmin = String(user?.peran || '').toLowerCase() === 'admin';

  const [tab, setTab] = useState('permintaan');
  const [selected, setSelected] = useState(null);
  const [usersOpened, setUsersOpened] = useState(false);
  const [refreshKey, setRefreshKey] = useState(0);

  const menu = [
    { key: 'permintaan', label: 'Permintaan' },
    ...(isAdmin ? [{ key: 'pengguna', label: 'Kelola pengguna' }] : []),
  ];

  const pilih = (key) => {
    if (key === 'pengguna') setUsersOpened(true);
    setTab(key);
  };

  // Tombol kembali Android: tutup detail, lalu kembali ke Permintaan, baru keluar aplikasi.
  useEffect(() => {
    if (!selected && tab === 'permintaan') return undefined;
    const sub = BackHandler.addEventListener('hardwareBackPress', () => {
      if (selected) setSelected(null);
      else setTab('permintaan');
      return true;
    });
    return () => sub.remove();
  }, [selected, tab]);

  return (
    <View style={{ flex: 1, backgroundColor: colors.paper }}>
      {!selected && (
        <TopBar items={menu} active={tab} onSelect={pilih} onSignOut={signOut} userName={user?.name} />
      )}

      <View style={{ flex: 1, display: selected ? 'none' : 'flex' }}>
        <View style={{ flex: 1, display: tab === 'permintaan' ? 'flex' : 'none' }}>
          <PermintaanScreen onOpen={setSelected} refreshKey={refreshKey} />
        </View>

        {isAdmin && usersOpened && (
          <View style={{ flex: 1, display: tab === 'pengguna' ? 'flex' : 'none' }}>
            <UsersScreen />
          </View>
        )}
      </View>

      {selected && (
        <DetailScreen
          key={String(selected.id)}
          item={selected}
          onBack={() => setSelected(null)}
          onStatusChanged={() => setRefreshKey((k) => k + 1)}
        />
      )}
    </View>
  );
}