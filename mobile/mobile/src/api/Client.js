import axios from 'axios';
import { tokenStorage } from '../storage/tokenStorage';
 
export const api = axios.create({
  baseURL: 'https://erlangga-interview.showcasebyerlangga.my.id/',
  timeout: 15000,
  headers: { 'Content-Type': 'application/json' },
});
 
// Tempel token ke setiap request.
api.interceptors.request.use(async (config) => {
  const token = await tokenStorage.getToken();
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});
 
// Token kedaluwarsa atau ditolak server: keluarkan pengguna.
let onUnauthorized = null;
export const setUnauthorizedHandler = (fn) => {
  onUnauthorized = fn;
};
 
api.interceptors.response.use(
  (res) => res,
  (error) => {
    if (error.response?.status === 401 && onUnauthorized) onUnauthorized();
    return Promise.reject(error);
  }
);
 