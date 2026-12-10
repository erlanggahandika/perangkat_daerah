import * as SecureStore from 'expo-secure-store';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { Platform } from 'react-native';

const TOKEN_KEY = 'auth_token';
const USER_KEY = 'auth_user';

// SecureStore tidak tersedia di web, jadi fallback ke AsyncStorage.
const secure = Platform.OS !== 'web';

async function safe(fn, fallback = null) {
  try {
    return await fn();
  } catch {
    return fallback;
  }
}

export const tokenStorage = {
  // Token disimpan terenkripsi (Keychain / Keystore).
  getToken: () =>
    safe(() => (secure ? SecureStore.getItemAsync(TOKEN_KEY) : AsyncStorage.getItem(TOKEN_KEY))),

  // Profil non-sensitif disimpan di AsyncStorage.
  async getUser() {
    const raw = await safe(() => AsyncStorage.getItem(USER_KEY));
    return raw ? safe(() => JSON.parse(raw)) : null;
  },

  async saveSession(token, user) {
    if (secure) await SecureStore.setItemAsync(TOKEN_KEY, token);
    else await AsyncStorage.setItem(TOKEN_KEY, token);
    await AsyncStorage.setItem(USER_KEY, JSON.stringify(user));
  },

  async clear() {
    await safe(() => (secure ? SecureStore.deleteItemAsync(TOKEN_KEY) : AsyncStorage.removeItem(TOKEN_KEY)));
    await safe(() => AsyncStorage.removeItem(USER_KEY));
  },
};