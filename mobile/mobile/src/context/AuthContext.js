import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { api, setUnauthorizedHandler } from '../api/Client';
import { tokenStorage } from '../storage/tokenStorage';
 
const AuthContext = createContext(null);
 
export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [booting, setBooting] = useState(true);
 
  const signOut = useCallback(async () => {
    await tokenStorage.clear();
    setUser(null);
  }, []);
 
  // Pulihkan sesi saat aplikasi dibuka.
  useEffect(() => {
    setUnauthorizedHandler(signOut);
    (async () => {
      const [token, saved] = await Promise.all([tokenStorage.getToken(), tokenStorage.getUser()]);
      if (token && saved) setUser(saved);
      setBooting(false);
    })();
  }, [signOut]);
 
  const signIn = useCallback(async (username, password) => {
    const { data: body } = await api.post('/api/login', { username, password });

    // Dukung beberapa bentuk respons umum: { token, ... } atau { data: { token, user } }.
    const data = body?.data ?? body ?? {};
    const token = data.token ?? data.accessToken ?? data.access_token ?? body?.token ?? body?.access_token;
    if (!token) throw new Error('TOKEN_MISSING');

    const u = data.user ?? data;
    const profile = {
      id: u.id,
      name: [u.firstName, u.lastName].filter(Boolean).join(' ') || u.nama || u.name || u.username || username,
      peran: String(u.peran ?? u.role ?? '').toLowerCase(),
      email: u.email ?? username,
    };
    await tokenStorage.saveSession(token, profile);
    setUser(profile);
  }, []);
 
  const value = useMemo(() => ({ user, booting, signIn, signOut }), [user, booting, signIn, signOut]);
  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}
 
export const useAuth = () => useContext(AuthContext);