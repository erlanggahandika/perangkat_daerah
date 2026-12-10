# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Prototipe sistem untuk mencatat, memverifikasi, memprioritaskan, menugaskan, dan memantau permintaan pengembangan aplikasi dari perangkat daerah kepada Dinas Komunikasi dan Informatika Kabupaten Lampung Utara.

Proyek ini dikembangkan sebagai bagian dari **Tugas Proyek Seleksi Tenaga Ahli Full Stack Developer, Dinas Komunikasi dan Informatika Kabupaten Lampung Utara Tahun 2026**.

Akses Web:
https://erlangga-interview.showcasebyerlangga.my.id/

Akses Aplikasi apk/difolder realease:
https://expo.dev/accounts/erlanggahandika/projects/mobile/builds/ad0def1a-528b-4ac8-8234-a9f73929dfa8


> **Catatan:** Proyek ini merupakan prototipe untuk kebutuhan seleksi. Seluruh data pengguna, perangkat daerah, dan permintaan yang digunakan merupakan data simulasi.

---

## Daftar Isi

- [Gambaran Umum](#gambaran-umum)
- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Struktur Direktori](#struktur-direktori)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi Menggunakan Docker](#instalasi-menggunakan-docker)
- [Instalasi Manual](#instalasi-manual)
- [Konfigurasi Aplikasi Mobile](#konfigurasi-aplikasi-mobile)
  - [Struktur Aplikasi Mobile Secara Kasar](#struktur-aplikasi-mobile)
  - [Instalasi Dependensi Mobile](#instalasi-dependensi-mobile)
  - [Konfigurasi API](#konfigurasi-api)
  - [Menjalankan Aplikasi Mobile](#menjalankan-aplikasi-mobile)
  - [Autentikasi dan Penyimpanan Token](#autentikasi-dan-penyimpanan-token)
- [Build APK Android Menggunakan EAS Build](#build-apk-android-menggunakan-eas-build)
- [Basis Data](#basis-data)
- [Alur Bisnis](#alur-bisnis)
- [Hak Akses Pengguna](#hak-akses-pengguna)
- [Autentikasi dan Keamanan](#autentikasi-dan-keamanan)
- [Dokumentasi REST API](#dokumentasi-rest-api)
  - [Base URL](#base-url)
  - [Autentikasi API](#autentikasi-api)
  - [Ringkasan Endpoint](#ringkasan-endpoint)
  - [Contoh Penggunaan API](#contoh-penggunaan-api)
  - [Penanganan Endpoint Tidak Ditemukan](#penanganan-endpoint-tidak-ditemukan)
- [Pengelolaan Lampiran](#pengelolaan-lampiran)
- [Pengujian](#pengujian)
- [Akun Pengujian](#akun-pengujian)
- [Dokumentasi Tambahan](#dokumentasi-tambahan)
- [Penggunaan AI](#penggunaan-ai)
- [Status Pengembangan](#status-pengembangan)
- [Informasi Pengumpulan](#informasi-pengumpulan)

---

## Gambaran Umum

Sistem ini dirancang untuk membantu proses pengelolaan permintaan pengembangan aplikasi dari perangkat daerah kepada Diskominfo.

Sistem menyediakan satu tempat untuk mencatat pengajuan, melakukan verifikasi, menentukan prioritas, menunjuk developer, dan memantau progres pengerjaan.

Setiap permintaan memiliki informasi, status, penanggung jawab, lampiran, dan riwayat penanganan yang dapat ditelusuri.

### Tujuan

1. Memusatkan pencatatan permintaan pengembangan aplikasi.
2. Mempermudah proses verifikasi dan persetujuan permintaan.
3. Membantu menentukan prioritas pengerjaan.
4. Memudahkan penugasan developer.
5. Memantau perkembangan pengerjaan permintaan.
6. Menyediakan riwayat perubahan status sebagai dokumentasi penanganan.

---

## Fitur Utama

### 1. Pengelolaan Permintaan

- Membuat pengajuan permintaan pengembangan aplikasi.
- Melihat daftar permintaan.
- Melihat informasi detail permintaan.
- Memperbarui informasi permintaan sesuai hak akses.
- Menghapus pengajuan sesuai ketentuan.
- Memantau status dan progres penanganan.

### 2. Verifikasi dan Persetujuan

- Memeriksa permintaan yang diajukan perangkat daerah.
- Memverifikasi permintaan.
- Menolak permintaan dengan alasan.
- Menyetujui permintaan yang telah diverifikasi.
- Menentukan prioritas pengerjaan.
- Menunjuk developer yang bertanggung jawab.

### 3. Pengelolaan Pengerjaan

- Melihat permintaan yang ditugaskan kepada developer.
- Memulai pengerjaan.
- Memperbarui status pengerjaan.
- Menyelesaikan permintaan dengan catatan penyelesaian.

### 4. Riwayat Penanganan

- Mencatat perubahan status permintaan.
- Menyimpan informasi pengguna yang melakukan perubahan.
- Menyimpan waktu perubahan.
- Menyimpan catatan penanganan apabila diperlukan.

### 5. Pengelolaan Lampiran

- Mengunggah dokumen pendukung permintaan.
- Menyimpan berkas pada direktori penyimpanan aplikasi.
- Menghubungkan lampiran dengan permintaan terkait.
- Melihat atau melakukan preview lampiran.

### 6. Aplikasi Web dan Mobile

Sistem dikembangkan dengan pendekatan backend terpusat yang menyediakan layanan untuk aplikasi web dan aplikasi mobile.

Aplikasi web menggunakan CodeIgniter 4, sedangkan aplikasi mobile dikembangkan menggunakan React Native dengan Expo. Keduanya berkomunikasi dengan backend melalui REST API.

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP 8.3 |
| Framework Backend | CodeIgniter 4 |
| Database | MySQL |
| Web Interface | PHP, HTML, CSS, JavaScript, Bootstrap |
| Mobile Framework | React Native |
| Mobile Development Platform | Expo |
| Mobile Language | JavaScript |
| HTTP Client | Axios |
| Secure Token Storage | Expo SecureStore |
| Local Storage | AsyncStorage |
| API | REST API |
| Containerization | Docker |
| Web Server | Apache |
| Database Management | phpMyAdmin |
| Android Build Service | Expo Application Services (EAS Build) |
| Version Control | Git |

Versi pustaka dan dependensi mengikuti konfigurasi pada `composer.json` dan `mobile/package.json`.

---

## Arsitektur Sistem

Sistem menggunakan satu aplikasi CodeIgniter 4 sebagai backend utama.

Aplikasi backend menangani antarmuka web, REST API, autentikasi, validasi, proses bisnis, dan komunikasi dengan database.

Aplikasi mobile menggunakan REST API yang disediakan oleh backend untuk mengakses data dan menjalankan proses sesuai hak akses pengguna.

```text
                       PENGGUNA
                          |
              +-----------+-----------+
              |                       |
              v                       v
         APLIKASI WEB           APLIKASI MOBILE
         CodeIgniter 4          React Native Expo
              |                       |
              +-----------+-----------+
                          |
                          v
                  REST API BACKEND
                    CodeIgniter 4
                          |
             +------------+------------+
             |            |            |
             v            v            v
         Controllers   Services     Models
             |            |            |
             +------------+------------+
                          |
                          v
                     MySQL Database
```

### Penjelasan Komponen

**Backend**

Menangani seluruh proses utama aplikasi, meliputi:

- Antarmuka web.
- REST API.
- Autentikasi dan otorisasi.
- Validasi data.
- Pengelolaan permintaan.
- Pengelolaan status dan riwayat.
- Pengelolaan lampiran.
- Komunikasi dengan database.

**Aplikasi Mobile**

Aplikasi React Native dengan Expo berkomunikasi dengan backend melalui REST API. Pengelolaan autentikasi, penyimpanan token, dan komunikasi HTTP dilakukan melalui modul yang terpisah agar lebih mudah dipelihara.

**Database**

MySQL digunakan sebagai penyimpanan data utama. Database hanya diakses melalui backend, bukan secara langsung oleh aplikasi mobile.

---

## Struktur Direktori

```text
erlangga_interview_base/
│
├── backend/
│   ├── app/
│   │   ├── Config/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   └── Web/
│   │   ├── Database/
│   │   │   ├── Migrations/
│   │   │   └── Seeds/
│   │   ├── Exceptions/
│   │   ├── Libraries/
│   │   ├── Models/
│   │   ├── Services/
│   │   └── Views/
│   │
│   ├── public/
│   ├── tests/
│   ├── writable/
│   ├── vendor/
│   ├── .env
│   ├── composer.json
│   ├── spark
│   └── Dockerfile
│
├── mobile/
│   ├── assets/
│   ├── src/
│   │   ├── api/
│   │   │   └── client.js
│   │   ├── context/
│   │   │   └── AuthContext.js
│   │   ├── screens/
│   │   │   ├── LoginScreen.js
│   │   │   └── HomeScreen.js
│   │   ├── storage/
│   │   │   └── tokenStorage.js
│   │   └── theme.js
│   │
│   ├── .env
│   ├── .env.example
│   ├── .gitignore
│   ├── App.js
│   ├── app.json
│   ├── eas.json
│   ├── index.js
│   ├── package.json
│   └── package-lock.json
│
├── docs/
│   ├── erd/
│   ├── postman/
│   ├── screenshots/
│   │   ├── web/
│   │   └── mobile/
│   ├── pernyataan-ai.md
│   └── arsitektur-sistem.md
│
├── release/
│   └── permintaan-app.apk
│
├── docker-compose.yml
├── .env
├── .env.example
├── .gitignore
└── README.md
```

> Struktur di atas merupakan gambaran direktori utama. Direktori `node_modules/` dan `vendor/` merupakan direktori dependensi yang dihasilkan melalui proses instalasi dan tidak perlu dimasukkan ke repository apabila sudah diatur dalam `.gitignore`.

---

## Persyaratan Sistem

Untuk menjalankan proyek, diperlukan:

- Git.
- Docker dan Docker Compose.
- Composer untuk instalasi manual.
- PHP 8.3 atau versi yang kompatibel dengan konfigurasi proyek.
- MySQL 8 atau MariaDB yang kompatibel.
- Node.js versi yang didukung oleh versi Expo pada proyek.
- npm.
- Android Studio atau perangkat Android untuk menjalankan aplikasi mobile.
- Akun Expo untuk melakukan build menggunakan EAS Build.

---

## Instalasi Menggunakan Docker

### 1. Clone Repository

```bash
git clone https://github.com/erlanggahandika/interview.git

cd interview
```

### 2. Siapkan Environment

```bash
cp .env.example .env
```

Contoh konfigurasi:

```env
MYSQL_DATABASE=permintaan_app
MYSQL_USER=app_user
MYSQL_PASSWORD=ganti_password
MYSQL_ROOT_PASSWORD=ganti_root_password
```

Pastikan konfigurasi database pada `.env` sesuai dengan konfigurasi yang digunakan backend.

### 3. Konfigurasi Backend

Masuk ke direktori backend:

```bash
cd backend
```

Salin file environment:

```bash
cp env .env
```

Sesuaikan konfigurasi database:

```ini
CI_ENVIRONMENT = development

database.default.hostname = db
database.default.database = permintaan_app
database.default.username = app_user
database.default.password = ganti_password
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Kembali ke direktori utama:

```bash
cd ..
```

### 4. Build dan Jalankan Container

```bash
docker compose build

docker compose up -d
```

Periksa container:

```bash
docker compose ps
```

Periksa log:

```bash
docker compose logs -f
```

### 5. Instalasi Dependensi Backend

```bash
docker compose exec web composer install
```

Nama service `web` harus disesuaikan apabila berbeda pada `docker-compose.yml`.

### 6. Jalankan Database Migration

```bash
docker compose exec web php spark migrate
```

### 7. Jalankan Seeder

Apabila seeder tersedia:

```bash
docker compose exec web php spark db:seed NamaSeeder
```

Ganti `NamaSeeder` dengan nama class seeder yang tersedia.

### 8. Akses Aplikasi

| Layanan | URL |
|---|---|
| Aplikasi Web dan API | `http://localhost:8080` |
| REST API | `http://localhost:8080/api` |
| phpMyAdmin | `http://localhost:8081` |

Port mengikuti konfigurasi pada `docker-compose.yml`.

---

## Instalasi Manual

### 1. Masuk ke Direktori Backend

```bash
cd backend
```

### 2. Instal Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp env .env
```

Contoh konfigurasi:

```ini
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = permintaan_app
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 4. Jalankan Migration

```bash
php spark migrate
```

### 5. Jalankan Seeder

```bash
php spark db:seed NamaSeeder
```

### 6. Jalankan Server

```bash
php spark serve
```

Aplikasi dapat diakses melalui:

```text
http://localhost:8080
```

---

## Konfigurasi Aplikasi Mobile

Aplikasi mobile dikembangkan menggunakan React Native dengan Expo dan berada pada direktori:

```text
mobile/
```

Pengembangan aplikasi menggunakan JavaScript dengan pemisahan modul API, autentikasi, penyimpanan token, tampilan, dan konfigurasi tema.

### Struktur Aplikasi Mobile

```text
mobile/
├── assets/
│   └── icon, splash, dan aset aplikasi
│
├── src/
│   ├── api/
│   │   └── client.js
│   │
│   ├── context/
│   │   └── AuthContext.js
│   │
│   ├── screens/
│   │   ├── LoginScreen.js
│   │   └── HomeScreen.js
│   │
│   ├── storage/
│   │   └── tokenStorage.js
│   │
│   └── theme.js
│
├── .env
├── .env.example
├── .gitignore
├── App.js
├── app.json
├── eas.json
├── index.js
├── package.json
└── package-lock.json
```

### Penjelasan Modul

| File | Fungsi |
|---|---|
| `App.js` | Komponen utama aplikasi dan integrasi provider. |
| `index.js` | Entry point aplikasi Expo. |
| `src/api/client.js` | Konfigurasi Axios dan interceptor autentikasi. |
| `src/context/AuthContext.js` | Mengelola status autentikasi, login, dan logout. |
| `src/screens/LoginScreen.js` | Tampilan autentikasi pengguna. |
| `src/screens/HomeScreen.js` | Halaman utama setelah pengguna berhasil login. |
| `src/storage/tokenStorage.js` | Mengelola penyimpanan dan pengambilan token. |
| `src/theme.js` | Konfigurasi warna, font, dan spacing. |
| `app.json` | Konfigurasi aplikasi Expo. |
| `eas.json` | Konfigurasi profil build EAS. |

### Instalasi Dependensi Mobile

Masuk ke direktori mobile:

```bash
cd mobile
```

Instal dependensi:

```bash
npm install
```

Instal library yang digunakan aplikasi:

```bash
npm install axios
```

```bash
npx expo install expo-secure-store @react-native-async-storage/async-storage expo-font @expo-google-fonts/inter react-native-safe-area-context
```

Versi dependensi mengikuti kompatibilitas Expo SDK yang digunakan proyek.

### Konfigurasi API

Aplikasi mobile menggunakan variabel environment `EXPO_PUBLIC_API_URL` untuk menentukan alamat backend.

Buat file `.env` berdasarkan `.env.example`:

```bash
cp .env.example .env
```

Contoh isi `.env`:

```env
EXPO_PUBLIC_API_URL=http://10.0.2.2:8080/api
```

Alamat backend disesuaikan dengan lingkungan yang digunakan.

| Lingkungan | Base URL |
|---|---|
| Android Emulator | `http://10.0.2.2:8080/api` |
| iOS Simulator | `http://localhost:8080/api` |
| Perangkat Android fisik | `http://IP-KOMPUTER:8080/api` |

Untuk perangkat fisik, pastikan perangkat dan komputer berada pada jaringan yang sama serta backend dapat diakses melalui alamat IP komputer.

> `localhost` pada perangkat fisik merujuk ke perangkat itu sendiri, bukan komputer yang menjalankan backend.

### Menjalankan Aplikasi Mobile

Pastikan backend sudah berjalan, kemudian jalankan:

```bash
cd mobile

npx expo start
```

Untuk menjalankan pada Android Emulator:

```bash
npx expo start --android
```

Untuk menjalankan pada iOS Simulator:

```bash
npx expo start --ios
```

Perintah simulator membutuhkan lingkungan pengembangan yang sesuai dengan platform tersebut.

### Autentikasi dan Penyimpanan Token

Aplikasi mobile menggunakan Bearer Token untuk berkomunikasi dengan REST API backend.

Pengelolaan autentikasi dipisahkan melalui `AuthContext.js`, sedangkan penyimpanan token ditangani oleh `tokenStorage.js`.

Mekanisme penyimpanan:

- **Expo SecureStore:** menyimpan token autentikasi secara aman pada perangkat Android dan iOS.
- **AsyncStorage:** menyimpan informasi lokal non-sensitif, seperti data profil pengguna.
- **Axios Interceptor:** menyertakan token pada request API yang membutuhkan autentikasi.
- **Session Restoration:** memulihkan sesi pengguna ketika aplikasi dibuka kembali.
- **Unauthorized Handling:** menangani respons HTTP 401 dengan mengakhiri sesi autentikasi pengguna.

Pada platform web, penyimpanan token menggunakan fallback yang sesuai karena Expo SecureStore ditujukan untuk platform native.

---

## Build APK Android Menggunakan EAS Build

Aplikasi mobile menggunakan Expo Application Services (EAS) untuk melakukan proses build Android di cloud.

Dengan EAS Build, proses kompilasi aplikasi Android tidak harus dilakukan secara lokal menggunakan Android Studio.

### 1. Instalasi dan Pemeriksaan EAS CLI

EAS CLI dapat dijalankan menggunakan `npx` sehingga tidak perlu memasang paket secara global.

```bash
npx eas-cli@latest --version
```

### 2. Login ke Akun Expo

```bash
npx eas-cli@latest login
```

Masukkan akun Expo yang digunakan untuk proses build.

### 3. Konfigurasi EAS Build

Pastikan berada di direktori aplikasi mobile:

```bash
cd mobile
```

Jalankan:

```bash
npx eas-cli@latest build:configure
```

Pilih platform:

```text
Android
```

Setelah konfigurasi berhasil, proyek akan memiliki file `eas.json`.

### 4. Konfigurasi Profil Build

Contoh konfigurasi `eas.json`:

```json
{
  "build": {
    "development": {
      "developmentClient": true,
      "distribution": "internal",
      "android": {
        "buildType": "apk"
      }
    },
    "preview": {
      "distribution": "internal",
      "android": {
        "buildType": "apk"
      }
    },
    "production": {
      "android": {
        "buildType": "app-bundle"
      }
    }
  }
}
```

Keterangan profil:

| Profil | Fungsi |
|---|---|
| `development` | Build untuk pengembangan dengan development client. |
| `preview` | Build APK untuk pengujian dan instalasi langsung pada perangkat Android. |
| `production` | Build Android App Bundle (AAB) untuk distribusi produksi. |

Profil `preview` digunakan untuk menghasilkan APK yang dapat dipasang langsung pada perangkat Android.

### 5. Periksa Konfigurasi Aplikasi

Pastikan `app.json` memiliki identitas aplikasi Android yang valid.

Contoh:

```json
{
  "expo": {
    "name": "Permintaan App",
    "slug": "permintaan-app",
    "version": "1.0.0",
    "orientation": "portrait",
    "android": {
      "package": "id.myapp.permintaan"
    }
  }
}
```

Ganti `android.package` dengan application ID yang unik dan sesuai identitas proyek.

Jika `app.json` sudah memiliki konfigurasi lain, cukup sesuaikan properti yang diperlukan tanpa menghapus konfigurasi yang sudah ada.

### 6. Jalankan Build APK

Pastikan backend URL dan konfigurasi aplikasi sudah sesuai dengan lingkungan pengujian.

Kemudian jalankan:

```bash
npx eas-cli@latest build --platform android --profile preview
```

EAS akan menjalankan proses build di cloud.

Proses ini dapat memerlukan waktu beberapa menit atau lebih, tergantung antrean dan proses kompilasi.

### 7. Unduh APK

Setelah proses build selesai, EAS akan memberikan tautan hasil build.

Unduh file APK melalui tautan tersebut.

Simpan APK pada direktori repository:

```text
release/permintaan-app.apk
```

Struktur hasil pengumpulan:

```text
erlangga_interview_base/
├── backend/
├── mobile/
├── docs/
├── release/
│   └── permintaan-app.apk
├── docker-compose.yml
└── README.md
```

### 8. Instalasi APK pada Android

APK dapat dipindahkan ke perangkat Android dan dipasang secara langsung.

Pastikan perangkat mengizinkan instalasi aplikasi dari sumber yang digunakan.

Setelah instalasi, jalankan aplikasi dan pastikan backend dapat diakses dari perangkat tersebut.

> **Catatan:** Build `preview` menghasilkan APK untuk pengujian internal. Pastikan URL backend yang digunakan aplikasi dapat dijangkau dari perangkat Android. Jangan menggunakan alamat `localhost` komputer pada konfigurasi APK untuk perangkat fisik.

---

## Basis Data

Sistem menggunakan MySQL sebagai basis data utama.

| Tabel | Fungsi |
|---|---|
| `perangkat_daerah` | Menyimpan data perangkat daerah. |
| `users` | Menyimpan akun dan informasi pengguna. |
| `api_tokens` | Menyimpan hash token autentikasi API. |
| `permintaan` | Menyimpan data permintaan pengembangan aplikasi. |
| `riwayatstatus` | Menyimpan riwayat perubahan status permintaan. |
| `lampiran` | Menyimpan informasi berkas lampiran permintaan. |

### Relasi Utama

- Satu perangkat daerah dapat memiliki banyak pengguna.
- Satu perangkat daerah dapat mengajukan banyak permintaan.
- Satu permintaan dapat memiliki banyak riwayat status.
- Satu permintaan dapat memiliki banyak lampiran.
- Satu pengguna dapat menangani banyak perubahan status.
- Satu developer dapat menerima beberapa penugasan permintaan.

Diagram relasi database dapat dilihat pada:

```text
docs/erd/
```

---

## Alur Bisnis

Alur utama pengelolaan permintaan:

```text
                  PENGAJUAN
                      |
                      v
                  DIAJUKAN
                      |
                      v
                 VERIFIKASI
                      |
            +---------+---------+
            |                   |
            v                   v
         DITOLAK            DIVERIFIKASI
                                |
                                v
                            PERSETUJUAN
                                |
                     +----------+----------+
                     |                     |
                     v                     v
                  DITOLAK              DISETUJUI
                                            |
                                            v
                                    PENUGASAN DEVELOPER
                                            |
                                            v
                                        DIKERJAKAN
                                            |
                                            v
                                          SELESAI
```

### Penjelasan Status

| Status | Keterangan |
|---|---|
| `diajukan` | Permintaan baru dikirim oleh perangkat daerah. |
| `diverifikasi` | Permintaan telah melalui proses verifikasi. |
| `ditolak` | Permintaan tidak diterima dan harus disertai alasan penolakan. |
| `disetujui` | Permintaan disetujui untuk ditindaklanjuti. |
| `dikerjakan` | Permintaan sedang dikerjakan oleh developer. |
| `selesai` | Pengerjaan permintaan telah diselesaikan. |

### Aturan Bisnis

1. Perangkat daerah hanya dapat mengelola permintaan sesuai ruang lingkup aksesnya.
2. Permintaan yang baru diajukan harus melalui proses verifikasi.
3. Permintaan yang ditolak harus memiliki alasan penolakan.
4. Permintaan yang disetujui harus memiliki prioritas dan developer yang ditugaskan.
5. Developer hanya dapat menangani permintaan sesuai penugasannya.
6. Penyelesaian permintaan harus disertai catatan penyelesaian.
7. Setiap perubahan status dicatat dalam riwayat penanganan.
8. Perubahan status harus mengikuti aturan transisi yang ditentukan backend.

---

## Hak Akses Pengguna

| Peran | Tanggung Jawab |
|---|---|
| Admin | Mengelola dan memantau permintaan, melakukan verifikasi, persetujuan, penolakan, serta penugasan developer. |
| Developer | Melihat permintaan yang ditugaskan dan memperbarui progres pengerjaan. |
| Operator Perangkat Daerah | Mengajukan dan memantau permintaan dari perangkat daerahnya. |

Hak akses diperiksa pada backend. Pembatasan akses tidak hanya mengandalkan tampilan antarmuka, tetapi juga diterapkan pada proses pengolahan data.

---

## Autentikasi dan Keamanan

### Autentikasi API

API menggunakan mekanisme Bearer Token.

Alur autentikasi:

1. Pengguna mengirimkan username dan password.
2. Backend memvalidasi kredensial.
3. Jika valid, backend menghasilkan token autentikasi.
4. Token dikirimkan kepada aplikasi klien.
5. Aplikasi klien menyertakan token pada request API berikutnya.
6. Backend memvalidasi token sebelum memproses request yang membutuhkan autentikasi.

Token API disimpan dalam bentuk hash SHA-256 pada database. Token asli diberikan kepada pengguna ketika proses autentikasi berhasil dan tidak disimpan sebagai teks biasa di database.

### Pembatasan Akses

Backend melakukan pemeriksaan terhadap:

- Status autentikasi pengguna.
- Peran pengguna.
- Kepemilikan permintaan.
- Penugasan developer.
- Kelayakan perubahan status.
- Validasi input sebelum data diproses.

### Validasi Data

Validasi dilakukan pada backend untuk memastikan data yang diterima sesuai dengan kebutuhan aplikasi.

### Konfigurasi Environment

Informasi sensitif seperti kredensial database dan konfigurasi aplikasi disimpan dalam file environment.

File `.env` tidak boleh dimasukkan ke repository.

---

# Dokumentasi REST API

REST API digunakan sebagai penghubung antara aplikasi klien dengan backend CodeIgniter 4.

Seluruh route API didefinisikan pada:

```text
backend/app/Config/Routes.php
```

Namespace controller API:

```php
App\Controllers\Api
```

## Base URL

Untuk lingkungan lokal:

```text
http://localhost:8080/api
```

Untuk lingkungan produksi, ganti dengan alamat backend yang digunakan.

## Autentikasi API

Seluruh endpoint di dalam grup `auth` membutuhkan Bearer Token, kecuali endpoint login.

Format header:

```http
Authorization: Bearer TOKEN_PENGGUNA
Accept: application/json
```

Token diperoleh melalui endpoint login.

## Ringkasan Endpoint

### 1. Autentikasi

| Method | Endpoint | Fungsi | Hak Akses |
|---|---|---|---|
| POST | `/api/login` | Melakukan autentikasi pengguna dan mendapatkan token akses. | Publik |
| POST | `/api/logout` | Mengakhiri autentikasi dengan menghapus token pengguna. | Terautentikasi |
| GET | `/api/me` | Mengambil informasi pengguna yang sedang login. | Terautentikasi |

Endpoint login menggunakan filter `throttle` untuk membatasi percobaan login maksimal 5 kali per menit per IP sesuai konfigurasi filter.

### 2. Pengelolaan Permintaan

| Method | Endpoint | Fungsi | Hak Akses |
|---|---|---|---|
| GET | `/api/permintaan` | Mengambil daftar permintaan sesuai ruang lingkup akses pengguna. | Terautentikasi |
| GET | `/api/permintaan/{id}` | Mengambil detail permintaan berdasarkan ID. | Terautentikasi |
| POST | `/api/permintaan` | Membuat pengajuan permintaan baru. | Operator |
| PUT | `/api/permintaan/{id}` | Memperbarui pengajuan yang memenuhi ketentuan. | Operator |
| DELETE | `/api/permintaan/{id}` | Menghapus pengajuan yang memenuhi ketentuan. | Operator |

### 3. Pengelolaan Status Permintaan

| Method | Endpoint | Fungsi | Hak Akses |
|---|---|---|---|
| PATCH | `/api/permintaan/{id}/status` | Memperbarui status dan menjalankan proses penanganan permintaan. | Admin dan Developer |

Endpoint ini digunakan untuk menjalankan proses verifikasi, penolakan, persetujuan, memulai pengerjaan, hingga menyelesaikan permintaan sesuai aturan transisi status backend.

Pada proses persetujuan, admin dapat menentukan prioritas dan developer yang bertanggung jawab.

### 4. Pengelolaan Lampiran

| Method | Endpoint | Fungsi | Hak Akses |
|---|---|---|---|
| POST | `/api/permintaan/{id}/lampiran` | Mengunggah lampiran untuk permintaan tertentu. | Terautentikasi dan berhak mengakses permintaan |
| GET | `/api/permintaan/{id}/lampiran/{lampiran_id}` | Melihat atau melakukan preview lampiran. | Terautentikasi dan berhak mengakses permintaan |

Parameter preview:

- `id`: ID permintaan.
- `lampiran_id`: ID lampiran.

### 5. Data Pendukung

| Method | Endpoint | Fungsi | Hak Akses |
|---|---|---|---|
| GET | `/api/data-statistik-admin` | Mengambil data statistik admin. | Admin |
| GET | `/api/getdeveloper` | Mengambil data developer untuk kebutuhan penugasan. | Admin |
| GET | `/api/get-data-users` | Mengambil data pengguna. | Admin |

## Contoh Penggunaan API

Contoh berikut menggunakan `curl`. Sesuaikan alamat server dan data dengan lingkungan pengujian.

### 1. Login

**Endpoint:**

```http
POST /api/login
```

**Request:**

```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "username": "admin",
    "password": "Admin#2026"
  }'
```

Jika autentikasi berhasil, backend mengembalikan respons login yang berisi informasi pengguna dan token akses.

Simpan token yang diterima untuk digunakan pada request berikutnya.

### 2. Mengambil Informasi Pengguna

**Endpoint:**

```http
GET /api/me
```

**Request:**

```bash
curl -X GET http://localhost:8080/api/me \
  -H "Authorization: Bearer TOKEN_PENGGUNA" \
  -H "Accept: application/json"
```

### 3. Mengambil Daftar Permintaan

**Endpoint:**

```http
GET /api/permintaan
```

**Request:**

```bash
curl -X GET http://localhost:8080/api/permintaan \
  -H "Authorization: Bearer TOKEN_PENGGUNA" \
  -H "Accept: application/json"
```

Backend mengembalikan daftar permintaan sesuai hak akses pengguna.

### 4. Melihat Detail Permintaan

**Endpoint:**

```http
GET /api/permintaan/{id}
```

**Request:**

```bash
curl -X GET http://localhost:8080/api/permintaan/1 \
  -H "Authorization: Bearer TOKEN_PENGGUNA" \
  -H "Accept: application/json"
```

Ganti `1` dengan ID permintaan yang ingin dilihat.

### 5. Membuat Pengajuan Permintaan

**Endpoint:**

```http
POST /api/permintaan
```

Endpoint ini hanya dapat digunakan oleh pengguna dengan peran operator.

**Request:**

```bash
curl -X POST http://localhost:8080/api/permintaan \
  -H "Authorization: Bearer TOKEN_OPERATOR" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "judul": "Pengembangan Aplikasi Pelayanan",
    "deskripsi": "Permintaan pengembangan aplikasi pelayanan berbasis web",
    "jenis": "Aplikasi Web",
    "target_tanggal": "2027-01-30"
  }'
```

Nama field dan format tanggal harus mengikuti validasi input aktual pada controller dan service.

### 6. Memperbarui Pengajuan

**Endpoint:**

```http
PUT /api/permintaan/{id}
```

Endpoint ini digunakan oleh operator untuk memperbarui pengajuan yang masih berstatus `diajukan` dan berada dalam ruang lingkup perangkat daerahnya.

**Request:**

```bash
curl -X PUT http://localhost:8080/api/permintaan/1 \
  -H "Authorization: Bearer TOKEN_OPERATOR" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "judul": "Pengembangan Aplikasi Pelayanan",
    "jenis": "Aplikasi Web",
    "deskripsi": "Pembaruan kebutuhan pengembangan aplikasi",
    "target_tanggal": "2027-02-15"
  }'
```

### 7. Menghapus Pengajuan

**Endpoint:**

```http
DELETE /api/permintaan/{id}
```

Penghapusan hanya dapat dilakukan oleh operator apabila pengajuan memenuhi ketentuan penghapusan pada backend.

**Request:**

```bash
curl -X DELETE http://localhost:8080/api/permintaan/1 \
  -H "Authorization: Bearer TOKEN_OPERATOR" \
  -H "Accept: application/json"
```

### 8. Memperbarui Status Permintaan

**Endpoint:**

```http
PATCH /api/permintaan/{id}/status
```

Endpoint ini digunakan oleh admin dan developer untuk memperbarui status permintaan.

**Contoh verifikasi:**

```bash
curl -X PATCH http://localhost:8080/api/permintaan/1/status \
  -H "Authorization: Bearer TOKEN_ADMIN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "status": "diverifikasi"
  }'
```

**Contoh persetujuan dan penugasan developer:**

```json
{
  "status": "disetujui",
  "prioritas": "tinggi",
  "developer_id": 2
}
```

**Contoh penolakan:**

```json
{
  "status": "ditolak",
  "alasan_penolakan": "Permintaan belum memenuhi persyaratan."
}
```

**Contoh memulai pengerjaan:**

```json
{
  "status": "dikerjakan",
  "catatan": "Pengerjaan permintaan mulai dilakukan."
}
```

**Contoh penyelesaian:**

```json
{
  "status": "selesai",
  "catatan": "Pengembangan aplikasi telah selesai."
}
```

> Nama field pada contoh payload harus dicocokkan dengan validasi aktual pada controller dan service. Perubahan status tetap mengikuti transisi yang diperbolehkan backend.

### 9. Mengambil Data Statistik Admin

**Endpoint:**

```http
GET /api/data-statistik-admin
```

**Request:**

```bash
curl -X GET http://localhost:8080/api/data-statistik-admin \
  -H "Authorization: Bearer TOKEN_ADMIN" \
  -H "Accept: application/json"
```

Endpoint ini digunakan untuk mengambil data statistik yang diperlukan pada halaman admin.

### 10. Mengambil Data Developer

**Endpoint:**

```http
GET /api/getdeveloper
```

**Request:**

```bash
curl -X GET http://localhost:8080/api/getdeveloper \
  -H "Authorization: Bearer TOKEN_ADMIN" \
  -H "Accept: application/json"
```

Digunakan untuk mengambil daftar developer yang dapat ditampilkan pada pilihan penugasan developer.

### 11. Mengambil Data Pengguna

**Endpoint:**

```http
GET /api/get-data-users
```

**Request:**

```bash
curl -X GET http://localhost:8080/api/get-data-users \
  -H "Authorization: Bearer TOKEN_ADMIN" \
  -H "Accept: application/json"
```

Endpoint ini digunakan untuk mengambil data pengguna oleh admin.

### 12. Mengunggah Lampiran

**Endpoint:**

```http
POST /api/permintaan/{id}/lampiran
```

Pengunggahan menggunakan format `multipart/form-data`.

**Request:**

```bash
curl -X POST http://localhost:8080/api/permintaan/1/lampiran \
  -H "Authorization: Bearer TOKEN_PENGGUNA" \
  -H "Accept: application/json" \
  -F "lampiran=@/path/ke/dokumen.pdf"
```

Keterangan:

- `1` merupakan ID permintaan.
- `/path/ke/dokumen.pdf` merupakan lokasi file yang akan diunggah.
- `lampiran` merupakan contoh nama field file. Sesuaikan dengan implementasi controller apabila berbeda.

### 13. Melihat Lampiran

**Endpoint:**

```http
GET /api/permintaan/{id}/lampiran/{lampiran_id}
```

**Request:**

```bash
curl -X GET http://localhost:8080/api/permintaan/1/lampiran/1 \
  -H "Authorization: Bearer TOKEN_PENGGUNA"
```

Endpoint ini digunakan untuk menampilkan atau melakukan preview dokumen maupun gambar yang terkait dengan permintaan.

### 14. Logout

**Endpoint:**

```http
POST /api/logout
```

**Request:**

```bash
curl -X POST http://localhost:8080/api/logout \
  -H "Authorization: Bearer TOKEN_PENGGUNA" \
  -H "Accept: application/json"
```

Endpoint logout digunakan untuk mengakhiri autentikasi dengan menghapus token yang sedang digunakan.

## Penanganan Endpoint Tidak Ditemukan

Backend menyediakan route khusus untuk menangani endpoint API yang tidak terdaftar.

Request dengan metode berikut yang tidak cocok dengan route terdaftar akan diarahkan ke `NotFoundController`:

- GET
- POST
- PUT
- PATCH
- DELETE

Respons dikembalikan dalam format JSON dengan status HTTP `404 Not Found`.

## Filter API

| Filter | Fungsi |
|---|---|
| `auth` | Memastikan pengguna memiliki autentikasi Bearer Token yang valid. |
| `role` | Membatasi akses endpoint berdasarkan peran pengguna. |
| `throttle` | Membatasi jumlah percobaan login. |

Filter diterapkan pada route sebelum request diproses oleh controller.

---

## Pengelolaan Lampiran

Lampiran digunakan sebagai dokumen pendukung dalam pengajuan permintaan pengembangan aplikasi.

Contoh dokumen pendukung:

- Surat permohonan pengembangan aplikasi.
- Dokumen kebutuhan sistem.
- Dokumen spesifikasi atau alur proses bisnis.
- Dokumen pendukung lainnya.

Berkas lampiran dikelola oleh backend dan disimpan pada direktori penyimpanan aplikasi.

Lokasi penyimpanan:

```text
backend/writable/uploads/lampiran/
```

Informasi berkas disimpan dalam database dan dihubungkan dengan permintaan terkait.

Jenis berkas dan batas ukuran mengikuti validasi yang diterapkan pada backend.

---

## Pengujian

Aspek pengujian meliputi:

- Autentikasi pengguna.
- Pembatasan akses berdasarkan peran.
- Pengajuan permintaan.
- Pembaruan dan penghapusan pengajuan.
- Verifikasi permintaan.
- Penolakan permintaan.
- Persetujuan dan penentuan prioritas.
- Penugasan developer.
- Perubahan status pengerjaan.
- Pencatatan riwayat status.
- Pengunggahan lampiran.
- Validasi input.
- Penanganan request tanpa autentikasi.
- Penanganan request tanpa izin.
- Penanganan endpoint yang tidak ditemukan.
- Pengujian komunikasi aplikasi mobile dengan backend.

Dokumentasi pengujian API dapat ditempatkan pada:

```text
docs/postman/
```

---

## Akun Pengujian

Akun berikut digunakan sebagai data simulasi untuk kebutuhan pengujian aplikasi.

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin#2026` |
| Developer | `dev1` | `Dev#2026` |
| Developer | `dev2` | `Dev#2026` |
| Operator Perangkat Daerah | `operator.dinas` | `Operator#2026` |
| Operator Kecamatan | `operator.kecamatan` | `Operator#2026` |

> Akun di atas hanya untuk lingkungan pengujian. Jangan menggunakan kredensial tersebut pada lingkungan produksi.

---

## Dokumentasi Tambahan

Dokumentasi pendukung proyek disimpan dalam direktori `docs/`.

| Direktori / File | Keterangan |
|---|---|
| `docs/erd/` | Diagram relasi database. |
| `docs/postman/` | Dokumentasi dan koleksi pengujian API. |
| `docs/screenshots/web/` | Dokumentasi tampilan aplikasi web. |
| `docs/screenshots/mobile/` | Dokumentasi tampilan aplikasi mobile. |
| `docs/pernyataan-ai.md` | Pernyataan penggunaan AI dalam pengembangan proyek. |
| `docs/arsitektur-sistem.md` | Dokumentasi arsitektur sistem. |

---

## Penggunaan AI

AI digunakan sebagai alat bantu selama proses pengembangan, antara lain untuk:

- Membantu memahami dan mengevaluasi pendekatan implementasi.
- Membantu mengidentifikasi potensi kesalahan kode.
- Membantu menyusun dan memperbaiki dokumentasi.
- Memberikan masukan terhadap struktur kode dan keamanan aplikasi.
- Membantu proses debugging.

Seluruh keputusan implementasi, penyesuaian kode, pengujian, dan integrasi tetap dilakukan serta diperiksa oleh pengembang.

Rincian penggunaan AI dapat dilihat pada:

```text
docs/pernyataan-ai.md
```

---

## Status Pengembangan

| Komponen | Status |
|---|---|
| Struktur backend CodeIgniter 4 | Dikembangkan |
| Konfigurasi database | Dikembangkan |
| Autentikasi API | Dikembangkan |
| Pengelolaan permintaan | Dikembangkan |
| Verifikasi dan persetujuan | Dikembangkan |
| Penentuan prioritas dan developer | Dikembangkan |
| Riwayat perubahan status | Dikembangkan |
| Pengelolaan lampiran | Dikembangkan |
| Antarmuka web | Dikembangkan |
| Aplikasi mobile React Native Expo | Dikembangkan |
| Integrasi REST API mobile | Dikembangkan |
| Konfigurasi EAS Build | Dikembangkan |
| Build APK Android | Dikembangkan |
| Dokumentasi API | Dikembangkan |


Status pada tabel ini tidak menggantikan hasil pengujian. Setiap fitur perlu diverifikasi melalui aplikasi dan API sebelum dinyatakan selesai sepenuhnya.

---

## Informasi Pengumpulan

**Nama Proyek:** Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

**Instansi:** Dinas Komunikasi dan Informatika Kabupaten Lampung Utara

**Keperluan:** Tugas Proyek Seleksi Tenaga Ahli Full Stack Developer Tahun 2026

**Repository:**

https://github.com/erlanggahandika/perangkat_daerah

**Tag Snapshot:**

```text
snapshot-10des
```

**File APK:**

File APK aplikasi mobile dapat ditempatkan pada direktori:

```text
release/permintaan-app.apk
```

---

