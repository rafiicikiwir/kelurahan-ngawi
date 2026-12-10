# SIKEL — Sistem Informasi Kelurahan Ngawi

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5.x-FDAE4B)](https://filamentphp.com)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?logo=php&logoColor=white)](https://php.net)
[![Pest](https://img.shields.io/badge/Pest-5.x-22C55E)](https://pestphp.com)

Aplikasi web administrasi kelurahan untuk Kelurahan Ngawi, Kecamatan Ngawi, Kabupaten Ngawi, Jawa Timur. Menangani pendataan kependudukan, pelayanan surat, pembukuan keuangan, dan pelaporan dalam satu panel admin.

| Halaman | URL |
| --- | --- |
| Landing page & cek status surat | `/` · `/cek-surat/{token}` |
| Pengajuan surat oleh warga | `/layanan-surat` |
| Verifikasi keaslian surat (QR) | `/verifikasi-surat/{token}` |
| Panel admin | `/admin` |

## Fitur

### Kependudukan
- Data penduduk dengan validasi NIK 16 digit dan status domisili
- Kartu keluarga beserta anggota dan hubungan dalam keluarga (SHDK)
- Pencatatan kelahiran, kematian, dan mutasi (pindah datang/keluar)
- Pembatasan data per wilayah (RW/RT) sesuai penugasan pengguna

### Pelayanan Surat
- Pengajuan surat dari sisi warga melalui halaman publik maupun API
- Penerbitan, persetujuan, dan penomoran surat otomatis per tahun
- Template surat dengan field tambahan per jenis surat
- Verifikasi keaslian surat lewat QR code dan token publik
- Cetak surat ke PDF dengan kop resmi kelurahan

#### API pengajuan surat (publik)

| Metode | Endpoint | Fungsi |
| --- | --- | --- |
| `POST` | `/api/warga/cek-nik` | Validasi NIK sebelum pengajuan |
| `GET` | `/api/warga/jenis-surat` | Daftar jenis surat yang tersedia |
| `GET` | `/api/warga/jenis-surat/{id}/fields` | Field tambahan yang wajib diisi |
| `POST` | `/api/warga/surat` | Kirim pengajuan surat |
| `GET` | `/api/warga/surat/{token}/status` | Cek status pengajuan |
| `GET` | `/api/warga/surat/{token}/pdf` | Unduh surat yang sudah terbit |
| `GET` | `/api/warga/verifikasi/{token}` | Verifikasi keaslian surat |

### Keuangan
- Pencatatan transaksi pemasukan dan pengeluaran
- Kategori transaksi dan pengelolaan kas beserta saldo
- Laporan kas yang dapat dicetak

### Laporan
- Dashboard berbeda per peran (admin, lurah, RW, RT, kader) dengan grafik penduduk per jenis kelamin, kelompok umur, dan RT
- Laporan penduduk dan kartu keluarga dengan filter wilayah
- Halaman laporan siap cetak dan ekspor CSV

### Pengaturan & Hak Akses
- Peran pengguna: Super Admin, Admin, Lurah, Kepala RW, Kepala RT, Kader
- Profil kelurahan (nama, alamat, logo)
- Master data: agama, pendidikan, pekerjaan, jenis surat, RW, dan RT
- Audit trail otomatis untuk operasi tambah, ubah, hapus, dan pulihkan data inti

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Framework | Laravel 13 · PHP 8.4 |
| Panel admin | Filament 5 (Livewire + Alpine.js) |
| Styling & build | Tailwind CSS 4 · Vite 8 |
| Otorisasi | spatie/laravel-permission via Filament Shield 4 |
| PDF & QR | barryvdh/laravel-dompdf 3 · simplesoftwareio/simple-qrcode |
| Pengujian | Pest 5 |
| Formatter | Laravel Pint |

## Persyaratan

- PHP 8.4 dengan ekstensi `mbstring`, `gd`, `zip`, dan `pdo`
- Composer 2
- Node.js 20+ dan npm
- Database: MySQL 8 / MariaDB 10.6 / SQLite

## Instalasi

```bash
git clone https://github.com/rafiicikiwir/kelurahan-ngawi.git
cd kelurahan-ngawi

composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`. Konfigurasi bawaan memakai SQLite:

```env
APP_NAME="SIKEL Kelurahan Ngawi"
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# atau MySQL:
# DB_CONNECTION=mysql
# DB_DATABASE=kelurahan_ngawi
# DB_USERNAME=root
# DB_PASSWORD=
```

Jika memakai SQLite, buat file databasenya lebih dulu:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Lanjutkan dengan migrasi, seeder, dan build aset:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Seeder `DatabaseSeeder` sekaligus mendaftarkan peran dan izin (Filament Shield), sehingga `shield:generate` tidak perlu dijalankan.

### Menjalankan

```bash
php artisan serve
```

Atau jalankan server, queue listener, log, dan Vite sekaligus:

```bash
composer dev
```

### Akun Default

Dibuat oleh `DatabaseSeeder` untuk keperluan pengembangan:

| Peran | Email | Password |
| --- | --- | --- |
| Super Admin | `superadmin@ngawi.com` | `superadmin123` |
| Admin | `admin@ngawi.com` | `admin123` |
| Lurah | `lurah@ngawi.com` | `lurah123` |
| Kepala RW 01 | `rw@ngawi.com` | `rw123` |
| Kepala RT 01 | `rt01@ngawi.com` | `rt123` |
| Kepala RT 02 | `rt02@ngawi.com` | `rt123` |
| Kader RW 01 | `kader@ngawi.com` | `kader123` |

> Kredensial ini hanya untuk lingkungan pengembangan. Ganti seluruh password dan nonaktifkan akun yang tidak dipakai sebelum aplikasi diakses publik.

## Struktur Proyek

```
app/
├── Actions/            # Logika domain (terbitkan surat, catat kelahiran, tutup kas, dst.)
├── Filament/
│   ├── Resources/      # Resource per modul: kependudukan, keuangan, layanan surat, pengaturan
│   ├── Pages/          # Halaman panel: dashboard, laporan
│   └── Widgets/        # Widget statistik dashboard
├── Http/Controllers/   # Controller frontend publik dan API warga
├── Models/             # Model Eloquent
├── Observers/          # Pencatatan audit trail
├── Policies/           # Otorisasi per model
└── Support/            # Helper dan registrasi Shield
docs/                   # PRD dan spesifikasi sistem
resources/views/        # Blade untuk halaman publik, PDF, dan panel
tests/                  # Pengujian Pest
```

## Pengujian

```bash
php artisan test --compact          # seluruh suite
php artisan test --filter=SuratAksesTest
```

Seluruh pengujian berjalan pada SQLite in-memory (`phpunit.xml`), jadi tidak memerlukan database terpisah.

## Konvensi Pengembangan

- Buat resource baru dengan `php artisan make:filament-resource Nama --generate`, lalu rapikan schema di `app/Filament/Resources/<Nama>/Schemas/`.
- Setiap perubahan perilaku disertai pengujian Pest.
- Format kode PHP sebelum commit:

  ```bash
  vendor/bin/pint --dirty
  ```

- Pesan commit memakai prefiks (`feat:`, `fix:`, `refactor:`, `test:`, `docs:`).

## Lisensi

Proprietary — © 2026 Kelurahan Ngawi. Seluruh hak dilindungi. Kode tidak untuk didistribusikan ulang tanpa izin.

---

**Kelurahan Ngawi** — Kecamatan Ngawi, Kabupaten Ngawi, Jawa Timur
Kontak: sikel@kelurahan-ngawi.id
