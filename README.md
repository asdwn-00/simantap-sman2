# SIMANTAP

**Sistem Informasi Manajemen Aset dan Inventaris Terpadu** adalah aplikasi web untuk mencatat dan menangani laporan kerusakan sarana dan prasarana sekolah. Aplikasi ini dibangun dengan Laravel dan MySQL, lalu dilengkapi dashboard analitik yang membaca data warehouse.

Studi kasusnya adalah SMA Negeri 2 Surabaya. Seluruh data di repositori ini adalah data uji (skenario hipotesis), bukan data asli sekolah.

## Daftar Isi

1. [Latar Belakang](#1-latar-belakang)
2. [Peran dan Alur Kerja](#2-peran-dan-alur-kerja)
3. [Fitur](#3-fitur)
4. [Teknologi](#4-teknologi)
5. [Struktur Folder](#5-struktur-folder)
6. [Instalasi](#6-instalasi)
7. [Dashboard dan Data Warehouse](#7-dashboard-dan-data-warehouse)
8. [Pengujian](#8-pengujian)
9. [Catatan dan Kendala Umum](#9-catatan-dan-kendala-umum)

## 1. Latar Belakang

SIMANTAP berangkat dari beberapa masalah yang sering muncul dalam pengelolaan fasilitas sekolah.

- Laporan kerusakan perlu dicatat di satu tempat agar tidak tercecer atau terlewat.
- Koordinator perlu tahu laporan mana yang belum diperiksa dan petugas mana yang sedang bekerja.
- Pelapor perlu mengikuti perkembangan laporannya, termasuk saat ada kendala.
- Setiap barang perlu tercatat beserta lokasinya agar laporan merujuk ke barang yang tepat.
- Pimpinan perlu ringkasan yang mudah dibaca, misalnya barang yang sering rusak, lama penyelesaian, dan biaya perbaikan.

## 2. Peran dan Alur Kerja

Aplikasi ini memiliki tiga peran pengguna dengan tugas yang berbeda, seperti terlihat pada tabel berikut.

| Peran | Tugas utama |
|---|---|
| PJ Laboratorium | Melaporkan kerusakan di laboratorium, memantau laporan, dan mengonfirmasi hasil penanganan atas laporannya. |
| Petugas Sarpras | Melaporkan kerusakan, memeriksa barang sesuai penugasan, mengajukan dana bila perlu, dan mencatat hasil pekerjaan. |
| Koordinator Sarpras | Membagi tugas, meninjau rekomendasi, menetapkan prioritas, memutuskan pengajuan dana, menutup laporan, dan membuka dashboard analitik. |

Setiap laporan melewati urutan tahap yang sama, yaitu sebagai berikut.

**Laporan dibuat → Pemeriksaan → Persetujuan rencana → Penanganan → Konfirmasi pelapor → Penutupan laporan**

Jika penanganan membutuhkan biaya, petugas mengajukan dana sebelum pekerjaan dimulai. Jika hasilnya masih bermasalah, laporan kembali ke tahap pemeriksaan ulang.

## 3. Fitur

Halaman utama aplikasi dan siapa saja yang dapat membukanya dirangkum pada tabel berikut.

| Halaman | Alamat | Akses | Isi |
|---|---|---|---|
| Transparansi | `/` | Publik, tanpa login | Daftar laporan dan perkembangannya |
| Overview | `/overview` | Semua peran | Beranda ringkas sesuai peran pengguna |
| Laporan | `/laporan` | Semua peran | PJ Lab dan Petugas membuat laporan, Koordinator meninjau dan menutupnya |
| Penugasan | `/penugasan` | Semua peran | Koordinator membagi tugas, Petugas mencatat pemeriksaan dan pelaksanaan, PJ Lab memantau ruangannya |
| Pengajuan Dana | `/pengajuan-dana` | Semua peran | Petugas mengajukan dan merevisi, Koordinator memutuskan, PJ Lab memantau ruangannya |
| Inventaris | `/inventaris` | Semua peran | Daftar barang per ruangan, Petugas dan Koordinator dapat menambah barang |
| Dashboard | `/dashboard` | Koordinator saja | Analisis OLAP dari data warehouse |

## 4. Teknologi

Perangkat lunak dan library yang dipakai proyek ini tercantum pada tabel berikut.

| Komponen | Versi | Kegunaan |
|---|---|---|
| PHP | 8.2 atau lebih baru | Menjalankan Laravel |
| Laravel | 12 | Kerangka utama aplikasi web |
| Composer | 2.x | Memasang library PHP |
| MySQL | 8.0.16 atau lebih baru | Database aplikasi dan data warehouse |
| Tailwind CSS | CDN | Tampilan halaman |
| Chart.js | 4.4.1 (CDN) | Grafik pada dashboard |
| Google Fonts (Poppins) | CDN | Huruf halaman |
| PHPUnit | 11 | Pengujian otomatis |
| Pentaho Data Integration | 9.x | Proses ETL ke data warehouse (opsional) |

MySQL minimal versi 8.0.16 diperlukan karena skema memakai `CHECK` constraint, yang baru benar-benar ditegakkan mulai versi tersebut. Di Windows, PHP dan MySQL paling mudah dijalankan lewat [Laragon](https://laragon.org/).

## 5. Struktur Folder

Folder yang paling sering dibuka saat mempelajari atau mengubah proyek ini adalah sebagai berikut.

```text
app/
  Http/Controllers/        logika setiap halaman (Laporan, Penugasan, Dana, dan lainnya)
  Http/Middleware/         pemeriksaan login dan peran
  Models/                  model tabel database
config/database.php        koneksi database aplikasi (mysql) dan data warehouse (olap)
database/
  migrations/              migration yang menjalankan schema/simantap.sql
  schema/simantap.sql      struktur 8 tabel aplikasi
  schema/dummy.sql         data uji (akun, ruangan, barang, laporan)
  seeders/                 seeder yang mengimpor dummy.sql
resources/views/           tampilan Blade, termasuk rekapitulasi/ untuk dashboard
routes/web.php             daftar alamat halaman
tests/                     pengujian otomatis
```

## 6. Instalasi

Langkah berikut ditulis untuk Windows dengan PowerShell, tetapi dapat dipakai juga di macOS atau Linux dengan sedikit penyesuaian. Semua perintah dijalankan dari folder yang berisi file `artisan`.

**1. Ambil kode dan pasang library PHP**

Perintah pertama mengunduh kode, dan perintah terakhir memasang library Laravel ke folder `vendor`.

```powershell
git clone https://github.com/asdwn-00/simantap-sman2.git
cd simantap-sman2
composer install
```

**2. Siapkan file konfigurasi**

Salin `.env.example` menjadi `.env`, lalu buat kunci aplikasi. Di macOS atau Linux, ganti `Copy-Item` dengan `cp`.

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

**3. Buat database kosong**

Nyalakan MySQL, lalu buat database untuk aplikasi lewat HeidiSQL, phpMyAdmin, atau terminal MySQL dengan perintah berikut.

```sql
CREATE DATABASE simantap_dev_v2
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Nama database boleh diganti, asalkan sama dengan `DB_DATABASE` di `.env`. Bagian `.env` yang perlu disesuaikan dengan MySQL di komputer kamu adalah sebagai berikut.

```dotenv
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simantap_dev_v2
DB_USERNAME=root
DB_PASSWORD=
DB_OLAP_DATABASE=dw_simantap_olap
```

`DB_PASSWORD` boleh kosong jika akun MySQL memang tidak memakai password. `DB_OLAP_DATABASE` hanya dipakai oleh halaman Dashboard. File `.env` berisi pengaturan lokal, jadi jangan diunggah ke GitHub.

**4. Buat tabel dan isi data uji**

Perintah berikut membuat 8 tabel aplikasi dan mengisinya dengan data uji. Cukup dijalankan sekali pada database yang masih kosong.

```powershell
php artisan config:clear
php artisan migrate --seed
```

Seeder sengaja menolak berjalan jika tabel `pengguna` sudah berisi, agar data yang ada tidak tertimpa.

**5. Jalankan aplikasi**

```powershell
php artisan serve
```

Buka <http://127.0.0.1:8000> di browser dan biarkan terminal tetap berjalan. Halaman pertama adalah Transparansi, dan tombol Login ada di bagian atas.

**6. Masuk dengan akun uji**

Data uji menyediakan enam akun berikut. Semuanya memakai password `SimantapDev123!`.

| Peran | Email |
|---|---|
| PJ Laboratorium Kimia | `pj.kimia@example.test` |
| PJ Laboratorium Fisika | `pj.fisika@example.test` |
| PJ Laboratorium Biologi | `pj.biologi@example.test` |
| Petugas Sarpras A | `petugas.a@example.test` |
| Petugas Sarpras B | `petugas.b@example.test` |
| Koordinator Sarpras | `koordinator@example.test` |

Akun dan password ini hanya untuk pengujian lokal. Jangan dipakai di server yang dapat diakses publik.

Setelah instalasi pertama, aplikasi cukup dibuka dengan menyalakan MySQL lalu menjalankan `php artisan serve`. Langkah 1 sampai 4 tidak perlu diulang.

## 7. Dashboard dan Data Warehouse

Halaman Dashboard tidak membaca database aplikasi. Halaman ini membaca database terpisah bernama `dw_simantap_olap` melalui koneksi `olap` di `config/database.php`. Karena itu, laporan baru yang dibuat di aplikasi tidak langsung muncul di Dashboard sebelum proses ETL dijalankan ulang.

Data warehouse memakai skema fact constellation dengan 3 tabel fakta dan 5 dimensi, seperti dirangkum pada tabel berikut.

| Tabel | Isi |
|---|---|
| `dim_waktu` | Tanggal, minggu, bulan, semester, dan tahun ajaran |
| `dim_barang` | Nomor inventaris, kategori, dan nama barang |
| `dim_status_laporan` | Status laporan dan prioritas |
| `dim_status_pengajuan` | Status pengajuan dana |
| `dim_status_tindakan` | Status tindakan dan hasil konfirmasi |
| `fakta_laporan` | Satu baris per laporan, berisi jumlah laporan dan lama penyelesaian |
| `fakta_pengajuan_dana` | Satu baris per versi pengajuan, berisi estimasi dan biaya disetujui |
| `fakta_tindak_lanjut` | Satu baris per penugasan, berisi jumlah tindakan dan penanda masih bermasalah |

Dashboard menjawab empat pertanyaan utama berikut.

| Kode | Pertanyaan |
|---|---|
| S1 | Barang mana yang dilaporkan rusak lebih dari sekali? |
| S2 | Berapa rata-rata lama penyelesaian laporan untuk setiap prioritas? |
| S3 | Berapa total biaya perbaikan yang disetujui per semester dan tahun ajaran? |
| S4 | Berapa persen tindak lanjut yang hasilnya masih bermasalah? |

Data warehouse diisi lewat transformation Pentaho Data Integration (Spoon) dari database sumber `dw_simantap`. Dump kedua database dan file `.ktr` tidak disertakan di repositori ini. Jika kamu memilikinya, impor dulu dump `dw_simantap_olap` ke MySQL, lalu buka Dashboard dengan akun Koordinator.

Saat `APP_ENV=local`, alamat `/olap-test` dapat dipakai untuk memeriksa koneksi ke data warehouse. Alamat ini menampilkan jumlah baris setiap tabel dalam format JSON.

## 8. Pengujian

Pengujian otomatis memakai database terpisah bernama `simantap_test`, sesuai pengaturan di `phpunit.xml`. Buat dulu database tersebut, lalu jalankan perintah berikut.

```powershell
php artisan test
```

Beberapa pengujian mengosongkan dan mengisi ulang database, jadi jangan arahkan `simantap_test` ke database yang datanya ingin disimpan.

## 9. Catatan dan Kendala Umum

- Halaman membutuhkan internet untuk memuat Tailwind CSS, Chart.js, dan Google Fonts.
- Jika muncul error koneksi database, periksa lagi isi `.env`, lalu jalankan `php artisan config:clear`.
- Jika memakai MariaDB (misalnya XAMPP), dump data warehouse yang dibuat di MySQL 8 memakai collation `utf8mb4_0900_ai_ci` yang tidak dikenal MariaDB. Ganti semua tulisan itu menjadi `utf8mb4_unicode_ci` sebelum diimpor.
- Jangan menjalankan `php artisan migrate:fresh` pada database yang masih dipakai, karena seluruh tabel akan dihapus dan dibuat ulang.
- Setiap komputer memakai database lokalnya sendiri, jadi perubahan data tidak tersinkron antarkomputer.

## Tentang Proyek Ini

SIMANTAP dikembangkan oleh Kelompok D sebagai proyek mata kuliah Basis Data, mencakup basis data operasional, data warehouse, ETL, dan dashboard OLAP.
