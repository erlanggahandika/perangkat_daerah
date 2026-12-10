# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Prototipe sistem untuk mencatat, memverifikasi, memprioritaskan, menugaskan, dan memantau permintaan pengembangan aplikasi dari perangkat daerah kepada Dinas Komunikasi dan Informatika Kabupaten Lampung Utara.

Proyek ini dikembangkan sebagai bagian dari **Tugas Proyek Seleksi Tenaga Ahli Full Stack Developer, Dinas Komunikasi dan Informatika Kabupaten Lampung Utara Tahun 2026**.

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

### 6. Aplikasi Web dan Mobile

Sistem dikembangkan dengan pendekatan backend terpusat yang menyediakan layanan untuk aplikasi web dan aplikasi mobile.

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP 8.3 |
| Framework Backend | CodeIgniter 4 |
| Database | MySQL |
| Web Interface | PHP, HTML, CSS, JavaScript, Bootstrap |
| Mobile | React Native dengan Expo |
| API | REST API |
| Containerization | Docker |
| Web Server | Apache |
| Database Management | phpMyAdmin |
| Version Control | Git |

Versi pustaka dan dependensi mengikuti konfigurasi pada `composer.json` dan `package.json` masing-masing aplikasi.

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

Aplikasi React Native Expo berkomunikasi dengan backend melalui REST API. Dengan demikian, aturan bisnis dan pengelolaan data tetap berada di backend.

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
│   ├── writable/
│   ├── vendor/
│   ├── .env
│   ├── composer.json
│   ├── spark
│   └── Dockerfile
│
├── mobile/
│   └── expo/
│
├── docs/
│   ├── erd/
│   ├── postman/
│   ├── screenshots/
│   │   ├── web/
│   │   └── mobile/
│   └── pernyataan-ai.md
│
├── release/
│
├── docker-compose.yml
├── .env
├── .env.example
└── README.md
```

> Struktur di atas merupakan gambaran direktori utama. Beberapa direktori dapat berisi subdirektori atau berkas tambahan sesuai implementasi.

---

## Persyaratan Sistem

Untuk menjalankan proyek, diperlukan:

- Docker dan Docker Compose.
- Git.
- Composer (untuk instalasi manual).
- PHP 8.3 atau versi yang kompatibel dengan konfigurasi proyek.
- MySQL 8 atau MariaDB yang kompatibel.
- Node.js dan npm untuk aplikasi mobile.
- Android Studio atau perangkat Android untuk menjalankan aplikasi mobile.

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
| Aplikasi Web dan API | http://localhost:8080 |
| REST API | http://localhost:8080/api |
| phpMyAdmin | http://localhost:8081 |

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

Aplikasi mobile berada pada direktori:

```text
mobile/expo/
```

### 1. Instal Dependensi

```bash
cd mobile/expo

npm install
```

### 2. Konfigurasi API

Sesuaikan alamat backend dengan lingkungan yang digunakan.

| Lingkungan | Base URL |
|---|---|
| Android Emulator | `http://10.0.2.2:8080/api` |
| iOS Simulator | `http://localhost:8080/api` |
| Perangkat Android fisik | `http://IP-KOMPUTER:8080/api` |

Untuk perangkat fisik, pastikan perangkat dan komputer berada pada jaringan yang sama.

### 3. Jalankan Expo

```bash
npx expo start
```

Jalankan aplikasi menggunakan emulator Android atau perangkat yang mendukung Expo.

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
        DITOLAK              DIVERIFIKASI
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

### 3. Pengelolaan Status Permintaan

| Method | Endpoint | Fungsi | Hak Akses |
|---|---|---|---|
| PATCH | `/api/permintaan/{id}/status` | Memperbarui status dan menjalankan proses penanganan permintaan. | Admin dan Developer |

Endpoint ini digunakan untuk menjalankan proses verifikasi, penolakan, persetujuan, memulai pengerjaan, hingga menyelesaikan permintaan sesuai aturan transisi status backend.

Pada proses persetujuan, admin dapat menentukan prioritas dan developer yang bertanggung jawab.

### 4. Pengelolaan Lampiran

| Method | Endpoint | Fungsi | Hak Akses |
|---|---|---|---|
| POST | `/api/permintaan/{id}/lampiran` | Mengunggah lampiran untuk permintaan tertentu. | Pengguna yang berhak melihat permintaan |
| GET | `/api/permintaan/{id}/lampiran/{lampiran_id}` | Melihat atau melakukan preview lampiran. | Pengguna yang berhak melihat permintaan |

Endpoint preview menggunakan dua parameter:
- `id`: ID permintaan.
- `lampiran_id`: ID lampiran.

### 5. Data Pendukung

| Method | Endpoint | Fungsi | Hak Akses |
|---|---|---|---|
| GET | `/api/getdeveloper` | Mengambil data developer untuk kebutuhan pilihan penugasan developer. | Admin dan Developer |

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

Digunakan untuk mengetahui identitas dan informasi pengguna yang sedang terautentikasi.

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
    "tujuan": "Mempermudah proses pelayanan masyarakat"
  }'
```

Nama field pada contoh perlu disesuaikan dengan validasi input pada `PermintaanController::store()`.

### 6. Memperbarui Status Permintaan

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
  "catatan": "Permintaan belum memenuhi persyaratan."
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

> Nama field catatan dan bentuk payload harus mengikuti validasi aktual pada controller dan service. Contoh di atas menggambarkan data yang dikirim untuk setiap proses, bukan jaminan bahwa seluruh nama field sudah identik dengan implementasi.

Perubahan status harus mengikuti transisi yang diperbolehkan backend. Request dengan transisi tidak valid akan ditolak.

### 7. Mengambil Data Developer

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

### 8. Mengunggah Lampiran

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

Backend akan memproses file dan menghubungkannya dengan permintaan terkait sesuai validasi yang diterapkan.

### 9. Melihat Lampiran

**Endpoint:**

```http
GET /api/permintaan/{id}/lampiran/{lampiran_id}
```

**Request:**

```bash
curl -X GET http://localhost:8080/api/permintaan/1/lampiran/1 \
  -H "Authorization: Bearer TOKEN_PENGGUNA"
```

Parameter:

| Parameter | Keterangan |
|---|---|
| `id` | ID permintaan. |
| `lampiran_id` | ID lampiran yang ingin dilihat. |

Endpoint ini digunakan untuk menampilkan atau melakukan preview dokumen maupun gambar yang terkait dengan permintaan.

### 10. Logout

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
backend/writable/uploads/
```

Informasi berkas disimpan dalam database dan dihubungkan dengan permintaan terkait.

Jenis berkas dan batas ukuran mengikuti validasi yang diterapkan pada backend.

---

## Pengujian

Aspek pengujian meliputi:

- Autentikasi pengguna.
- Pembatasan akses berdasarkan peran.
- Pengajuan permintaan.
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
| Aplikasi mobile Expo | Dikembangkan |
| Docker | Dikembangkan |
| Dokumentasi API | Dikembangkan |
| Pengujian menyeluruh | Perlu dilengkapi |

Status pada tabel ini tidak menggantikan hasil pengujian. Setiap fitur perlu diverifikasi melalui aplikasi dan API sebelum dinyatakan selesai sepenuhnya.

---

## Informasi Pengumpulan

**Nama Proyek:** Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

**Instansi:** Dinas Komunikasi dan Informatika Kabupaten Lampung Utara

**Keperluan:** Tugas Proyek Seleksi Tenaga Ahli Full Stack Developer Tahun 2026

**Repository:**

https://github.com/erlanggahandika/interview

**Tag Snapshot:**

```text
snapshot-10des
```

**File APK:**

File APK aplikasi mobile dapat ditempatkan pada direktori:

```text
release/
```


---

## Penutup

Proyek ini merupakan prototipe sistem pengelolaan permintaan pengembangan aplikasi yang mengintegrasikan proses pengajuan, verifikasi, persetujuan, penugasan, pengerjaan, hingga penyelesaian permintaan dalam satu sistem.

Dengan backend terpusat dan dukungan REST API, sistem dirancang agar dapat digunakan melalui aplikasi web maupun mobile dengan pengelolaan data dan aturan bisnis yang konsisten.