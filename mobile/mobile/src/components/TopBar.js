import { Pressable, StyleSheet, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { colors, fonts, space } from '../theme';

// Bilah atas: merek Diskominfo + tombol keluar, lalu menu halaman.
// `items` = [{ key, label }]. Menu hanya ditampilkan jika ada lebih dari satu.
export default function TopBar({ items, active, onSelect, onSignOut, userName }) {
  const insets = useSafeAreaInsets();

  return (
    <View style={[styles.wrap, { paddingTop: insets.top + 12 }]}>
      <View style={styles.row}>
        <View style={styles.brand} accessibilityRole="header">
          <View style={styles.logo} />
          <View>
            <Text style={styles.brandName}>DISKOMINFO</Text>
            <Text style={styles.brandSub}>Kabupaten Lampung Utara</Text>
          </View>
        </View>

        <Pressable onPress={onSignOut} hitSlop={12} accessibilityRole="button">
          <Text style={styles.signOut}>Keluar</Text>
        </Pressable>
      </View>

      {items.length > 1 && (
        <View style={styles.nav}>
          {items.map((it) => {
            const on = it.key === active;
            return (
              <Pressable
                key={it.key}
                onPress={() => onSelect(it.key)}
                accessibilityRole="tab"
                accessibilityState={{ selected: on }}
                style={[styles.navItem, on && styles.navItemOn]}
              >
                <Text style={[styles.navText, on && { color: colors.ink }]}>{it.label}</Text>
              </Pressable>
            );
          })}
          {!!userName && (
            <Text style={styles.who} numberOfLines={1}>
              {userName}
            </Text>
          )}
        </View>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  wrap: {
    backgroundColor: colors.paper,
    borderBottomWidth: 2,
    borderBottomColor: colors.ink,
    paddingHorizontal: space.page,
  },
  row: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', paddingBottom: 12 },
  brand: { flexDirection: 'row', alignItems: 'center' },
  logo: { width: 14, height: 14, backgroundColor: colors.red, marginRight: 10 },
  brandName: { fontFamily: fonts.bold, fontSize: 16, letterSpacing: 1.6, color: colors.ink },
  brandSub: { fontFamily: fonts.regular, fontSize: 11, color: colors.grey, marginTop: 1 },
  signOut: { fontFamily: fonts.medium, fontSize: 13, color: colors.ink, textDecorationLine: 'underline' },

  nav: { flexDirection: 'row', alignItems: 'center' },
  navItem: { paddingVertical: 10, marginRight: 22, borderBottomWidth: 3, borderBottomColor: 'transparent' },
  navItemOn: { borderBottomColor: colors.red },
  navText: {
    fontFamily: fonts.bold,
    fontSize: 12,
    letterSpacing: 0.9,
    textTransform: 'uppercase',
    color: colors.grey,
  },
  who: { flex: 1, textAlign: 'right', fontFamily: fonts.regular, fontSize: 11, color: colors.grey },
});