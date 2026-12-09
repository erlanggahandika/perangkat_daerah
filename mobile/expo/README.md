# Mobile — React Native Expo

Folder ini disiapkan untuk aplikasi mobile React Native dengan JavaScript/TypeScript sesuai pilihan peserta.

## Fitur minimum sesuai spesifikasi

- Login melalui `POST /api/login`.
- Simpan token menggunakan `expo-secure-store`.
- Daftar permintaan melalui `GET /api/permintaan`.
- Detail dan riwayat melalui `GET /api/permintaan/{id}`.
- Logout melalui `POST /api/logout` dan hapus token lokal.
- Base URL API dapat diubah melalui konfigurasi.
- Tampilkan loading, empty state, error jaringan, dan pull-to-refresh.

## Inisialisasi

Dari root repository:

```bash
npx create-expo-app@latest mobile/expo
```

Jika perintah meminta folder tujuan yang sudah ada, buat project di folder sementara lalu pindahkan isinya ke folder ini, pertahankan README ini.

Setelah inisialisasi:

```bash
cd mobile/expo
npx expo install expo-secure-store
npx expo start
```

Untuk perangkat Android fisik, gunakan IP LAN komputer sebagai alamat API, misalnya `http://192.168.1.10:8082`, bukan `localhost`.
