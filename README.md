**# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah**

Prototipe sistem untuk mencatat, memverifikasi, memprioritaskan, dan memantau permintaan pengembangan aplikasi dari perangkat daerah kepada Diskominfo, dari pengajuan sampai selesai. Dibangun untuk Tugas Proyek Seleksi Tenaga Ahli Full Stack Developer, Diskominfo Kabupaten Lampung Utara 2026.

\> Note: Semua data di repositori ini fiktif.

\---

**## 1. Identitas**

\| Item | Isi |

\|---|---|

\| Nama | Erlangga Handika |

\| Backend + frontend web | CodeIgniter 4 (REST API + Views, satu aplikasi, port 8080) |

\| PHP | 8.2+ |

\| Database | MySQL 8 / MariaDB 10.6+ |

\| Frontend web | CodeIgniter 4 Views, HTML5, CSS3, JavaScript, Bootstrap 5.3, DataTables (terintegrasi di aplikasi backend, port 8080) |

\| Mobile | React Native + Expo target Android 10+ |

\| Autentikasi | Website melalui sesi; API/mobile menggunakan Bearer Token dengan hash SHA-256 |

\| Zona waktu | Asia/Jakarta (WIB) |

\| Tag snapshot | \`snapshot-10des\` |

\---

**## 2. Arsitektur**

Aplikasi menggunakan satu project CodeIgniter 4 untuk menangani website sekaligus REST API. Tidak ada lagi aplikasi atau service Docker terpisah untuk API.

```text
                       ┌───────────────────────────┐
                       │        MySQL 8            │
                       │       service: db         │
                       └─────────────▲─────────────┘
                                     │
                                     │ Database
                                     │
┌───────────────────┐     HTTP      ┌┴──────────────────────────┐
│ Browser           │ ────────────► │                            │
│ Website           │ ◄──────────── │       backend/             │
└───────────────────┘               │       CodeIgniter 4        │
                                    │                            │
┌───────────────────┐     HTTP      │  ┌──────────────────────┐  │
│ React Native Expo │ ────────────► │  │ Web Routes + Views   │  │
│ Mobile            │ ◄──────────── │  │ REST API Routes      │  │
└───────────────────┘ Bearer Token  │  │ Controllers          │  │
                                    │  │ Models                │  │
                                    │  │ Migrations + Seeds    │  │
                                    │  │ Validation + Auth     │  │
                                    │  └──────────────────────┘  │
                                    └────────────────────────────┘
```

- **`backend/` adalah satu-satunya aplikasi CodeIgniter 4.** Folder ini menangani REST API, website, autentikasi, validasi, business logic, model, migration, dan seeder.
- **Website** menggunakan CI4 Views + Bootstrap. Route halaman web dan route API berada dalam aplikasi yang sama, tetapi dipisahkan berdasarkan kelompok route/controller.
- **Mobile (`mobile/expo`)** berkomunikasi langsung dengan REST API pada aplikasi yang sama menggunakan Bearer Token.
- **MySQL** hanya diakses oleh aplikasi CI4. Browser dan aplikasi mobile tidak terhubung langsung ke database.
- Hak akses ditegakkan di backend melalui Filter, validasi, dan query scoping, bukan hanya dengan menyembunyikan tombol di antarmuka.
- Website dapat menggunakan session untuk sesi browser, sedangkan endpoint mobile menggunakan Bearer Token.

Struktur repositori:

```text
erlangga_interview_base/
├── backend/                  # Satu aplikasi CI4: website + REST API
│   ├── app/
│   │   ├── Config/
│   │   ├── Controllers/
│   │   │   ├── Api/          # Controller endpoint REST API
│   │   │   └── Web/          # Controller halaman website (opsional)
│   │   ├── Database/
│   │   │   ├── Migrations/
│   │   │   └── Seeds/
│   │   ├── Models/
│   │   └── Views/
│   ├── public/
│   ├── writable/
│   ├── vendor/
│   ├── .env
│   ├── composer.json
│   ├── spark
│   └── Dockerfile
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

**## 3. Instalasi**

**### 3.1 Kebutuhan sistem**

\- PHP >= 8.2 dengan ekstensi \`intl\`, \`mbstring\`, \`mysqlnd\`, \`json\`, \`curl\`, \`fileinfo\`

\- Composer 2.x

\- MySQL 8 / MariaDB 10.6+

\- Node.js 20 LTS+ dan npm (untuk mobile)

\- Untuk build APK: akun Expo (EAS Build cloud) _\*\*_**\*\*atau\*\***\*\* JDK 17 + Android SDK (build lokal)

**### 3.2 Backend dengan Docker Compose (disarankan)**

Kebutuhan: Docker Engine/Desktop dan Docker Compose v2. PHP, Composer, dan MySQL dijalankan di container.

| Layanan | Sumber | Port host | Keterangan |
|---|---|---:|---|
| `web` | `backend/` | **8080** | Satu aplikasi CI4: website sekaligus REST API |
| `db` | MySQL 8 | **3306** | Database aplikasi |
| `phpmyadmin` | phpMyAdmin (opsional) | **8081** | Administrasi database |

**#### A. Siapkan konfigurasi Docker**

Dari root proyek, salin konfigurasi environment:

```bash
cp .env.example .env
```

Contoh isi `.env` root (gunakan password kuat milik sendiri):

```env
MYSQL_ROOT_PASSWORD=ganti_password_root_yang_kuat
MYSQL_DATABASE=permintaan_app
MYSQL_USER=app_user
MYSQL_PASSWORD=ganti_password_app_yang_kuat
```

File `.env` root hanya digunakan untuk interpolasi variabel Docker Compose dan **jangan di-commit**.

Buat file environment untuk aplikasi CI4:

```bash
cp backend/.env.example backend/.env
```

Atur `backend/.env` agar sesuai dengan `.env` root dan service database Docker:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.appTimezone = 'Asia/Jakarta'

database.default.hostname = db
database.default.database = permintaan_app
database.default.username = app_user
database.default.password = ganti_password_app_yang_kuat
database.default.DBDriver = MySQLi
database.default.port = 3306
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_unicode_ci
```

Pastikan `MYSQL_DATABASE`, `MYSQL_USER`, dan `MYSQL_PASSWORD` di root `.env` sama dengan nilai database pada `backend/.env`.

**#### B. Build dan jalankan container**

Dari root proyek:

```bash
docker compose build
docker compose up -d
docker compose ps
```

Pasang dependency Composer di service `web`:

```bash
docker compose exec web composer install
```

Buat encryption key jika belum tersedia:

```bash
docker compose exec web php spark key:generate
```

Pastikan folder `writable` dapat ditulis oleh Apache/PHP di dalam container. Jika muncul `Cache unable to write`, jalankan:

```bash
docker compose exec -u root web bash -lc "mkdir -p writable/cache writable/logs writable/session writable/debugbar writable/uploads && chown -R www-data:www-data writable && chmod -R 775 writable"
docker compose restart web
```

**#### C. Buat migration, model, dan seeder**

Semua struktur database dikelola di aplikasi CI4 tunggal pada folder `backend/`, bukan di folder aplikasi CI4 terpisah.

Perintah berikut dijalankan dari root repository:

```bash
docker compose exec web php spark make:migration CreatePerangkatDaerah
docker compose exec web php spark make:migration CreateUsers
docker compose exec web php spark make:migration CreateApiTokens
docker compose exec web php spark make:migration CreatePermintaan
docker compose exec web php spark make:migration CreateRiwayatStatus
docker compose exec web php spark make:migration CreateLampiran
```

Berkas migration tersimpan di:

```text
backend/app/Database/Migrations/
```

Edit setiap migration dan definisikan kolom, primary key, index, serta foreign key sesuai ERD pada Bagian 5. Jalankan migration setelah seluruh file selesai dibuat:

```bash
docker compose exec web php spark migrate
docker compose exec web php spark migrate:status
```

Buat model:

```bash
docker compose exec web php spark make:model PerangkatDaerahModel
docker compose exec web php spark make:model UserModel
docker compose exec web php spark make:model ApiTokenModel
docker compose exec web php spark make:model PermintaanModel
docker compose exec web php spark make:model RiwayatStatusModel
docker compose exec web php spark make:model LampiranModel
```

Model tersimpan di:

```text
backend/app/Models/
```

Atur setiap model dengan `$table`, `$primaryKey`, `$allowedFields`, `$useTimestamps`, dan konfigurasi lain yang sesuai dengan tabel. Jangan masukkan kolom sensitif seperti `password` atau `token_hash` ke respons API.

Buat seeder:

```bash
docker compose exec web php spark make:seeder PerangkatDaerahSeeder
docker compose exec web php spark make:seeder UserSeeder
docker compose exec web php spark make:seeder PermintaanSeeder
```

`DatabaseSeeder.php` biasanya sudah tersedia dari CI4. Edit file tersebut jika sudah ada, lalu panggil seeder dalam urutan dependensi:

```php
public function run()
{
    $this->call('PerangkatDaerahSeeder');
    $this->call('UserSeeder');
    $this->call('PermintaanSeeder');
}
```

Seeder tersimpan di:

```text
backend/app/Database/Seeds/
```

Jalankan:

```bash
docker compose exec web php spark db:seed DatabaseSeeder
```

**#### D. Perintah harian**

Semua perintah Spark dijalankan pada service `web`:

```bash
docker compose exec web php spark migrate
docker compose exec web php spark migrate:status
docker compose exec web php spark db:seed DatabaseSeeder
docker compose exec web php spark routes
```

Untuk melihat log:

```bash
docker compose logs -f web db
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

**#### E. Verifikasi layanan**

- Website: `http://localhost:8080`
- REST API: `http://localhost:8080/api` (endpoint mengikuti route yang dibuat)
- phpMyAdmin (jika diaktifkan): `http://localhost:8081`

Jika route health check sudah dibuat:

```bash
curl http://localhost:8080/health
```

Dari ponsel pada jaringan Wi-Fi yang sama, gunakan IP laptop, misalnya `http://192.168.1.10:8080/api` sebagai alamat API. Jangan menggunakan `localhost` dari ponsel karena `localhost` akan menunjuk ke ponsel itu sendiri.

Di dalam Docker, hostname database adalah `db`, bukan `127.0.0.1`. Port database antar-container adalah `3306`.

**### 3.2b Backend tanpa Docker (manual)**

Jika tidak menggunakan Docker, siapkan PHP sesuai versi yang disyaratkan CI4, ekstensi PHP yang diperlukan, Composer 2, dan MySQL 8/MariaDB.

Clone repository, kemudian pasang dependency aplikasi CI4:

```bash
git clone <URL_REPOSITORI> erlangga_interview_base
cd erlangga_interview_base/backend
composer install
cp .env.example .env
```

Buat database:

```bash
mysql -u root -p -e "CREATE DATABASE permintaan_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atur koneksi database di `backend/.env` menggunakan hostname MySQL lokal, misalnya:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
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
php spark serve --host 0.0.0.0 --port 8080
```

Alamat website dan REST API menggunakan host/port yang sama:

- Website: `http://localhost:8080`
- REST API: `http://localhost:8080/api`

Pastikan folder `writable/` dapat ditulis oleh proses PHP/web server. Untuk deployment Apache/Nginx, arahkan document root ke folder `backend/public/`, bukan ke root project `backend/`.

**### 3.3 Mobile (React Native Expo)**

\`\`\`bash

cd mobile/expo

npm install

cp .env.example .env        # isi EXPO_PUBLIC_API_URL (opsional, bisa diubah dari aplikasi)

npx expo start              # tekan "a" untuk emulator, atau pindai QR (Expo Go)

\`\`\`

_\*\*_**\*\*Mengatur alamat API (tanpa ubah kode):\*\***\*\*

\- Di aplikasi: layar login → ikon gir _\*\*_**\*\*Pengaturan Server\*\***\*\* → isi mis. \`http\://192.168.1.10:8080/api\` → Simpan. Nilai disimpan di AsyncStorage.

\- Nilai awal diambil dari \`EXPO_PUBLIC_API_URL\` di \`mobile/expo/.env\`.

\- Emulator Android mengakses komputer host lewat \`http\://10.0.2.2:8080/api\`.

**### 3.4 Build APK**

\`mobile/expo/eas.json\`

\`\`\`json

{

&#x20;"build": {

&#x20;  "preview": {

&#x20;    "distribution": "internal",

&#x20;    "android": { "buildType": "apk" }

&#x20;  }

&#x20;}

}

\`\`\`

\`mobile/expo/app.json\` (izinkan HTTP ke server jaringan lokal; tanpa ini APK _\*\*_**\*\*tidak bisa\*\***\*\* mengakses \`http\://\`)

\`\`\`json

{

&#x20;"expo": {

&#x20;  "name": "Permintaan Aplikasi",

&#x20;  "slug": "permintaan-app",

&#x20;  "android": { "package": "id.contoh.permintaanapp" },

&#x20;  "plugins": [

&#x20;    ["expo-build-properties", { "android": { "usesCleartextTraffic": true } }],

&#x20;    "expo-secure-store"

&#x20;  ]

&#x20;}

}

\`\`\`

_\*\*_**\*\*Opsi A, EAS cloud (paling mudah):\*\***\*\*

\`\`\`bash

npm install -g eas-cli

eas login

eas build -p android --profile preview

\# unduh APK dari tautan hasil build, simpan ke /release/app-release.apk

\`\`\`

_\*\*_**\*\*Opsi B, build lokal (tanpa akun cloud):\*\***\*\*

\`\`\`bash

npx expo prebuild -p android

cd android && ./gradlew assembleRelease

\# hasil: android/app/build/outputs/apk/release/app-release.apk

\`\`\`

_\*\*_**\*\*Memasang APK:\*\***\*\* salin ke ponsel Android 10+, izinkan **\*\*Install unknown apps\*\***, buka berkas. Ponsel dan server harus berada di jaringan yang sama.

\---

**## 4. Akun Uji (dari seeder)**

\| Peran | Username | Password | Perangkat daerah |

\|---|---|---|---|

\| Admin Diskominfo | \`admin\` | \`Admin#2026\` | Diskominfo |

\| Developer | \`dev1\` | \`Dev#2026\` | Diskominfo |

\| Developer | \`dev2\` | \`Dev#2026\` | Diskominfo |

\| Operator | \`operator.dinas\` | \`Operator#2026\` | Dinas Contoh A |

\| Operator | \`operator.kecamatan\` | \`Operator#2026\` | Kecamatan Contoh B |

\> Kredensial hanya untuk pengujian. Jangan dipakai di lingkungan nyata.

\---

**## 5. Desain Database**

**### 5.1 ERD**

\`\`\`mermaid

erDiagram

&#x20;  PERANGKAT_DAERAH ||--o{ USERS : "memiliki"

&#x20;  PERANGKAT_DAERAH ||--o{ PERMINTAAN : "mengajukan"

&#x20;  USERS ||--o{ PERMINTAAN : "pemohon_id"

&#x20;  USERS ||--o{ PERMINTAAN : "developer_id"

&#x20;  USERS ||--o{ RIWAYAT_STATUS : "pelaku"

&#x20;  USERS ||--o{ API_TOKENS : "memiliki"

&#x20;  PERMINTAAN ||--o{ RIWAYAT_STATUS : "dicatat"

&#x20;  PERMINTAAN ||--o{ LAMPIRAN : "dilampiri"

&#x20;  PERANGKAT_DAERAH {

&#x20;      int id PK

&#x20;      varchar nama

&#x20;      varchar kode UK

&#x20;      enum jenis "dinas|badan|kecamatan"

&#x20;  }

&#x20;  USERS {

&#x20;      int id PK

&#x20;      varchar nama

&#x20;      varchar username UK

&#x20;      varchar email UK

&#x20;      varchar password "bcrypt"

&#x20;      enum peran "admin|developer|operator"

&#x20;      int perangkat_daerah_id FK

&#x20;  }

&#x20;  API_TOKENS {

&#x20;      int id PK

&#x20;      int user_id FK

&#x20;      char token_hash UK "SHA-256"

&#x20;      datetime expires_at

&#x20;      datetime last_used_at

&#x20;  }

&#x20;  PERMINTAAN {

&#x20;      int id PK

&#x20;      varchar nomor UK "REQ-2026-0001"

&#x20;      varchar judul

&#x20;      enum jenis "aplikasi_baru|pengembangan_fitur|perbaikan_bug"

&#x20;      text deskripsi

&#x20;      date target_tanggal

&#x20;      enum prioritas "rendah|sedang|tinggi NULL"

&#x20;      enum status

&#x20;      text alasan_penolakan

&#x20;      int perangkat_daerah_id FK

&#x20;      int pemohon_id FK

&#x20;      int developer_id FK

&#x20;  }

&#x20;  RIWAYAT_STATUS {

&#x20;      int id PK

&#x20;      int permintaan_id FK

&#x20;      enum status_dari "NULL saat dibuat"

&#x20;      enum status_ke

&#x20;      int user_id FK

&#x20;      text catatan

&#x20;      datetime waktu

&#x20;  }

&#x20;  LAMPIRAN {

&#x20;      int id PK

&#x20;      int permintaan_id FK

&#x20;      varchar nama_file

&#x20;      varchar path

&#x20;      int ukuran

&#x20;      varchar tipe

&#x20;  }

\`\`\`

\> Ekspor diagram ini ke gambar (mis. \<https\://mermaid.live>) dan simpan sebagai \`/docs/erd.png\`.

**### 5.2 Migration (CodeIgniter 4)**

Berkas ada di \`backend/app/Database/Migrations/\`. Urutan wajib mengikuti ketergantungan foreign key:

\`\`\`

2026-12-08-000001_CreatePerangkatDaerah.php

2026-12-08-000002_CreateUsers.php

2026-12-08-000003_CreateApiTokens.php

2026-12-08-000004_CreatePermintaan.php

2026-12-08-000005_CreateRiwayatStatus.php

2026-12-08-000006_CreateLampiran.php

\`\`\`

Contoh \`CreatePermintaan.php\`:

\`\`\`php

\<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePermintaan extends Migration

{

&#x20;  private array $status = ['diajukan','diverifikasi','ditolak','disetujui','dikerjakan','selesai'];

&#x20;  public function up()

&#x20;  {

&#x20;      $this->forge->addField([

&#x20;          'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],

&#x20;          'nomor'     => ['type' => 'VARCHAR', 'constraint' => 20],

&#x20;          'judul'     => ['type' => 'VARCHAR', 'constraint' => 200],

&#x20;          'jenis'     => ['type' => 'ENUM', 'constraint' => ['aplikasi_baru','pengembangan_fitur','perbaikan_bug']],

&#x20;          'deskripsi' => ['type' => 'TEXT'],

&#x20;          'target_tanggal' => ['type' => 'DATE', 'null' => true],

&#x20;          'prioritas' => ['type' => 'ENUM', 'constraint' => ['rendah','sedang','tinggi'], 'null' => true],

&#x20;          'status'    => ['type' => 'ENUM', 'constraint' => $this->status, 'default' => 'diajukan'],

&#x20;          'alasan_penolakan'    => ['type' => 'TEXT', 'null' => true],

&#x20;          'perangkat_daerah_id' => ['type' => 'INT', 'unsigned' => true],

&#x20;          'pemohon_id'          => ['type' => 'INT', 'unsigned' => true],

&#x20;          'developer_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],

&#x20;          'created_at' => ['type' => 'DATETIME', 'null' => true],

&#x20;          'updated_at' => ['type' => 'DATETIME', 'null' => true],

&#x20;      ]);

&#x20;      $this->forge->addPrimaryKey('id');

&#x20;      $this->forge->addUniqueKey('nomor');

&#x20;      $this->forge->addKey('status');

&#x20;      $this->forge->addKey('prioritas');

&#x20;      $this->forge->addKey('perangkat_daerah_id');

&#x20;      $this->forge->addKey('developer_id');

&#x20;      $this->forge->addKey('pemohon_id');

&#x20;      // addForeignKey(kolom, tabel, kolom_tujuan, onUpdate, onDelete)

&#x20;      $this->forge->addForeignKey('perangkat_daerah_id', 'perangkat_daerah', 'id', 'CASCADE', 'RESTRICT');

&#x20;      $this->forge->addForeignKey('pemohon_id', 'users', 'id', 'CASCADE', 'RESTRICT');

&#x20;      $this->forge->addForeignKey('developer_id', 'users', 'id', 'CASCADE', 'SET NULL');

&#x20;      $this->forge->createTable('permintaan');

&#x20;  }

&#x20;  public function down()

&#x20;  {

&#x20;      $this->forge->dropTable('permintaan', true);

&#x20;  }

}

\`\`\`

_\*\*_**\*\*Alasan desain\*\***\*\*

\- \`riwayat_status\` terpisah dan **\*\*append-only\*\***: tidak ada fitur hapus/ubah, jadi audit utuh dan admin tidak dapat menghapus riwayat.

\- \`prioritas\` dan \`developer_id\` boleh \`NULL\` karena baru ditetapkan saat perpindahan ke **\*\*Disetujui\*\***.

\- \`perangkat_daerah_id\` disalin ke \`permintaan\` agar pembatasan operator cukup satu \`WHERE\`, tanpa join ke \`users\`.

\- Indeks pada \`status\`, \`prioritas\`, \`perangkat_daerah_id\`, \`developer_id\`, \`pemohon_id\` untuk filter dan relasi.

\- Token API disimpan sebagai _\*\*_**\*\*hash SHA-256\*\***\*\*; token asli hanya dikirim sekali saat login.

\- Lampiran disimpan di \`writable/uploads\` (di luar \`public/\`), diunduh lewat controller yang memeriksa hak akses.

\---

**### 5.3 Model (CodeIgniter 4)**

Seluruh model berada di \`backend/app/Models/\`. Model menjadi lapisan akses data untuk REST API. Model minimal yang digunakan:

\| Model | Tabel |

\|---|---|

\| \`PerangkatDaerahModel\` | \`perangkat_daerah\` |

\| \`UserModel\` | \`users\` |

\| \`ApiTokenModel\` | \`api_tokens\` |

\| \`PermintaanModel\` | \`permintaan\` |

\| \`RiwayatStatusModel\` | \`riwayat_status\` |

\| \`LampiranModel\` | \`lampiran\` |

Contoh pembuatan model melalui Spark (jalankan dari root aplikasi \`backend\`):

\`\`\`bash

php spark make:model PermintaanModel

\`\`\`

Contoh konfigurasi dasar \`PermintaanModel.php\`:

\`\`\`php

\<?php

namespace App\Models;

use CodeIgniter\Model;

class PermintaanModel extends Model

{

&#x20;   protected $table            = 'permintaan';

&#x20;   protected $primaryKey       = 'id';

&#x20;   protected $returnType       = 'array';

&#x20;   protected $useAutoIncrement = true;

&#x20;   protected $allowedFields = [

&#x20;       'nomor',

&#x20;       'judul',

&#x20;       'jenis',

&#x20;       'deskripsi',

&#x20;       'target_tanggal',

&#x20;       'prioritas',

&#x20;       'status',

&#x20;       'alasan_penolakan',

&#x20;       'perangkat_daerah_id',

&#x20;       'pemohon_id',

&#x20;       'developer_id',

&#x20;   ];

&#x20;   protected $useTimestamps = true;

&#x20;   protected $createdField  = 'created_at';

&#x20;   protected $updatedField  = 'updated_at';

}

\`\`\`

Sesuaikan \`$allowedFields\` dengan kolom migration yang benar-benar dibuat. Jangan memperbolehkan operator mengubah kolom \`status\`, \`prioritas\`, atau \`developer_id\` melalui mass assignment biasa; perubahan tersebut harus melalui aturan business logic/service.

**## 6. Seeder**

Perintah: \`php spark migrate:refresh --all && php spark db:seed DatabaseSeeder\` (hasil selalu konsisten).

**### 6.1 Isi data**

\| Data | Jumlah | Keterangan |

\|---|---|---|

\| Perangkat daerah | 6 | Diskominfo, Dinas Contoh A, Dinas Contoh C, Badan Contoh D, Kecamatan Contoh B, Kecamatan Contoh E |

\| Pengguna | 5+ | Lihat Bagian 4 |

\| Permintaan | 18 | Tersebar di semua status dan prioritas (tabel di bawah) |

\| Riwayat status | otomatis | Setiap permintaan punya riwayat sesuai jalur statusnya |

**### 6.2 Sebaran permintaan**

\| Status | Jumlah | Prioritas | Developer | Riwayat yang dibuat |

\|---|---|---|---|---|

\| diajukan | 3 | - | - | (baru) → diajukan |

\| ditolak | 2 | - | - | → diajukan → ditolak (+ alasan) |

\| diverifikasi | 2 | - | - | → diajukan → diverifikasi |

\| disetujui | 3 | rendah, sedang, tinggi | dev1/dev2 | … → diverifikasi → disetujui |

\| dikerjakan | 4 | sedang, tinggi, rendah, tinggi | dev1/dev2 | … → disetujui → dikerjakan (+ catatan progres) |

\| selesai | 4 | rendah, sedang, tinggi, sedang | dev1/dev2 | … → dikerjakan → selesai (+ catatan penyelesaian) |

\| _\*\*_**\*\*Total\*\***\*\* | _\*\*_**\*\*18\*\***\*\* | | | |

Permintaan disebar ke minimal 3 perangkat daerah (termasuk milik \`operator.dinas\` dan \`operator.kecamatan\`) agar uji pembatasan akses (403) dapat dilakukan.

**### 6.3 Contoh kode (\`backend/app/Database/Seeds/\`)**

\`DatabaseSeeder.php\`

\`\`\`php

\<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder

{

&#x20;  public function run()

&#x20;  {

&#x20;      $this->call('PerangkatDaerahSeeder');

&#x20;      $this->call('UserSeeder');

&#x20;      $this->call('PermintaanSeeder');

&#x20;  }

}

\`\`\`

\`UserSeeder.php\` (password selalu di-hash)

\`\`\`php

public function run()

{

&#x20;  $pd = array_column(

&#x20;      $this->db->table('perangkat_daerah')->get()->getResultArray(), 'id', 'kode'

&#x20;  );

&#x20;  $akun = [

&#x20;      ['Admin Diskominfo', 'admin',              'Admin#2026',    'admin',     'DISKOMINFO'],

&#x20;      ['Developer Satu',   'dev1',               'Dev#2026',      'developer', 'DISKOMINFO'],

&#x20;      ['Developer Dua',    'dev2',               'Dev#2026',      'developer', 'DISKOMINFO'],

&#x20;      ['Operator Dinas A', 'operator.dinas',     'Operator#2026', 'operator',  'DINAS-A'],

&#x20;      ['Operator Kec. B',  'operator.kecamatan', 'Operator#2026', 'operator',  'KEC-B'],

&#x20;  ];

&#x20;  foreach ($akun as [$nama, $username, $pass, $peran, $kode]) {

&#x20;      $this->db->table('users')->insert([

&#x20;          'nama'     => $nama,

&#x20;          'username' => $username,

&#x20;          'email'    => "$username\\@contoh.test",

&#x20;          'password' => password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]),

&#x20;          'peran'    => $peran,

&#x20;          'perangkat_daerah_id' => $pd[$kode],

&#x20;          'created_at' => date('Y-m-d H:i:s'),

&#x20;          'updated_at' => date('Y-m-d H:i:s'),

&#x20;      ]);

&#x20;  }

}

\`\`\`

\`PermintaanSeeder.php\` (membuat data _\*\*_**\*\*lewat service yang sama dengan aplikasi\*\***\*\*, sehingga riwayat otomatis valid)

\`\`\`php

public function run()

{

&#x20;  $svc   = new \App\Services\PermintaanService();

&#x20;  $users = new \App\Models\UserModel();

&#x20;  $admin = $users->where('username', 'admin')->first();

&#x20;  $opA   = $users->where('username', 'operator.dinas')->first();

&#x20;  $opB   = $users->where('username', 'operator.kecamatan')->first();

&#x20;  $dev1  = $users->where('username', 'dev1')->first();

&#x20;  $dev2  = $users->where('username', 'dev2')->first();

&#x20;  // [judul, jenis, operator, jalur_status, prioritas, developer]

&#x20;  $data = [

&#x20;      ['Aplikasi antrean layanan kecamatan', 'aplikasi_baru',      $opB, 'diajukan',     null,     null],

&#x20;      ['Perbaikan bug laporan keuangan',     'perbaikan_bug',      $opA, 'ditolak',      null,     null],

&#x20;      ['Fitur unduh PDF surat',              'pengembangan_fitur', $opA, 'diverifikasi', null,     null],

&#x20;      ['Portal informasi publik',            'aplikasi_baru',      $opB, 'disetujui',    'tinggi', $dev1],

&#x20;      ['Dashboard monitoring ternak',        'aplikasi_baru',      $opA, 'dikerjakan',   'sedang', $dev2],

&#x20;      ['Sistem arsip digital',               'aplikasi_baru',      $opB, 'selesai',      'rendah', $dev1],

&#x20;      // ... lengkapi sampai 18 baris sesuai tabel 6.2

&#x20;  ];

&#x20;  foreach ($data as [$judul, $jenis, $op, $jalur, $prio, $dev]) {

&#x20;      $p = $svc->buat($op, [

&#x20;          'judul' => $judul, 'jenis' => $jenis,

&#x20;          'deskripsi' => "Kebutuhan fiktif: $judul.",

&#x20;          'target_tanggal' => date('Y-m-d', strtotime('+' . rand(1, 6) . ' months')),

&#x20;      ]);

&#x20;      $svc->jalankanJalur($p, $jalur, $admin, $prio, $dev);

&#x20;  }

}

\`\`\`

\---

**## 7. Aturan Status dan Hak Akses (ditegakkan di server)**

\`\`\`

&#x20;      Operator           Admin                    Admin                 Developer\*            Developer\*

(baru) ───────► DIAJUKAN ───────► DIVERIFIKASI ───────────► DISETUJUI ───────────► DIKERJAKAN ───────────► SELESAI

&#x20;                  │         (prioritas + developer wajib)     (\*yang ditugaskan)   (catatan wajib)

&#x20;                  └───────► DITOLAK  (alasan wajib, Admin)

\`\`\`

\| Dari | Ke | Oleh | Syarat |

\|---|---|---|---|

\| - | diajukan | Operator | Formulir valid |

\| diajukan | diverifikasi | Admin | - |

\| diajukan | ditolak | Admin | \`alasan_penolakan\` wajib |

\| diverifikasi | disetujui | Admin | \`prioritas\` dan \`developer_id\` wajib |

\| disetujui | dikerjakan | Developer ditugaskan | - |

\| dikerjakan | selesai | Developer ditugaskan | \`catatan\` wajib |

Perpindahan di luar tabel → _\*\*_**\*\*422\*\***\*\* dengan pesan jelas; pelaku yang bukan haknya → _\*\*_**\*\*403\*\***\*\*. Setiap perubahan ditulis ke \`riwayat_status\` dalam satu transaksi (\`$db->transStart()\`).

Inti mesin status (\`app/Services/PermintaanService.php\`):

\`\`\`php

private const TRANSISI = [

&#x20;  // dari        => [ke => peran yang boleh]

&#x20;  'diajukan'     => ['diverifikasi' => 'admin', 'ditolak' => 'admin'],

&#x20;  'diverifikasi' => ['disetujui'    => 'admin'],

&#x20;  'disetujui'    => ['dikerjakan'   => 'developer'],

&#x20;  'dikerjakan'   => ['selesai'      => 'developer'],

];

public function ubahStatus(array $p, string $ke, array $user, array $in = []): void

{

&#x20;  $peran = self::TRANSISI[$p['status']][$ke] ?? null;

&#x20;  if ($peran === null)    throw new InvalidTransitionException("Perpindahan {$p['status']} → $ke tidak diizinkan"); // 422

&#x20;  if ($user['peran'] !== $peran) throw new ForbiddenException('Anda tidak berhak melakukan perubahan ini');       // 403

&#x20;  if ($peran === 'developer' && (int) $p['developer_id'] !== (int) $user['id'])

&#x20;      throw new ForbiddenException('Permintaan ini bukan tugas Anda');                                            // 403

&#x20;  // validasi syarat: alasan (ditolak), prioritas+developer (disetujui), catatan (selesai) → 422

&#x20;  // lalu: transStart → update permintaan → insert riwayat_status → transComplete

}

\`\`\`

Pembatasan daftar data (**\*\*query scoping\*\***), dipakai oleh web _\*\*_**\*\*dan\*\***\*\* API:

\`\`\`php

public function scope($builder, array $user)

{

&#x20;  return match ($user['peran']) {

&#x20;      'operator'  => $builder->where('permintaan.perangkat_daerah_id', $user['perangkat_daerah_id']),

&#x20;      'developer' => $builder->where('permintaan.developer_id', $user['id']),

&#x20;      default     => $builder, // admin: semua

&#x20;  };

}

\`\`\`

**### Hak akses**

\| Aksi | Admin | Developer | Operator |

\|---|:-:|:-:|:-:|

\| Lihat permintaan | ✅ semua | ✅ hanya yang ditugaskan | ✅ hanya perangkat daerahnya |

\| Buat permintaan | ❌ | ❌ | ✅ |

\| Ubah / hapus permintaan | ❌ | ❌ | ✅ hanya milik sendiri & status **\*\*diajukan\*\*** |

\| Verifikasi / tolak / prioritas / tugaskan | ✅ | ❌ | ❌ |

\| Dikerjakan / selesai / catatan progres | ❌ | ✅ hanya tugasnya | ❌ |

\| Kelola pengguna & perangkat daerah | ✅ | ❌ | ❌ |

\| Hapus riwayat status | ❌ | ❌ | ❌ |

\---

**## 8. REST API**

Base URL: \`http\://\<host>:8080/api\` | Header: \`Accept: application/json\`

**### 8.1 Daftar endpoint**

\| Metode | Path | Auth | Fungsi |

\|---|---|---|---|

\| POST | \`/api/login\` | - | Login, mengembalikan token + data pengguna |

\| POST | \`/api/logout\` | Bearer | Mencabut token yang dipakai |

\| GET | \`/api/me\` | Bearer | Data pengguna yang login |

\| GET | \`/api/permintaan\` | Bearer | Daftar (query: \`status\`, \`page\`, \`per_page\`) |

\| GET | \`/api/permintaan/{id}\` | Bearer | Detail + riwayat status |

\| POST | \`/api/permintaan\` | Bearer (operator) | *\*\_(tambahan)\_\** Buat permintaan |

\| PATCH | \`/api/permintaan/{id}/status\` | Bearer | *\*\_(tambahan)\_\** Ubah status |

Routing (\`app/Config/Routes.php\`):

\`\`\`php

$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {

&#x20;  $routes->post('login', 'AuthController::login', ['filter' => 'throttle']);

&#x20;  $routes->group('', ['filter' => 'apiauth'], static function ($routes) {

&#x20;      $routes->post('logout', 'AuthController::logout');

&#x20;      $routes->get('me', 'AuthController::me');

&#x20;      $routes->get('permintaan', 'PermintaanController::index');

&#x20;      $routes->get('permintaan/(:num)', 'PermintaanController::show/$1');

&#x20;  });

&#x20;  // catch-all: 404 selalu berformat JSON

&#x20;  $routes->match(['get','post','put','patch','delete'], '(:any)', 'NotFoundController::index');

});

\`\`\`

Filter CSRF dikecualikan untuk \`api/\*\` (API memakai Bearer token, bukan sesi): \`Config\Filters::$globals['before']['csrf'] = ['except' => ['api/\*']]\`.

**### 8.2 Contoh pemakaian**

_\*\*_**\*\*Login\*\***\*\*

\`\`\`bash

curl -X POST http\://localhost:8080/api/login \\\\

&#x20;-H "Accept: application/json" -H "Content-Type: application/json" \\\\

&#x20;-d '{"username":"operator.dinas","password":"Operator#2026"}'

\`\`\`

\`\`\`json

{

&#x20;"success": true,

&#x20;"message": "Login berhasil",

&#x20;"data": {

&#x20;  "token": "7f3a9c...",

&#x20;  "user": {

&#x20;    "id": 4,

&#x20;    "nama": "Operator Dinas A",

&#x20;    "username": "operator.dinas",

&#x20;    "peran": "operator",

&#x20;    "perangkat_daerah": "Dinas Contoh A"

&#x20;  }

&#x20;}

}

\`\`\`

_\*\*_**\*\*Daftar permintaan\*\***\*\*

\`\`\`bash

curl "http\://localhost:8080/api/permintaan?status=diverifikasi&page=1&per_page=10" \\\\

&#x20;-H "Accept: application/json" -H "Authorization: Bearer \<TOKEN>"

\`\`\`

\`\`\`json

{

&#x20;"success": true,

&#x20;"message": "Data permintaan berhasil diambil",

&#x20;"data": [

&#x20;  {

&#x20;    "id": 12,

&#x20;    "nomor": "REQ-2026-0012",

&#x20;    "judul": "Aplikasi antrean layanan kecamatan",

&#x20;    "jenis": "aplikasi_baru",

&#x20;    "status": "diverifikasi",

&#x20;    "prioritas": "tinggi",

&#x20;    "perangkat_daerah": "Kecamatan Contoh B",

&#x20;    "target_tanggal": "2027-02-01",

&#x20;    "updated_at": "2026-12-09T09:15:00+07:00"

&#x20;  }

&#x20;],

&#x20;"meta": { "page": 1, "per_page": 10, "total": 1 }

}

\`\`\`

_\*\*_**\*\*Detail + riwayat\*\***\*\*

\`\`\`bash

curl http\://localhost:8080/api/permintaan/12 \\\\

&#x20;-H "Accept: application/json" -H "Authorization: Bearer \<TOKEN>"

\`\`\`

\`\`\`json

{

&#x20;"success": true,

&#x20;"message": "Detail permintaan berhasil diambil",

&#x20;"data": {

&#x20;  "id": 12,

&#x20;  "nomor": "REQ-2026-0012",

&#x20;  "judul": "Aplikasi antrean layanan kecamatan",

&#x20;  "deskripsi": "Kebutuhan fiktif ...",

&#x20;  "status": "diverifikasi",

&#x20;  "prioritas": "tinggi",

&#x20;  "developer": null,

&#x20;  "riwayat_status": [

&#x20;    { "status_dari": null, "status_ke": "diajukan", "oleh": "Operator Kec. B",

&#x20;      "catatan": null, "waktu": "2026-12-08T10:00:00+07:00" },

&#x20;    { "status_dari": "diajukan", "status_ke": "diverifikasi", "oleh": "Admin Diskominfo",

&#x20;      "catatan": null, "waktu": "2026-12-09T09:15:00+07:00" }

&#x20;  ]

&#x20;}

}

\`\`\`

_\*\*_**\*\*Logout\*\***\*\*

\`\`\`bash

curl -X POST http\://localhost:8080/api/logout \\\\

&#x20;-H "Accept: application/json" -H "Authorization: Bearer \<TOKEN>"

\`\`\`

**### 8.3 Kode respons galat**

\| Kode | Kapan | Contoh |

\|---|---|---|

\| 200 | Berhasil | |

\| 401 | Token tidak ada/salah/kedaluwarsa; login gagal | \`{"success":false,"message":"Username atau password salah"}\` |

\| 403 | Token sah tetapi bukan haknya | \`{"success":false,"message":"Anda tidak berhak mengakses data ini"}\` |

\| 404 | Data tidak ditemukan | \`{"success":false,"message":"Permintaan tidak ditemukan"}\` |

\| 422 | Validasi gagal | lihat di bawah |

\| 500 | Galat server (tanpa stack trace) | \`{"success":false,"message":"Terjadi kesalahan pada server"}\` |

\`\`\`json

{

&#x20;"success": false,

&#x20;"message": "Validasi gagal",

&#x20;"errors": {

&#x20;  "username": ["Username wajib diisi"],

&#x20;  "password": ["Password wajib diisi"]

&#x20;}

}

\`\`\`

\> Semua respons API lewat \`ApiBaseController\` (memakai \`ResponseTrait\`) agar formatnya seragam. Galat tak terduga ditangkap \`try/catch\` di controller dasar, dicatat ke log, dan dikembalikan sebagai 500 JSON tanpa stack trace.

Koleksi Postman: \`/docs/postman_collection.json\` (impor, set variabel \`base_url\`, jalankan **\*\*Login\*\*** dahulu).

\---

**## 9. Keamanan**

\| Ancaman / Kontrol | Cara penanganan |

\|---|---|

\| _\*\*_**\*\*SQL Injection\*\***\*\* | Seluruh akses data lewat Model/Query Builder CI4 dengan **\*\*query binding\*\***; tidak ada query berisi string gabungan input pengguna. |

\| _\*\*_**\*\*XSS\*\***\*\* | Semua output View memakai \`esc()\`; tidak ada output mentah dari input pengguna. Mobile menampilkan teks sebagai \`\<Text>\` biasa. |

\| _\*\*_**\*\*CSRF\*\***\*\* | Filter \`csrf\` aktif global untuk web; form memakai \`csrf_field()\`; AJAX mengirim header \`X-CSRF-TOKEN\` (token diperbarui dari respons). API dikecualikan karena memakai Bearer token. |

\| _\*\*_**\*\*Hash password\*\***\*\* | \`password_hash()\` dengan bcrypt (cost 12). Tidak ada password/token tersimpan polos. |

\| _\*\*_**\*\*Token API\*\***\*\* | Dibuat dengan \`random_bytes(32)\`; hanya hash SHA-256 yang disimpan; punya \`expires_at\`; dihapus saat logout. |

\| _\*\*_**\*\*Brute-force login\*\***\*\* | Filter \`throttle\` (service \`Throttler\` CI4), mis. 5 percobaan per menit per IP. |

\| _\*\*_**\*\*Fixation sesi\*\***\*\* | \`session()->regenerate()\` setelah login web; \`session()->destroy()\` saat logout. |

\| _\*\*_**\*\*Kontrol akses / IDOR\*\***\*\* | Filter \`authWeb\`/\`authApi\`/\`role\` + **\*\*query scoping\*\*** di service. Operator hanya \`WHERE perangkat_daerah_id = miliknya\`; developer hanya \`WHERE developer_id = dirinya\`. Mengganti ID di URL → _\*\*_**\*\*403/404\*\*\*\*. Berlaku di web&#x20;**_\*\*_**\*\***&#x64;an\*\*\*\* API. |

\| _\*\*_**\*\*Perpindahan status ilegal\*\***\*\* | Mesin status di \`PermintaanService\`; cek peran + transisi + syarat wajib → 422/403. |

\| _\*\*_**\*\*Upload file\*\***\*\* | Validasi \`ext_in[pdf,jpg,jpeg,png]\`, \`mime_in\`, \`max_size[2048]\`; nama file diganti acak (\`getRandomName()\`); disimpan di \`writable/uploads\` (bukan \`public\`); diunduh lewat controller yang memeriksa hak akses. |

\| _\*\*_**\*\*Mass assignment\*\***\*\* | \`$allowedFields\` eksplisit di Model; \`status\`, \`prioritas\`, \`developer_id\` tidak diterima dari form operator. |

\| _\*\*_**\*\*Kebocoran data\*\***\*\* | Respons API dibentuk eksplisit (tanpa \`password\`, \`token_hash\`); log tidak mencatat password/token. |

\| _\*\*_**\*\*Kredensial\*\***\*\* | \`.env\` ada di \`.gitignore\`; hanya \`.env.example\` yang di-commit. |

\| _\*\*_**\*\*Galat produksi\*\***\*\* | \`CI_ENVIRONMENT = production\` menyembunyikan stack trace; galat hanya dicatat di \`writable/logs\`. |

\| _\*\*_**\*\*Header keamanan\*\***\*\* | Filter \`secureheaders\` bawaan CI4 diaktifkan (\`X-Frame-Options\`, \`X-Content-Type-Options\`, dll). |

\| _\*\*_**\*\*Mobile\*\***\*\* | Token di \`expo-secure-store\` (bukan AsyncStorage); token dihapus saat logout atau menerima 401. |

**### Checklist uji keamanan mandiri**

\- [ ] Login operator A → buka \`/permintaan/{id}\` milik dinas B → _\*\*_**\*\*403/404\*\***\*\*

\- [ ] \`GET /api/permintaan/{id}\` milik dinas B dengan token operator A → _\*\*_**\*\*403\*\***\*\*

\- [ ] Developer membuka permintaan yang bukan tugasnya → ditolak

\- [ ] Operator mencoba mengubah status → ditolak

\- [ ] Lompat status (mis. diajukan → selesai) → _\*\*_**\*\*422\*\***\*\*

\- [ ] Upload \`.php\`, \`.exe\`, atau file > 2 MB → ditolak

\- [ ] Akses langsung ke berkas lampiran lewat URL → tidak bisa (di luar \`public/\`)

\- [ ] Input \`\<script>alert(1)\</script>\` pada judul → tampil sebagai teks

\- [ ] Input \`' OR 1=1 --\` pada pencarian → tidak berpengaruh

\- [ ] Form web tanpa token CSRF → ditolak

\- [ ] Respons API tidak memuat \`password\` / token

\- [ ] Galat 500 tidak menampilkan stack trace

\---

**## 10. Fitur Web**

\| Halaman | Isi |

\|---|---|

\| Login | Validasi input, pesan galat jelas |

\| Dashboard | Jumlah per status; admin juga per perangkat daerah dan per prioritas |

\| Daftar permintaan | DataTables (cari, urut, paginasi, filter status via AJAX) |

\| Formulir | Validasi client-side + server-side, galat per field, unggah lampiran |

\| Detail | Data, lampiran, riwayat, tombol aksi sesuai peran (ubah status via AJAX) |

\| Data master (admin) | CRUD pengguna dan perangkat daerah |

Responsif (360 px, tablet, desktop) dengan Bootstrap 5; antarmuka berbahasa Indonesia.

**## 11. Fitur Mobile (React Native Expo)**

\| Layar | Isi |

\|---|---|

\| Login | \`POST /api/login\`, tampilkan galat login, token di \`expo-secure-store\` |

\| Daftar permintaan | Label/warna status, loading, data kosong, galat jaringan, pull-to-refresh (\`RefreshControl\`) |

\| Detail permintaan | Data + riwayat status |

\| Logout | \`POST /api/logout\` + hapus token lokal |

\| Pengaturan server | Ubah alamat API (disimpan di AsyncStorage) |

Struktur \`mobile/expo/src/\`:

\`\`\`

api/         client.ts (axios + interceptor Bearer & 401), authService.ts, permintaanService.ts

types/       model data (Permintaan, User, RiwayatStatus, ApiResponse\<T>)

store/       AuthContext / Zustand (token, user, baseUrl)

screens/     LoginScreen, ListScreen, DetailScreen, SettingsScreen

components/  StatusBadge, EmptyState, ErrorState, LoadingView

config/      apiConfig.ts (baca baseUrl dari AsyncStorage → fallback EXPO_PUBLIC_API_URL)

navigation/  AppNavigator (React Navigation: stack, guard berdasarkan token)

\`\`\`

Pemisahan lapisan: _\*\*_**\*\*screens\*\***\*\* (tampilan) → _\*\*_**\*\*store\*\***\*\* (state) → _\*\*_**\*\*api/services\*\***\*\* (HTTP) → _\*\*_**\*\*types\*\***\*\* (model).

\---

**## 12. Status Fitur**

_\*\*_**\*\*Selesai\*\***\*\*

\- [ ] Login/logout web + hak akses 3 peran

\- [ ] CRUD permintaan + mesin status + riwayat

\- [ ] Upload lampiran

\- [ ] Dashboard, DataTables, AJAX

\- [ ] Data master pengguna & perangkat daerah

\- [ ] 5 endpoint API wajib + koleksi Postman

\- [ ] Mobile: login, daftar, detail, logout, pengaturan server

\- [ ] APK di \`/release\`

_\*\*_**\*\*Belum selesai / catatan jujur\*\***\*\*

\- *\*\_(tuliskan apa adanya beserta alasannya)\_\**

\> Ganti \`[ ]\` menjadi \`[x]\` hanya untuk fitur yang benar-benar sudah berjalan.

\---

**## 13. Library & Template Pihak Ketiga**

\| Nama | Kegunaan | Lisensi |

\|---|---|---|

\| CodeIgniter 4 | Framework backend | MIT |

\| Bootstrap 5 | UI responsif | MIT |

\| DataTables + jQuery | Tabel interaktif | MIT |

\| Chart.js *\*\_(opsional)\_\** | Grafik dashboard | MIT |

\| React Native + Expo | Framework mobile | MIT |

\| React Navigation | Navigasi | MIT |

\| axios | HTTP client | MIT |

\| expo-secure-store | Penyimpanan token aman | MIT |

\| @react-native-async-storage/async-storage | Menyimpan alamat server | MIT |

\| expo-build-properties | Izin cleartext HTTP (jaringan lokal) | MIT |

\| Zustand / Context API | State management | MIT |

*\*\_(Sesuaikan dengan yang benar-benar dipakai. Template admin/starter kit juga wajib disebut.)\_\**

\---

**## 14. Penggunaan AI**

Lihat [\`docs/pernyataan-ai.md\`]\(docs/pernyataan-ai.md).

**## 15. Bukti Pengumpulan**

\- Tag: \`snapshot-10des\`

\- Hash commit terakhir: \`\_\_\_\_\_\_\_\_\`

\- Tautan repositori: \`\_\_\_\_\_\_\_\_\`

\- Tautan APK: \`\_\_\_\_\_\_\_\_\`