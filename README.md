# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah


Prototipe sistem untuk mencatat, memverifikasi, memprioritaskan, dan memantau permintaan pengembangan aplikasi dari perangkat daerah kepada Diskominfo, dari pengajuan sampai selesai. Dibangun untuk Tugas Proyek Seleksi Tenaga Ahli Full Stack Developer, Diskominfo Kabupaten Lampung Utara 2026.


> Note: Semua data di repositori ini fiktif.


---


## 1. Identitas


| Item | Isi |
|---|---|
| Nama | Erlangga Handika |
| Backend API | CodeIgniter 4 (REST API, port 8082) |
| PHP | 8.2+ |
| Database | MySQL 8 / MariaDB 10.6+ |
| Frontend web | CodeIgniter 4 Views, HTML5, CSS3, JavaScript, Bootstrap 5.3, DataTables (port 8080) |
| Mobile | React Native + Expo target Android 10+ |
| Autentikasi | Website melalui sesi; API/mobile menggunakan Bearer Token dengan hash SHA-256 |
| Zona waktu | Asia/Jakarta (WIB) |
| Tag snapshot | `snapshot-10des` |


---


## 2. Arsitektur

```text
┌────────────────────┐       HTTP/JSON        ┌──────────────────────────┐
│ Browser             │ ─────────────────────► │ backend/web              │
│ Website             │ ◄───────────────────── │ CI4 Views + Bootstrap    │
└────────────────────┘                         └────────────┬─────────────┘
                                                           │ HTTP/JSON
                                                           │ request ke API
┌────────────────────┐       Bearer token                    ▼
│ Mobile             │ ─────────────────────► ┌──────────────────────────┐
│ React Native Expo  │ ◄───────────────────── │ backend/api              │
└────────────────────┘                         │ CI4 REST API             │
                                               │ Auth, Filter, Service,  │
                                               │ Model, Migration        │
                                               └────────────┬─────────────┘
                                                            │
                                                            ▼
                                                     ┌──────────────┐
                                                     │ MySQL 8      │
                                                     └──────────────┘
```

- **`backend/api` adalah backend utama** dan satu-satunya komponen yang mengelola database, migration, seeder, model, autentikasi API, validasi, serta business logic.
- **`backend/web` adalah aplikasi website/frontend** berbasis CodeIgniter 4 Views + Bootstrap. Website mengambil dan mengirim data melalui HTTP ke REST API, bukan mengakses MySQL secara langsung.
- **`mobile/expo`** berkomunikasi langsung dengan REST API menggunakan Bearer Token.
- Aturan bisnis, transisi status, dan pembatasan data berada di `backend/api`, sehingga website dan mobile menggunakan aturan yang sama.
- Hak akses ditegakkan di backend melalui Filter (`authApi`, `role`, `throttle`) dan query scoping, bukan hanya menyembunyikan tombol di antarmuka.
- Website dapat menggunakan session untuk sesi browser, tetapi proses autentikasi dan pengambilan data tetap diteruskan ke API.

Struktur repositori:

```text
erlangga_interview_base/
├── backend/
│   ├── api/                  # Backend utama: CI4 REST API (port 8082)
│   └── web/                  # Website: CI4 Views + Bootstrap (port 8080)
├── mobile/
│   └── expo/                 # React Native Expo
├── docs/
│   ├── erd/
│   ├── postman/
│   ├── screenshots/
│   │   ├── web/
│   │   └── mobile/
│   └── pernyataan-ai.md
├── release/                  # APK hasil build
├── docker-compose.yml
├── .env                      # Konfigurasi Docker lokal, jangan commit
├── .env.example
├── .gitignore
└── README.md
```


## 3. Instalasi


### 3.1 Kebutuhan sistem

- PHP >= 8.2 dengan ekstensi `intl`, `mbstring`, `mysqlnd`, `json`, `curl`, `fileinfo`

- Composer 2.x

- MySQL 8 / MariaDB 10.6+

- Node.js 20 LTS+ dan npm (untuk mobile)

- Untuk build APK: akun Expo (EAS Build cloud) ****atau**** JDK 17 + Android SDK (build lokal)


### 3.2 Backend dengan Docker Compose (disarankan)

Kebutuhan: Docker Engine/Desktop dan Docker Compose v2. PHP, Composer, dan MySQL dapat dijalankan di container.

| Layanan | Folder/sumber | Port host | Keterangan |
|---|---|---:|---|
| `web` | `backend/web` | **8080** | Website CI4 (Views + Bootstrap) |
| `api` | `backend/api` | **8082** | Backend utama, REST API |
| `db` | MySQL 8 | **3306** | Database bersama untuk API |
| `phpmyadmin` | phpMyAdmin (opsional) | **8081** | Administrasi database |

#### A. Siapkan konfigurasi Docker

Di root proyek (sejajar dengan `docker-compose.yml`), buat `.env`:

```bash
cp .env.example .env
```

Contoh isi `.env` root (sesuaikan password sendiri):

```env
MYSQL_ROOT_PASSWORD=ganti_password_root_yang_kuat
MYSQL_DATABASE=permintaan_app
MYSQL_USER=app_user
MYSQL_PASSWORD=ganti_password_app_yang_kuat
```

File `.env` root hanya untuk interpolasi variabel Docker Compose dan **jangan di-commit**.

Buat file konfigurasi CI4 masing-masing aplikasi:

```bash
cp backend/api/.env.example backend/api/.env
cp backend/web/.env.example backend/web/.env
```

Atur database di `backend/api/.env` agar menunjuk ke service Docker `db`:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8082/'

database.default.hostname = db
database.default.database = permintaan_app
database.default.username = app_user
database.default.password = ganti_password_app_yang_kuat
database.default.DBDriver = MySQLi
database.default.port = 3306
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_unicode_ci
```

`backend/web/.env` mengatur URL website, misalnya `http://localhost:8080/`. Website tidak perlu konfigurasi koneksi database jika seluruh akses data dilakukan melalui API.

Pastikan nilai `MYSQL_DATABASE`, `MYSQL_USER`, dan `MYSQL_PASSWORD` di root `.env` konsisten dengan konfigurasi database di `backend/api/.env`.

#### B. Build dan jalankan container

Dari root proyek:

```bash
docker compose build
docker compose up -d
docker compose ps
```

Pasang dependency Composer pada kedua aplikasi:

```bash
docker compose exec api composer install
docker compose exec web composer install
```

Buat encryption key untuk masing-masing aplikasi CI4:

```bash
docker compose exec api php spark key:generate
docker compose exec web php spark key:generate
```

Jika container berjalan dengan user non-root dan muncul masalah permission, perbaiki folder `writable` pada container terkait:

```bash
docker compose exec -u root api bash -lc \
  "mkdir -p writable/cache writable/logs writable/session writable/debugbar writable/uploads && chown -R www-data:www-data writable && chmod -R 775 writable"

docker compose exec -u root web bash -lc \
  "mkdir -p writable/cache writable/logs writable/session writable/debugbar && chown -R www-data:www-data writable && chmod -R 775 writable"
```

#### C. Buat migration, model, dan seeder di backend API

**Semua struktur database dikelola dari `backend/api`**, bukan dari `backend/web`.

Masuk ke container API:

```bash
docker compose exec api bash
```

Pastikan berada di `/var/www/html` (root aplikasi CI4), kemudian buat migration sesuai urutan foreign key:

```bash
php spark make:migration CreatePerangkatDaerah
php spark make:migration CreateUsers
php spark make:migration CreateApiTokens
php spark make:migration CreatePermintaan
php spark make:migration CreateRiwayatStatus
php spark make:migration CreateLampiran
```

Berkas migration berada di:

```text
backend/api/app/Database/Migrations/
```

Edit masing-masing migration dan definisikan kolom, primary key, index, serta foreign key sesuai ERD pada Bagian 5. Jalankan migration setelah seluruh file selesai:

```bash
php spark migrate
php spark migrate:status
```

Buat model:

```bash
php spark make:model PerangkatDaerahModel
php spark make:model UserModel
php spark make:model ApiTokenModel
php spark make:model PermintaanModel
php spark make:model RiwayatStatusModel
php spark make:model LampiranModel
```

Model tersimpan di:

```text
backend/api/app/Models/
```

Atur setiap model dengan `$table`, `$primaryKey`, `$allowedFields`, `$useTimestamps`, dan konfigurasi lain yang sesuai dengan tabel. Jangan masukkan kolom sensitif seperti `password` atau `token_hash` ke respons API.

Buat seeder:

```bash
php spark make:seeder PerangkatDaerahSeeder
php spark make:seeder UserSeeder
php spark make:seeder PermintaanSeeder
# DatabaseSeeder.php biasanya sudah tersedia dari CI4; edit file tersebut jika sudah ada.
```

Seeder tersimpan di:

```text
backend/api/app/Database/Seeds/
```

Atur pemanggilan seeder di `DatabaseSeeder.php`, dengan urutan data master terlebih dahulu:

```php
public function run()
{
    $this->call('PerangkatDaerahSeeder');
    $this->call('UserSeeder');
    $this->call('PermintaanSeeder');
}
```

Jalankan seeder:

```bash
php spark db:seed DatabaseSeeder
exit
```

#### D. Perintah harian

Perintah Spark dijalankan pada service `api`:

```bash
docker compose exec api php spark migrate
docker compose exec api php spark migrate:status
docker compose exec api php spark db:seed DatabaseSeeder
docker compose exec api php spark routes
```

Untuk melihat log:

```bash
docker compose logs -f api web db
```

Untuk masuk ke MySQL:

```bash
docker compose exec db mysql -u app_user -p permintaan_app
```

Untuk menghentikan layanan tanpa menghapus data database:

```bash
docker compose down
```

**Perhatian:** `docker compose down -v` menghapus volume database dan seluruh data di dalamnya. Jalankan hanya jika memang ingin menghapus database pengembangan dari awal.

#### E. Verifikasi layanan

- Website: `http://localhost:8080`
- API: `http://localhost:8082`
- phpMyAdmin (jika diaktifkan): `http://localhost:8081`

Endpoint health check API, jika route tersebut sudah dibuat:

```bash
curl http://localhost:8082/health
```

Dari ponsel pada jaringan Wi-Fi yang sama, gunakan IP laptop, misalnya `http://192.168.1.10:8082` sebagai alamat API. Jangan menggunakan `localhost` dari ponsel karena `localhost` akan menunjuk ke ponsel itu sendiri.

Di dalam Docker, hostname database adalah `db`, bukan `127.0.0.1`. Port database antar-container adalah `3306`.


### 3.2b Backend tanpa Docker (manual)

Jika tidak menggunakan Docker, siapkan PHP sesuai versi yang disyaratkan CI4, Composer 2, dan MySQL 8/MariaDB.

Clone repository, kemudian pasang dependency untuk masing-masing aplikasi:

```bash
git clone <URL_REPOSITORI> erlangga_interview_base
cd erlangga_interview_base

cd backend/api
composer install
cp .env.example .env
```

Buat database:

```bash
mysql -u root -p -e "CREATE DATABASE permintaan_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atur koneksi database di `backend/api/.env` dengan hostname `127.0.0.1`, nama database, username, dan password MySQL lokal. Contoh:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8082/'
app.appTimezone = 'Asia/Jakarta'

database.default.hostname = 127.0.0.1
database.default.database = permintaan_app
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_unicode_ci
```

Buat encryption key, migration, model, dan seeder mengikuti langkah pada Bagian 3.2.C. Setelah migration dan seeder siap:

```bash
php spark key:generate
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve --host 0.0.0.0 --port 8082
```

Buka terminal baru untuk website:

```bash
cd erlangga_interview_base/backend/web
composer install
cp .env.example .env
```

Atur `app.baseURL = 'http://localhost:8080/'` pada `backend/web/.env`. Jalankan website:

```bash
php spark serve --host 0.0.0.0 --port 8080
```

Alamat layanan:

- Website: `http://localhost:8080`
- REST API: `http://localhost:8082`

Pastikan folder `writable/` pada kedua aplikasi dapat ditulis oleh proses PHP/web server. Untuk deployment, arahkan document root web server ke folder `public/` masing-masing aplikasi, bukan ke root repository.


### 3.3 Mobile (React Native Expo)


```bash

cd mobile/expo

npm install

cp .env.example .env        # isi EXPO_PUBLIC_API_URL (opsional, bisa diubah dari aplikasi)

npx expo start              # tekan "a" untuk emulator, atau pindai QR (Expo Go)

```


****Mengatur alamat API (tanpa ubah kode):****

- Di aplikasi: layar login → ikon gir ****Pengaturan Server**** → isi mis. `http://192.168.1.10:8082/api` → Simpan. Nilai disimpan di AsyncStorage.

- Nilai awal diambil dari `EXPO_PUBLIC_API_URL` di `mobile/expo/.env`.

- Emulator Android mengakses komputer host lewat `http://10.0.2.2:8082/api`.


### 3.4 Build APK


`mobile/expo/eas.json`


```json

{

 "build": {

   "preview": {

     "distribution": "internal",

     "android": { "buildType": "apk" }

   }

 }

}

```


`mobile/expo/app.json` (izinkan HTTP ke server jaringan lokal; tanpa ini APK ****tidak bisa**** mengakses `http://`)


```json

{

 "expo": {

   "name": "Permintaan Aplikasi",

   "slug": "permintaan-app",

   "android": { "package": "id.contoh.permintaanapp" },

   "plugins": [

     ["expo-build-properties", { "android": { "usesCleartextTraffic": true } }],

     "expo-secure-store"

   ]

 }

}

```


****Opsi A, EAS cloud (paling mudah):****


```bash

npm install -g eas-cli

eas login

eas build -p android --profile preview

# unduh APK dari tautan hasil build, simpan ke /release/app-release.apk

```


****Opsi B, build lokal (tanpa akun cloud):****


```bash

npx expo prebuild -p android

cd android && ./gradlew assembleRelease

# hasil: android/app/build/outputs/apk/release/app-release.apk

```


****Memasang APK:**** salin ke ponsel Android 10+, izinkan **Install unknown apps**, buka berkas. Ponsel dan server harus berada di jaringan yang sama.


---


## 4. Akun Uji (dari seeder)


| Peran | Username | Password | Perangkat daerah |
|---|---|---|---|
| Admin Diskominfo | `admin` | `Admin#2026` | Diskominfo |
| Developer | `dev1` | `Dev#2026` | Diskominfo |
| Developer | `dev2` | `Dev#2026` | Diskominfo |
| Operator | `operator.dinas` | `Operator#2026` | Dinas Contoh A |
| Operator | `operator.kecamatan` | `Operator#2026` | Kecamatan Contoh B |


> Kredensial hanya untuk pengujian. Jangan dipakai di lingkungan nyata.


---


## 5. Desain Database


### 5.1 ERD


```mermaid

erDiagram

   PERANGKAT_DAERAH ||--o{ USERS : "memiliki"

   PERANGKAT_DAERAH ||--o{ PERMINTAAN : "mengajukan"

   USERS ||--o{ PERMINTAAN : "pemohon_id"

   USERS ||--o{ PERMINTAAN : "developer_id"

   USERS ||--o{ RIWAYAT_STATUS : "pelaku"

   USERS ||--o{ API_TOKENS : "memiliki"

   PERMINTAAN ||--o{ RIWAYAT_STATUS : "dicatat"

   PERMINTAAN ||--o{ LAMPIRAN : "dilampiri"


   PERANGKAT_DAERAH {

       int id PK

       varchar nama

       varchar kode UK

       enum jenis "dinas|badan|kecamatan"

   }

   USERS {

       int id PK

       varchar nama

       varchar username UK

       varchar email UK

       varchar password "bcrypt"

       enum peran "admin|developer|operator"

       int perangkat_daerah_id FK

   }

   API_TOKENS {

       int id PK

       int user_id FK

       char token_hash UK "SHA-256"

       datetime expires_at

       datetime last_used_at

   }

   PERMINTAAN {

       int id PK

       varchar nomor UK "REQ-2026-0001"

       varchar judul

       enum jenis "aplikasi_baru|pengembangan_fitur|perbaikan_bug"

       text deskripsi

       date target_tanggal

       enum prioritas "rendah|sedang|tinggi NULL"

       enum status

       text alasan_penolakan

       int perangkat_daerah_id FK

       int pemohon_id FK

       int developer_id FK

   }

   RIWAYAT_STATUS {

       int id PK

       int permintaan_id FK

       enum status_dari "NULL saat dibuat"

       enum status_ke

       int user_id FK

       text catatan

       datetime waktu

   }

   LAMPIRAN {

       int id PK

       int permintaan_id FK

       varchar nama_file

       varchar path

       int ukuran

       varchar tipe

   }

```


> Ekspor diagram ini ke gambar (mis. <https://mermaid.live>) dan simpan sebagai `/docs/erd.png`.


### 5.2 Migration (CodeIgniter 4)


Berkas ada di `backend/api/app/Database/Migrations/`. Urutan wajib mengikuti ketergantungan foreign key:


```

2026-12-08-000001_CreatePerangkatDaerah.php

2026-12-08-000002_CreateUsers.php

2026-12-08-000003_CreateApiTokens.php

2026-12-08-000004_CreatePermintaan.php

2026-12-08-000005_CreateRiwayatStatus.php

2026-12-08-000006_CreateLampiran.php

```


Contoh `CreatePermintaan.php`:


```php

<?php

namespace App\Database\Migrations;


use CodeIgniter\Database\Migration;


class CreatePermintaan extends Migration

{

   private array $status = ['diajukan','diverifikasi','ditolak','disetujui','dikerjakan','selesai'];


   public function up()

   {

       $this->forge->addField([

           'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],

           'nomor'     => ['type' => 'VARCHAR', 'constraint' => 20],

           'judul'     => ['type' => 'VARCHAR', 'constraint' => 200],

           'jenis'     => ['type' => 'ENUM', 'constraint' => ['aplikasi_baru','pengembangan_fitur','perbaikan_bug']],

           'deskripsi' => ['type' => 'TEXT'],

           'target_tanggal' => ['type' => 'DATE', 'null' => true],

           'prioritas' => ['type' => 'ENUM', 'constraint' => ['rendah','sedang','tinggi'], 'null' => true],

           'status'    => ['type' => 'ENUM', 'constraint' => $this->status, 'default' => 'diajukan'],

           'alasan_penolakan'    => ['type' => 'TEXT', 'null' => true],

           'perangkat_daerah_id' => ['type' => 'INT', 'unsigned' => true],

           'pemohon_id'          => ['type' => 'INT', 'unsigned' => true],

           'developer_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],

           'created_at' => ['type' => 'DATETIME', 'null' => true],

           'updated_at' => ['type' => 'DATETIME', 'null' => true],

       ]);

       $this->forge->addPrimaryKey('id');

       $this->forge->addUniqueKey('nomor');

       $this->forge->addKey('status');

       $this->forge->addKey('prioritas');

       $this->forge->addKey('perangkat_daerah_id');

       $this->forge->addKey('developer_id');

       $this->forge->addKey('pemohon_id');

       // addForeignKey(kolom, tabel, kolom_tujuan, onUpdate, onDelete)

       $this->forge->addForeignKey('perangkat_daerah_id', 'perangkat_daerah', 'id', 'CASCADE', 'RESTRICT');

       $this->forge->addForeignKey('pemohon_id', 'users', 'id', 'CASCADE', 'RESTRICT');

       $this->forge->addForeignKey('developer_id', 'users', 'id', 'CASCADE', 'SET NULL');

       $this->forge->createTable('permintaan');

   }


   public function down()

   {

       $this->forge->dropTable('permintaan', true);

   }

}

```


****Alasan desain****

- `riwayat_status` terpisah dan **append-only**: tidak ada fitur hapus/ubah, jadi audit utuh dan admin tidak dapat menghapus riwayat.

- `prioritas` dan `developer_id` boleh `NULL` karena baru ditetapkan saat perpindahan ke **Disetujui**.

- `perangkat_daerah_id` disalin ke `permintaan` agar pembatasan operator cukup satu `WHERE`, tanpa join ke `users`.

- Indeks pada `status`, `prioritas`, `perangkat_daerah_id`, `developer_id`, `pemohon_id` untuk filter dan relasi.

- Token API disimpan sebagai ****hash SHA-256****; token asli hanya dikirim sekali saat login.

- Lampiran disimpan di `writable/uploads` (di luar `public/`), diunduh lewat controller yang memeriksa hak akses.


---


### 5.3 Model (CodeIgniter 4)

Seluruh model berada di `backend/api/app/Models/`. Model menjadi lapisan akses data untuk REST API. Model minimal yang digunakan:

| Model | Tabel |
|---|---|
| `PerangkatDaerahModel` | `perangkat_daerah` |
| `UserModel` | `users` |
| `ApiTokenModel` | `api_tokens` |
| `PermintaanModel` | `permintaan` |
| `RiwayatStatusModel` | `riwayat_status` |
| `LampiranModel` | `lampiran` |

Contoh pembuatan model melalui Spark (jalankan dari root aplikasi `backend/api`):

```bash
php spark make:model PermintaanModel
```

Contoh konfigurasi dasar `PermintaanModel.php`:

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class PermintaanModel extends Model
{
    protected $table            = 'permintaan';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nomor',
        'judul',
        'jenis',
        'deskripsi',
        'target_tanggal',
        'prioritas',
        'status',
        'alasan_penolakan',
        'perangkat_daerah_id',
        'pemohon_id',
        'developer_id',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
```

Sesuaikan `$allowedFields` dengan kolom migration yang benar-benar dibuat. Jangan memperbolehkan operator mengubah kolom `status`, `prioritas`, atau `developer_id` melalui mass assignment biasa; perubahan tersebut harus melalui aturan business logic/service.


## 6. Seeder


Perintah: `php spark migrate:refresh --all && php spark db:seed DatabaseSeeder` (hasil selalu konsisten).


### 6.1 Isi data


| Data | Jumlah | Keterangan |
|---|---|---|
| Perangkat daerah | 6 | Diskominfo, Dinas Contoh A, Dinas Contoh C, Badan Contoh D, Kecamatan Contoh B, Kecamatan Contoh E |
| Pengguna | 5+ | Lihat Bagian 4 |
| Permintaan | 18 | Tersebar di semua status dan prioritas (tabel di bawah) |
| Riwayat status | otomatis | Setiap permintaan punya riwayat sesuai jalur statusnya |


### 6.2 Sebaran permintaan


| Status | Jumlah | Prioritas | Developer | Riwayat yang dibuat |
|---|---|---|---|---|
| diajukan | 3 | - | - | (baru) → diajukan |
| ditolak | 2 | - | - | → diajukan → ditolak (+ alasan) |
| diverifikasi | 2 | - | - | → diajukan → diverifikasi |
| disetujui | 3 | rendah, sedang, tinggi | dev1/dev2 | … → diverifikasi → disetujui |
| dikerjakan | 4 | sedang, tinggi, rendah, tinggi | dev1/dev2 | … → disetujui → dikerjakan (+ catatan progres) |
| selesai | 4 | rendah, sedang, tinggi, sedang | dev1/dev2 | … → dikerjakan → selesai (+ catatan penyelesaian) |
| ****Total**** | ****18**** | | | |


Permintaan disebar ke minimal 3 perangkat daerah (termasuk milik `operator.dinas` dan `operator.kecamatan`) agar uji pembatasan akses (403) dapat dilakukan.


### 6.3 Contoh kode (`backend/api/app/Database/Seeds/`)


`DatabaseSeeder.php`


```php

<?php

namespace App\Database\Seeds;


use CodeIgniter\Database\Seeder;


class DatabaseSeeder extends Seeder

{

   public function run()

   {

       $this->call('PerangkatDaerahSeeder');

       $this->call('UserSeeder');

       $this->call('PermintaanSeeder');

   }

}

```


`UserSeeder.php` (password selalu di-hash)


```php

public function run()

{

   $pd = array_column(

       $this->db->table('perangkat_daerah')->get()->getResultArray(), 'id', 'kode'

   );


   $akun = [

       ['Admin Diskominfo', 'admin',              'Admin#2026',    'admin',     'DISKOMINFO'],

       ['Developer Satu',   'dev1',               'Dev#2026',      'developer', 'DISKOMINFO'],

       ['Developer Dua',    'dev2',               'Dev#2026',      'developer', 'DISKOMINFO'],

       ['Operator Dinas A', 'operator.dinas',     'Operator#2026', 'operator',  'DINAS-A'],

       ['Operator Kec. B',  'operator.kecamatan', 'Operator#2026', 'operator',  'KEC-B'],

   ];


   foreach ($akun as [$nama, $username, $pass, $peran, $kode]) {

       $this->db->table('users')->insert([

           'nama'     => $nama,

           'username' => $username,

           'email'    => "$username\@contoh.test",

           'password' => password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]),

           'peran'    => $peran,

           'perangkat_daerah_id' => $pd[$kode],

           'created_at' => date('Y-m-d H:i:s'),

           'updated_at' => date('Y-m-d H:i:s'),

       ]);

   }

}

```


`PermintaanSeeder.php` (membuat data ****lewat service yang sama dengan aplikasi****, sehingga riwayat otomatis valid)


```php

public function run()

{

   $svc   = new \App\Services\PermintaanService();

   $users = new \App\Models\UserModel();

   $admin = $users->where('username', 'admin')->first();

   $opA   = $users->where('username', 'operator.dinas')->first();

   $opB   = $users->where('username', 'operator.kecamatan')->first();

   $dev1  = $users->where('username', 'dev1')->first();

   $dev2  = $users->where('username', 'dev2')->first();


   // [judul, jenis, operator, jalur_status, prioritas, developer]

   $data = [

       ['Aplikasi antrean layanan kecamatan', 'aplikasi_baru',      $opB, 'diajukan',     null,     null],

       ['Perbaikan bug laporan keuangan',     'perbaikan_bug',      $opA, 'ditolak',      null,     null],

       ['Fitur unduh PDF surat',              'pengembangan_fitur', $opA, 'diverifikasi', null,     null],

       ['Portal informasi publik',            'aplikasi_baru',      $opB, 'disetujui',    'tinggi', $dev1],

       ['Dashboard monitoring ternak',        'aplikasi_baru',      $opA, 'dikerjakan',   'sedang', $dev2],

       ['Sistem arsip digital',               'aplikasi_baru',      $opB, 'selesai',      'rendah', $dev1],

       // ... lengkapi sampai 18 baris sesuai tabel 6.2

   ];


   foreach ($data as [$judul, $jenis, $op, $jalur, $prio, $dev]) {

       $p = $svc->buat($op, [

           'judul' => $judul, 'jenis' => $jenis,

           'deskripsi' => "Kebutuhan fiktif: $judul.",

           'target_tanggal' => date('Y-m-d', strtotime('+' . rand(1, 6) . ' months')),

       ]);

       $svc->jalankanJalur($p, $jalur, $admin, $prio, $dev);

   }

}

```


---


## 7. Aturan Status dan Hak Akses (ditegakkan di server)


```

       Operator           Admin                    Admin                 Developer*            Developer*

(baru) ───────► DIAJUKAN ───────► DIVERIFIKASI ───────────► DISETUJUI ───────────► DIKERJAKAN ───────────► SELESAI

                   │         (prioritas + developer wajib)     (*yang ditugaskan)   (catatan wajib)

                   └───────► DITOLAK  (alasan wajib, Admin)

```


| Dari | Ke | Oleh | Syarat |
|---|---|---|---|
| - | diajukan | Operator | Formulir valid |
| diajukan | diverifikasi | Admin | - |
| diajukan | ditolak | Admin | `alasan_penolakan` wajib |
| diverifikasi | disetujui | Admin | `prioritas` dan `developer_id` wajib |
| disetujui | dikerjakan | Developer ditugaskan | - |
| dikerjakan | selesai | Developer ditugaskan | `catatan` wajib |


Perpindahan di luar tabel → ****422**** dengan pesan jelas; pelaku yang bukan haknya → ****403****. Setiap perubahan ditulis ke `riwayat_status` dalam satu transaksi (`$db->transStart()`).


Inti mesin status (`app/Services/PermintaanService.php`):


```php

private const TRANSISI = [

   // dari        => [ke => peran yang boleh]

   'diajukan'     => ['diverifikasi' => 'admin', 'ditolak' => 'admin'],

   'diverifikasi' => ['disetujui'    => 'admin'],

   'disetujui'    => ['dikerjakan'   => 'developer'],

   'dikerjakan'   => ['selesai'      => 'developer'],

];


public function ubahStatus(array $p, string $ke, array $user, array $in = []): void

{

   $peran = self::TRANSISI[$p['status']][$ke] ?? null;

   if ($peran === null)    throw new InvalidTransitionException("Perpindahan {$p['status']} → $ke tidak diizinkan"); // 422

   if ($user['peran'] !== $peran) throw new ForbiddenException('Anda tidak berhak melakukan perubahan ini');       // 403

   if ($peran === 'developer' && (int) $p['developer_id'] !== (int) $user['id'])

       throw new ForbiddenException('Permintaan ini bukan tugas Anda');                                            // 403

   // validasi syarat: alasan (ditolak), prioritas+developer (disetujui), catatan (selesai) → 422

   // lalu: transStart → update permintaan → insert riwayat_status → transComplete

}

```


Pembatasan daftar data (**query scoping**), dipakai oleh web ****dan**** API:


```php

public function scope($builder, array $user)

{

   return match ($user['peran']) {

       'operator'  => $builder->where('permintaan.perangkat_daerah_id', $user['perangkat_daerah_id']),

       'developer' => $builder->where('permintaan.developer_id', $user['id']),

       default     => $builder, // admin: semua

   };

}

```


### Hak akses


| Aksi | Admin | Developer | Operator |
|---|:-:|:-:|:-:|
| Lihat permintaan | ✅ semua | ✅ hanya yang ditugaskan | ✅ hanya perangkat daerahnya |
| Buat permintaan | ❌ | ❌ | ✅ |
| Ubah / hapus permintaan | ❌ | ❌ | ✅ hanya milik sendiri & status **diajukan** |
| Verifikasi / tolak / prioritas / tugaskan | ✅ | ❌ | ❌ |
| Dikerjakan / selesai / catatan progres | ❌ | ✅ hanya tugasnya | ❌ |
| Kelola pengguna & perangkat daerah | ✅ | ❌ | ❌ |
| Hapus riwayat status | ❌ | ❌ | ❌ |


---


## 8. REST API


Base URL: `http://<host>:8082/api` | Header: `Accept: application/json`


### 8.1 Daftar endpoint


| Metode | Path | Auth | Fungsi |
|---|---|---|---|
| POST | `/api/login` | - | Login, mengembalikan token + data pengguna |
| POST | `/api/logout` | Bearer | Mencabut token yang dipakai |
| GET | `/api/me` | Bearer | Data pengguna yang login |
| GET | `/api/permintaan` | Bearer | Daftar (query: `status`, `page`, `per_page`) |
| GET | `/api/permintaan/{id}` | Bearer | Detail + riwayat status |
| POST | `/api/permintaan` | Bearer (operator) | *_(tambahan)_* Buat permintaan |
| PATCH | `/api/permintaan/{id}/status` | Bearer | *_(tambahan)_* Ubah status |


Routing (`app/Config/Routes.php`):


```php

$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {

   $routes->post('login', 'AuthController::login', ['filter' => 'throttle']);


   $routes->group('', ['filter' => 'apiauth'], static function ($routes) {

       $routes->post('logout', 'AuthController::logout');

       $routes->get('me', 'AuthController::me');

       $routes->get('permintaan', 'PermintaanController::index');

       $routes->get('permintaan/(:num)', 'PermintaanController::show/$1');

   });


   // catch-all: 404 selalu berformat JSON

   $routes->match(['get','post','put','patch','delete'], '(:any)', 'NotFoundController::index');

});

```


Filter CSRF dikecualikan untuk `api/*` (API memakai Bearer token, bukan sesi): `Config\Filters::$globals['before']['csrf'] = ['except' => ['api/*']]`.


### 8.2 Contoh pemakaian


****Login****


```bash

curl -X POST http://localhost:8082/api/login \\

 -H "Accept: application/json" -H "Content-Type: application/json" \\

 -d '{"username":"operator.dinas","password":"Operator#2026"}'

```


```json

{

 "success": true,

 "message": "Login berhasil",

 "data": {

   "token": "7f3a9c...",

   "user": {

     "id": 4,

     "nama": "Operator Dinas A",

     "username": "operator.dinas",

     "peran": "operator",

     "perangkat_daerah": "Dinas Contoh A"

   }

 }

}

```


****Daftar permintaan****


```bash

curl "http://localhost:8082/api/permintaan?status=diverifikasi&page=1&per_page=10" \\

 -H "Accept: application/json" -H "Authorization: Bearer <TOKEN>"

```


```json

{

 "success": true,

 "message": "Data permintaan berhasil diambil",

 "data": [

   {

     "id": 12,

     "nomor": "REQ-2026-0012",

     "judul": "Aplikasi antrean layanan kecamatan",

     "jenis": "aplikasi_baru",

     "status": "diverifikasi",

     "prioritas": "tinggi",

     "perangkat_daerah": "Kecamatan Contoh B",

     "target_tanggal": "2027-02-01",

     "updated_at": "2026-12-09T09:15:00+07:00"

   }

 ],

 "meta": { "page": 1, "per_page": 10, "total": 1 }

}

```


****Detail + riwayat****


```bash

curl http://localhost:8082/api/permintaan/12 \\

 -H "Accept: application/json" -H "Authorization: Bearer <TOKEN>"

```


```json

{

 "success": true,

 "message": "Detail permintaan berhasil diambil",

 "data": {

   "id": 12,

   "nomor": "REQ-2026-0012",

   "judul": "Aplikasi antrean layanan kecamatan",

   "deskripsi": "Kebutuhan fiktif ...",

   "status": "diverifikasi",

   "prioritas": "tinggi",

   "developer": null,

   "riwayat_status": [

     { "status_dari": null, "status_ke": "diajukan", "oleh": "Operator Kec. B",

       "catatan": null, "waktu": "2026-12-08T10:00:00+07:00" },

     { "status_dari": "diajukan", "status_ke": "diverifikasi", "oleh": "Admin Diskominfo",

       "catatan": null, "waktu": "2026-12-09T09:15:00+07:00" }

   ]

 }

}

```


****Logout****


```bash

curl -X POST http://localhost:8082/api/logout \\

 -H "Accept: application/json" -H "Authorization: Bearer <TOKEN>"

```


### 8.3 Kode respons galat


| Kode | Kapan | Contoh |
|---|---|---|
| 200 | Berhasil | |
| 401 | Token tidak ada/salah/kedaluwarsa; login gagal | `{"success":false,"message":"Username atau password salah"}` |
| 403 | Token sah tetapi bukan haknya | `{"success":false,"message":"Anda tidak berhak mengakses data ini"}` |
| 404 | Data tidak ditemukan | `{"success":false,"message":"Permintaan tidak ditemukan"}` |
| 422 | Validasi gagal | lihat di bawah |
| 500 | Galat server (tanpa stack trace) | `{"success":false,"message":"Terjadi kesalahan pada server"}` |


```json

{

 "success": false,

 "message": "Validasi gagal",

 "errors": {

   "username": ["Username wajib diisi"],

   "password": ["Password wajib diisi"]

 }

}

```


> Semua respons API lewat `ApiBaseController` (memakai `ResponseTrait`) agar formatnya seragam. Galat tak terduga ditangkap `try/catch` di controller dasar, dicatat ke log, dan dikembalikan sebagai 500 JSON tanpa stack trace.


Koleksi Postman: `/docs/postman_collection.json` (impor, set variabel `base_url`, jalankan **Login** dahulu).


---


## 9. Keamanan


| Ancaman / Kontrol | Cara penanganan |
|---|---|
| ****SQL Injection**** | Seluruh akses data lewat Model/Query Builder CI4 dengan **query binding**; tidak ada query berisi string gabungan input pengguna. |
| ****XSS**** | Semua output View memakai `esc()`; tidak ada output mentah dari input pengguna. Mobile menampilkan teks sebagai `<Text>` biasa. |
| ****CSRF**** | Filter `csrf` aktif global untuk web; form memakai `csrf_field()`; AJAX mengirim header `X-CSRF-TOKEN` (token diperbarui dari respons). API dikecualikan karena memakai Bearer token. |
| ****Hash password**** | `password_hash()` dengan bcrypt (cost 12). Tidak ada password/token tersimpan polos. |
| ****Token API**** | Dibuat dengan `random_bytes(32)`; hanya hash SHA-256 yang disimpan; punya `expires_at`; dihapus saat logout. |
| ****Brute-force login**** | Filter `throttle` (service `Throttler` CI4), mis. 5 percobaan per menit per IP. |
| ****Fixation sesi**** | `session()->regenerate()` setelah login web; `session()->destroy()` saat logout. |
| ****Kontrol akses / IDOR**** | Filter `authWeb`/`authApi`/`role` + **query scoping** di service. Operator hanya `WHERE perangkat_daerah_id = miliknya`; developer hanya `WHERE developer_id = dirinya`. Mengganti ID di URL → ****403/404****. Berlaku di web ****dan**** API. |
| ****Perpindahan status ilegal**** | Mesin status di `PermintaanService`; cek peran + transisi + syarat wajib → 422/403. |
| ****Upload file**** | Validasi `ext_in[pdf,jpg,jpeg,png]`, `mime_in`, `max_size[2048]`; nama file diganti acak (`getRandomName()`); disimpan di `writable/uploads` (bukan `public`); diunduh lewat controller yang memeriksa hak akses. |
| ****Mass assignment**** | `$allowedFields` eksplisit di Model; `status`, `prioritas`, `developer_id` tidak diterima dari form operator. |
| ****Kebocoran data**** | Respons API dibentuk eksplisit (tanpa `password`, `token_hash`); log tidak mencatat password/token. |
| ****Kredensial**** | `.env` ada di `.gitignore`; hanya `.env.example` yang di-commit. |
| ****Galat produksi**** | `CI_ENVIRONMENT = production` menyembunyikan stack trace; galat hanya dicatat di `writable/logs`. |
| ****Header keamanan**** | Filter `secureheaders` bawaan CI4 diaktifkan (`X-Frame-Options`, `X-Content-Type-Options`, dll). |
| ****Mobile**** | Token di `expo-secure-store` (bukan AsyncStorage); token dihapus saat logout atau menerima 401. |


### Checklist uji keamanan mandiri

- [ ] Login operator A → buka `/permintaan/{id}` milik dinas B → ****403/404****

- [ ] `GET /api/permintaan/{id}` milik dinas B dengan token operator A → ****403****

- [ ] Developer membuka permintaan yang bukan tugasnya → ditolak

- [ ] Operator mencoba mengubah status → ditolak

- [ ] Lompat status (mis. diajukan → selesai) → ****422****

- [ ] Upload `.php`, `.exe`, atau file > 2 MB → ditolak

- [ ] Akses langsung ke berkas lampiran lewat URL → tidak bisa (di luar `public/`)

- [ ] Input `<script>alert(1)</script>` pada judul → tampil sebagai teks

- [ ] Input `' OR 1=1 --` pada pencarian → tidak berpengaruh

- [ ] Form web tanpa token CSRF → ditolak

- [ ] Respons API tidak memuat `password` / token

- [ ] Galat 500 tidak menampilkan stack trace


---


## 10. Fitur Web


| Halaman | Isi |
|---|---|
| Login | Validasi input, pesan galat jelas |
| Dashboard | Jumlah per status; admin juga per perangkat daerah dan per prioritas |
| Daftar permintaan | DataTables (cari, urut, paginasi, filter status via AJAX) |
| Formulir | Validasi client-side + server-side, galat per field, unggah lampiran |
| Detail | Data, lampiran, riwayat, tombol aksi sesuai peran (ubah status via AJAX) |
| Data master (admin) | CRUD pengguna dan perangkat daerah |


Responsif (360 px, tablet, desktop) dengan Bootstrap 5; antarmuka berbahasa Indonesia.


## 11. Fitur Mobile (React Native Expo)


| Layar | Isi |
|---|---|
| Login | `POST /api/login`, tampilkan galat login, token di `expo-secure-store` |
| Daftar permintaan | Label/warna status, loading, data kosong, galat jaringan, pull-to-refresh (`RefreshControl`) |
| Detail permintaan | Data + riwayat status |
| Logout | `POST /api/logout` + hapus token lokal |
| Pengaturan server | Ubah alamat API (disimpan di AsyncStorage) |


Struktur `mobile/expo/src/`:


```

api/         client.ts (axios + interceptor Bearer & 401), authService.ts, permintaanService.ts

types/       model data (Permintaan, User, RiwayatStatus, ApiResponse<T>)

store/       AuthContext / Zustand (token, user, baseUrl)

screens/     LoginScreen, ListScreen, DetailScreen, SettingsScreen

components/  StatusBadge, EmptyState, ErrorState, LoadingView

config/      apiConfig.ts (baca baseUrl dari AsyncStorage → fallback EXPO_PUBLIC_API_URL)

navigation/  AppNavigator (React Navigation: stack, guard berdasarkan token)

```


Pemisahan lapisan: ****screens**** (tampilan) → ****store**** (state) → ****api/services**** (HTTP) → ****types**** (model).


---


## 12. Status Fitur


****Selesai****

- [ ] Login/logout web + hak akses 3 peran

- [ ] CRUD permintaan + mesin status + riwayat

- [ ] Upload lampiran

- [ ] Dashboard, DataTables, AJAX

- [ ] Data master pengguna & perangkat daerah

- [ ] 5 endpoint API wajib + koleksi Postman

- [ ] Mobile: login, daftar, detail, logout, pengaturan server

- [ ] APK di `/release`


****Belum selesai / catatan jujur****

- *_(tuliskan apa adanya beserta alasannya)_*


> Ganti `[ ]` menjadi `[x]` hanya untuk fitur yang benar-benar sudah berjalan.


---


## 13. Library & Template Pihak Ketiga


| Nama | Kegunaan | Lisensi |
|---|---|---|
| CodeIgniter 4 | Framework backend | MIT |
| Bootstrap 5 | UI responsif | MIT |
| DataTables + jQuery | Tabel interaktif | MIT |
| Chart.js *_(opsional)_* | Grafik dashboard | MIT |
| React Native + Expo | Framework mobile | MIT |
| React Navigation | Navigasi | MIT |
| axios | HTTP client | MIT |
| expo-secure-store | Penyimpanan token aman | MIT |
| @react-native-async-storage/async-storage | Menyimpan alamat server | MIT |
| expo-build-properties | Izin cleartext HTTP (jaringan lokal) | MIT |
| Zustand / Context API | State management | MIT |


*_(Sesuaikan dengan yang benar-benar dipakai. Template admin/starter kit juga wajib disebut.)_*


---


## 14. Penggunaan AI


Lihat [`docs/pernyataan-ai.md`](docs/pernyataan-ai.md).


## 15. Bukti Pengumpulan

- Tag: `snapshot-10des`

- Hash commit terakhir: `________`

- Tautan repositori: `________`

- Tautan APK: `________`