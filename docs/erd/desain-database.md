# Desain Database

Basis data relasional MySQL 8 / MariaDB 10.6+ (InnoDB, `utf8mb4`) untuk *Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah*.
Seluruh isi dokumen ini diturunkan dari folder `backend/app/Database/Migrations/` dan `Seeds/`. Gambar ERD: [`erd.png`](erd.png) dan [`erd.svg`](erd.svg).

## 1. Ringkasan

| Tabel | Fungsi | Perkiraan isi seeder |
|---|---|---|
| `perangkat_daerah` | Dinas, badan, dan kecamatan, termasuk Diskominfo | 6 baris |
| `users` | Admin, developer, operator | 5 baris |
| `api_tokens` | Token Bearer untuk API dan mobile (hanya hash) | dibuat saat login |
| `permintaan` | Permintaan pengembangan atau perbaikan aplikasi | 18 baris |
| `riwayat_status` | Catatan setiap perpindahan status (jejak audit) | otomatis per permintaan |
| `lampiran` | Metadata berkas pendukung | opsional |

## 2. ERD

```mermaid
erDiagram
    PERANGKAT_DAERAH ||--o{ USERS : "memiliki"
    PERANGKAT_DAERAH ||--o{ PERMINTAAN : "mengajukan"
    USERS ||--o{ PERMINTAAN : "pemohon_id"
    USERS |o--o{ PERMINTAAN : "developer_id"
    USERS ||--o{ API_TOKENS : "memiliki"
    USERS ||--o{ RIWAYAT_STATUS : "pelaku"
    USERS |o--o{ LAMPIRAN : "pengunggah"
    PERMINTAAN ||--|{ RIWAYAT_STATUS : "dicatat"
    PERMINTAAN ||--o{ LAMPIRAN : "dilampiri"

    PERANGKAT_DAERAH {
        int id PK
        varchar nama
        varchar kode UK
        enum jenis "dinas|badan|kecamatan"
        datetime created_at
        datetime updated_at
    }
    USERS {
        int id PK
        varchar nama
        varchar username UK
        varchar email UK
        varchar password "bcrypt"
        enum peran "admin|developer|operator"
        int perangkat_daerah_id FK "NULL"
        tinyint is_active
        datetime created_at
        datetime updated_at
    }
    API_TOKENS {
        int id PK
        int user_id FK
        varchar nama
        char token_hash UK "SHA-256"
        datetime last_used_at
        datetime expires_at
        datetime created_at
    }
    PERMINTAAN {
        int id PK
        varchar nomor UK "REQ-2026-0001"
        varchar judul
        enum jenis "aplikasi_baru|pengembangan_fitur|perbaikan_bug"
        text deskripsi
        date target_tanggal "NULL"
        enum prioritas "rendah|sedang|tinggi, NULL"
        enum status "6 status"
        text alasan_penolakan "NULL"
        int perangkat_daerah_id FK
        int pemohon_id FK
        int developer_id FK "NULL"
        datetime created_at
        datetime updated_at
    }
    RIWAYAT_STATUS {
        int id PK
        int permintaan_id FK
        enum status_dari "NULL saat dibuat"
        enum status_ke
        int user_id FK
        text catatan "NULL"
        datetime waktu
    }
    LAMPIRAN {
        int id PK
        int permintaan_id FK
        varchar tahap
        int user_id FK "NULL"
        varchar nama_file
        varchar path
        int ukuran
        varchar tipe
        datetime created_at
    }
```

## 3. Kamus data

Semua kunci primer bertipe `INT UNSIGNED AUTO_INCREMENT`.

### 3.1 `perangkat_daerah`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | INT UNSIGNED | tidak | PK |
| nama | VARCHAR(150) | tidak | Nama resmi |
| kode | VARCHAR(20) | tidak | **Unik**, mis. `DISKOMINFO`, `DINAS-A`, `KEC-B` |
| jenis | ENUM(`dinas`,`badan`,`kecamatan`) | tidak | Terindeks |
| created_at, updated_at | DATETIME | ya | |

### 3.2 `users`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | INT UNSIGNED | tidak | PK |
| nama | VARCHAR(100) | tidak | |
| username | VARCHAR(50) | tidak | **Unik** |
| email | VARCHAR(150) | tidak | **Unik** |
| password | VARCHAR(255) | tidak | Hash bcrypt |
| peran | ENUM(`admin`,`developer`,`operator`) | tidak | Terindeks |
| perangkat_daerah_id | INT UNSIGNED | **ya** | FK ke `perangkat_daerah`; Diskominfo untuk admin dan developer, perangkat daerah masing-masing untuk operator |
| is_active | TINYINT(1) | tidak | Default 1; akun nonaktif tidak boleh login |
| created_at, updated_at | DATETIME | ya | |

### 3.3 `api_tokens`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | INT UNSIGNED | tidak | PK |
| user_id | INT UNSIGNED | tidak | FK ke `users` |
| nama | VARCHAR(100) | tidak | Default `mobile` |
| token_hash | CHAR(64) | tidak | **Unik**, SHA-256 dari token; token asli tidak disimpan |
| last_used_at | DATETIME | ya | |
| expires_at | DATETIME | tidak | Terindeks; masa berlaku 7 hari |
| created_at | DATETIME | ya | |

### 3.4 `permintaan`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | INT UNSIGNED | tidak | PK |
| nomor | VARCHAR(20) | tidak | **Unik**, format `REQ-TAHUN-NNNN` |
| judul | VARCHAR(200) | tidak | Terindeks |
| jenis | ENUM(`aplikasi_baru`,`pengembangan_fitur`,`perbaikan_bug`) | tidak | Terindeks |
| deskripsi | TEXT | tidak | |
| target_tanggal | DATE | ya | |
| prioritas | ENUM(`rendah`,`sedang`,`tinggi`) | **ya** | Baru terisi saat Disetujui; terindeks |
| status | ENUM(`diajukan`,`diverifikasi`,`ditolak`,`disetujui`,`dikerjakan`,`selesai`) | tidak | Default `diajukan`; terindeks |
| alasan_penolakan | TEXT | ya | Atribut tambahan, terisi saat Ditolak |
| perangkat_daerah_id | INT UNSIGNED | tidak | FK; disalin dari pemohon agar pembatasan operator cukup satu `WHERE` |
| pemohon_id | INT UNSIGNED | tidak | FK ke `users` (operator) |
| developer_id | INT UNSIGNED | **ya** | FK ke `users` (developer); baru terisi saat Disetujui |
| created_at, updated_at | DATETIME | ya | |

### 3.5 `riwayat_status`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | INT UNSIGNED | tidak | PK |
| permintaan_id | INT UNSIGNED | tidak | FK |
| status_dari | ENUM(6 status) | **ya** | `NULL` = pembuatan awal |
| status_ke | ENUM(6 status) | tidak | |
| user_id | INT UNSIGNED | tidak | FK; pelaku perubahan |
| catatan | TEXT | ya | Catatan progres atau penyelesaian |
| waktu | DATETIME | tidak | Bagian dari indeks gabungan |

Tabel ini **append-only**: tidak ada fitur ubah atau hapus, sehingga audit utuh dan admin tidak dapat menghapus riwayat.

### 3.6 `lampiran`

| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | INT UNSIGNED | tidak | PK |
| permintaan_id | INT UNSIGNED | tidak | FK |
| tahap | VARCHAR(50) | tidak | Default `pengajuan`; diisi server dari status permintaan saat berkas diunggah |
| user_id | INT UNSIGNED | ya | FK; pengunggah |
| nama_file | VARCHAR(255) | tidak | Nama asli dari pengguna |
| path | VARCHAR(255) | tidak | Nama acak di `writable/uploads/lampiran/` (di luar folder publik) |
| ukuran | INT UNSIGNED | tidak | Byte |
| tipe | VARCHAR(100) | tidak | MIME |
| created_at | DATETIME | ya | |

## 4. Relasi dan aksi foreign key

| Dari (anak) | Ke (induk) | Kardinalitas | ON UPDATE | ON DELETE | Alasan |
|---|---|---|---|---|---|
| `users.perangkat_daerah_id` | `perangkat_daerah.id` | N : 0..1 | CASCADE | RESTRICT | Perangkat daerah yang masih punya pengguna tidak boleh dihapus |
| `api_tokens.user_id` | `users.id` | N : 1 | CASCADE | CASCADE | Token ikut hilang bila pengguna dihapus |
| `permintaan.perangkat_daerah_id` | `perangkat_daerah.id` | N : 1 | CASCADE | RESTRICT | Data permintaan tidak boleh yatim |
| `permintaan.pemohon_id` | `users.id` | N : 1 | CASCADE | RESTRICT | Pemohon tidak boleh dihapus selama punya permintaan |
| `permintaan.developer_id` | `users.id` | N : 0..1 | CASCADE | SET NULL | Developer dihapus, permintaan tetap ada |
| `riwayat_status.permintaan_id` | `permintaan.id` | N : 1 | CASCADE | CASCADE | Riwayat ikut terhapus bersama permintaannya |
| `riwayat_status.user_id` | `users.id` | N : 1 | CASCADE | RESTRICT | Pelaku riwayat tidak boleh hilang (audit) |
| `lampiran.permintaan_id` | `permintaan.id` | N : 1 | CASCADE | CASCADE | Lampiran ikut terhapus bersama permintaannya |
| `lampiran.user_id` | `users.id` | N : 0..1 | **SET NULL** | **CASCADE** | **Lihat Temuan 1**; maksudnya ON DELETE SET NULL |

## 5. Indeks

| Tabel | Indeks | Tujuan |
|---|---|---|
| perangkat_daerah | PK `id`; UNIQUE `kode`; `jenis` | Kode unik; filter per jenis |
| users | PK `id`; UNIQUE `username`; UNIQUE `email`; `peran`; `perangkat_daerah_id` | Login; filter per peran; relasi |
| api_tokens | PK `id`; UNIQUE `token_hash`; `user_id`; `expires_at` | Verifikasi token pada setiap request; pembersihan token kedaluwarsa |
| permintaan | PK `id`; UNIQUE `nomor`; `status`; `prioritas`; `jenis`; `judul`; `perangkat_daerah_id`; `pemohon_id`; `developer_id`; gabungan (`perangkat_daerah_id`, `status`) | Filter dan pencarian daftar; scoping operator dan developer; statistik per status |
| riwayat_status | PK `id`; gabungan (`permintaan_id`, `waktu`); `user_id` | Riwayat satu permintaan urut waktu |
| lampiran | PK `id`; `permintaan_id`; `user_id` | Lampiran per permintaan |

Catatan: indeks `judul` hanya membantu pencarian berawalan (`LIKE 'abc%'`). Untuk pencarian "mengandung" (`LIKE '%abc%'`) pada fitur pencarian tabel, MySQL tetap memindai tabel; pada skala prototipe ini tidak bermasalah.

## 6. Aturan bisnis dan penegakannya

| Aturan | Dijaga oleh |
|---|---|
| Nilai status dan prioritas hanya yang terdaftar | Tipe `ENUM` |
| `nomor`, `username`, `email`, `kode`, `token_hash` tidak boleh kembar | `UNIQUE` |
| Tidak ada permintaan tanpa perangkat daerah dan pemohon | `NOT NULL` + FK |
| Operator hanya melihat perangkat daerahnya | Query scoping `permintaan.perangkat_daerah_id` (aplikasi) |
| Developer hanya melihat tugasnya | Query scoping `permintaan.developer_id` (aplikasi) |
| Perpindahan status mengikuti tabel 3.2 tugas | `PermintaanService` (aplikasi) |
| Perubahan status dan riwayat selalu bersama | Transaksi (`transBegin` / `transCommit`) |
| Riwayat tidak dapat diubah atau dihapus | Tidak ada fitur ubah/hapus; hanya terhapus lewat `ON DELETE CASCADE` dari permintaan |
| Berkas tidak dapat diakses lewat URL | Disimpan di `writable/uploads` dan diunduh lewat controller |

## 7. Alasan desain

- **`riwayat_status` terpisah** dari `permintaan`: satu permintaan punya banyak perubahan. Hasilnya adalah jejak audit lengkap, siapa, kapan, dari status apa ke status apa.
- **`perangkat_daerah_id` disalin ke `permintaan`** (denormalisasi terkontrol): pembatasan operator cukup `WHERE perangkat_daerah_id = ?` tanpa join ke `users`, dan permintaan tetap tercatat pada perangkat daerah saat diajukan.
- **`prioritas` dan `developer_id` boleh NULL**: baru ditetapkan pada transisi ke Disetujui.
- **`api_tokens` terpisah dan menyimpan hash**: token asli hanya dikirim sekali saat login; kebocoran basis data tidak membocorkan token yang bisa dipakai.
- **Kolom `tahap` pada `lampiran`**: menandai pada tahap mana berkas diunggah (pengajuan, verifikasi, dan seterusnya) agar operator, admin, dan developer dapat melampirkan bukti di tiap tahap.

## 8. Kesesuaian dengan tugas 3.5

| Entitas minimum (tugas) | Implementasi | Atribut tambahan |
|---|---|---|
| perangkat_daerah: id, nama, kode, jenis | Sama | timestamps |
| users: id, nama, email/username, password, peran, perangkat_daerah_id | Sama | `is_active`, timestamps |
| permintaan: id, nomor, judul, jenis, deskripsi, target_tanggal, prioritas, status, perangkat_daerah_id, pemohon_id, developer_id, timestamps | Sama | `alasan_penolakan` |
| riwayat_status: id, permintaan_id, status_dari, status_ke, user_id, catatan, waktu | Sama | - |
| lampiran: id, permintaan_id, nama_file, path, ukuran, tipe | Sama | `tahap`, `user_id`, `created_at` |
| (tidak disebut) | `api_tokens` | untuk autentikasi API |

Foreign key, indeks pada kolom relasi dan kolom pencarian, migration, seeder, dan ERD semuanya terpenuhi.

## 9. Temuan dan perbaikan

### Temuan 1: aksi FK `lampiran.user_id` terbalik

Pada `2026-12-09-123501_AddTahapAndUserToLampiran.php`:

```php
$this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE', 'fk_lampiran_user');
```

Urutan argumen CodeIgniter 4 adalah `(kolom, tabel, kolom_tujuan, onUpdate, onDelete, nama)`. Jadi hasilnya `ON UPDATE SET NULL ON DELETE CASCADE`: **menghapus pengguna ikut menghapus semua lampiran yang ia unggah**, padahal kolom `user_id` dibuat boleh NULL untuk menampung `SET NULL`.

Untuk instalasi baru, ubah baris itu menjadi:

```php
$this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_lampiran_user');
```

Untuk basis data yang sudah berjalan, tambahkan migration baru (nama berkas contoh `2026-12-10-000001_FixLampiranUserForeignKey.php`):

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixLampiranUserForeignKey extends Migration
{
    public function up(): void
    {
        $this->db->query('ALTER TABLE lampiran DROP FOREIGN KEY fk_lampiran_user');
        $this->db->query(
            'ALTER TABLE lampiran ADD CONSTRAINT fk_lampiran_user
             FOREIGN KEY (user_id) REFERENCES users (id)
             ON UPDATE CASCADE ON DELETE SET NULL'
        );
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE lampiran DROP FOREIGN KEY fk_lampiran_user');
        $this->db->query(
            'ALTER TABLE lampiran ADD CONSTRAINT fk_lampiran_user
             FOREIGN KEY (user_id) REFERENCES users (id)
             ON UPDATE SET NULL ON DELETE CASCADE'
        );
    }
}
```

Cek nama constraint sebelum menjalankan: `SHOW CREATE TABLE lampiran;`. Bila nama berbeda, sesuaikan pada `DROP FOREIGN KEY`.

### Temuan 2: pembatasan nilai `tahap` hanya di aplikasi

`lampiran.tahap` bertipe `VARCHAR(50)` bebas. Karena diisi server dari status permintaan, ini aman, tetapi bila ingin dijaga oleh basis data, ubah menjadi `ENUM` yang sama dengan status.

### Temuan 3: hapus permintaan menghapus riwayatnya

`riwayat_status.permintaan_id` memakai `ON DELETE CASCADE`. Ini wajar karena operator boleh menghapus permintaannya sendiri selama berstatus Diajukan (tugas 3.1), dan riwayat milik permintaan itu ikut hilang. Pada status lain, tidak ada jalur hapus permintaan, sehingga riwayat tetap utuh. Pastikan aturan "hanya saat Diajukan" ditegakkan di server saat fitur hapus dibuat.

## 10. Lampiran: DDL referensi

Ringkasan hasil migration, untuk dibandingkan dengan basis data yang berjalan (`SHOW CREATE TABLE`).

```sql
CREATE TABLE perangkat_daerah (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(150) NOT NULL,
  kode VARCHAR(20) NOT NULL,
  jenis ENUM('dinas','badan','kecamatan') NOT NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY kode (kode),
  KEY jenis (jenis)
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  peran ENUM('admin','developer','operator') NOT NULL,
  perangkat_daerah_id INT UNSIGNED NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY username (username),
  UNIQUE KEY email (email),
  KEY peran (peran),
  KEY perangkat_daerah_id (perangkat_daerah_id),
  CONSTRAINT users_pd_fk FOREIGN KEY (perangkat_daerah_id)
    REFERENCES perangkat_daerah (id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE api_tokens (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  nama VARCHAR(100) NOT NULL DEFAULT 'mobile',
  token_hash CHAR(64) NOT NULL,
  last_used_at DATETIME NULL,
  expires_at DATETIME NOT NULL,
  created_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY token_hash (token_hash),
  KEY user_id (user_id),
  KEY expires_at (expires_at),
  CONSTRAINT api_tokens_user_fk FOREIGN KEY (user_id)
    REFERENCES users (id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE permintaan (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nomor VARCHAR(20) NOT NULL,
  judul VARCHAR(200) NOT NULL,
  jenis ENUM('aplikasi_baru','pengembangan_fitur','perbaikan_bug') NOT NULL,
  deskripsi TEXT NOT NULL,
  target_tanggal DATE NULL,
  prioritas ENUM('rendah','sedang','tinggi') NULL,
  status ENUM('diajukan','diverifikasi','ditolak','disetujui','dikerjakan','selesai')
    NOT NULL DEFAULT 'diajukan',
  alasan_penolakan TEXT NULL,
  perangkat_daerah_id INT UNSIGNED NOT NULL,
  pemohon_id INT UNSIGNED NOT NULL,
  developer_id INT UNSIGNED NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY nomor (nomor),
  KEY status (status),
  KEY prioritas (prioritas),
  KEY jenis (jenis),
  KEY judul (judul),
  KEY perangkat_daerah_id (perangkat_daerah_id),
  KEY pemohon_id (pemohon_id),
  KEY developer_id (developer_id),
  KEY perangkat_daerah_id_status (perangkat_daerah_id, status),
  CONSTRAINT permintaan_pd_fk FOREIGN KEY (perangkat_daerah_id)
    REFERENCES perangkat_daerah (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT permintaan_pemohon_fk FOREIGN KEY (pemohon_id)
    REFERENCES users (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT permintaan_developer_fk FOREIGN KEY (developer_id)
    REFERENCES users (id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE riwayat_status (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  permintaan_id INT UNSIGNED NOT NULL,
  status_dari ENUM('diajukan','diverifikasi','ditolak','disetujui','dikerjakan','selesai') NULL,
  status_ke ENUM('diajukan','diverifikasi','ditolak','disetujui','dikerjakan','selesai') NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  catatan TEXT NULL,
  waktu DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY permintaan_id_waktu (permintaan_id, waktu),
  KEY user_id (user_id),
  CONSTRAINT riwayat_permintaan_fk FOREIGN KEY (permintaan_id)
    REFERENCES permintaan (id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT riwayat_user_fk FOREIGN KEY (user_id)
    REFERENCES users (id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE lampiran (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  permintaan_id INT UNSIGNED NOT NULL,
  tahap VARCHAR(50) NOT NULL DEFAULT 'pengajuan',
  user_id INT UNSIGNED NULL,
  nama_file VARCHAR(255) NOT NULL,
  path VARCHAR(255) NOT NULL,
  ukuran INT UNSIGNED NOT NULL,
  tipe VARCHAR(100) NOT NULL,
  created_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY permintaan_id (permintaan_id),
  KEY user_id (user_id),
  CONSTRAINT lampiran_permintaan_fk FOREIGN KEY (permintaan_id)
    REFERENCES permintaan (id) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_lampiran_user FOREIGN KEY (user_id)
    REFERENCES users (id) ON UPDATE CASCADE ON DELETE SET NULL  -- bentuk yang dimaksud (lihat Temuan 1)
) ENGINE=InnoDB;
```

Nama constraint pada DDL di atas hanya ilustrasi; CodeIgniter memberi nama otomatis (mis. `permintaan_pemohon_id_foreign`).

## 11. Kueri verifikasi setelah seeding

```sql
-- Sebaran status (harus 3/2/2/3/4/4 menurut seeder)
SELECT status, COUNT(*) AS jumlah FROM permintaan GROUP BY status;

-- Setiap permintaan punya riwayat (hasil harus kosong)
SELECT p.nomor FROM permintaan p
LEFT JOIN riwayat_status r ON r.permintaan_id = p.id
WHERE r.id IS NULL;

-- Riwayat terakhir selalu sama dengan status permintaan (hasil harus kosong)
SELECT p.nomor, p.status, r.status_ke
FROM permintaan p
JOIN riwayat_status r ON r.permintaan_id = p.id
WHERE r.id = (SELECT MAX(id) FROM riwayat_status WHERE permintaan_id = p.id)
  AND r.status_ke <> p.status;

-- Permintaan disetujui ke atas wajib punya prioritas dan developer (hasil harus kosong)
SELECT nomor, status FROM permintaan
WHERE status IN ('disetujui','dikerjakan','selesai')
  AND (prioritas IS NULL OR developer_id IS NULL);

-- Kata sandi tidak tersimpan polos (semua baris harus berawalan $2y$)
SELECT username FROM users WHERE password NOT LIKE '$2y$%';

-- Aksi FK pada lampiran (periksa Temuan 1)
SELECT CONSTRAINT_NAME, UPDATE_RULE, DELETE_RULE
FROM information_schema.REFERENTIAL_CONSTRAINTS
WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'lampiran';
```
