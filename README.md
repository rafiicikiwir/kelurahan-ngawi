# SIKEL - Sistem Informasi Kelurahan Ngawi

[![Laravel](https://img.shields.io/badge/Laravel-13.x-red.svg)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5.x-orange.svg)](https://filamentphp.com)
[![PHP](https://img.shields.io/badge/PHP-8.4+-blue.svg)](https://php.net)

Sistem administrasi kependudukan, layanan surat, dan keuangan kelurahan berbasis web untuk Kelurahan Ngawi, Kabupaten Ngawi, Jawa Timur.

---

## 📋 Fitur Utama

### Kependudukan
- **Data Penduduk** — NIK 16 digit, identitas lengkap, status domisili
- **Kartu Keluarga** — Nomor KK, anggota keluarga, hubungan keluarga (SHDK)
- **Kelahiran** — Pencatatan kelahiran dengan auto-add ke KK
- **Kematian** — Pencatatan kematian dengan penutupan anggota KK
- **Mutasi** — Pindah datang & pindah keluar dengan alamat lama/baru

### Layanan Surat
- **Pengajuan Surat** — Surat keterangan, domisili, kelahiran, dan lainnya
- **Penerbitan & Penomoran** — Auto-generate nomor surat resmi
- **Verifikasi QR Code** — Validasi keaslian surat via web publik
- **Export PDF** — Cetak surat dengan kop resmi kelurahan

### Keuangan
- **Transaksi Keuangan** — Pemasukan dan pengeluaran kelurahan
- **Kategori Keuangan** — Pengelompokan transaksi
- **Kas** — Saldo dan riwayat kas kelurahan

### Laporan & Statistik
- **Dashboard interaktif** — Widget statistik penduduk, KK, kelahiran, kematian, mutasi
- **Laporan Penduduk** — Per jenis kelamin, kelompok umur, status domisili
- **Laporan KK** — Per jenis KK, status, rata-rata anggota
- **Filter wilayah** — RT/RW untuk laporan tersegmentasi
- **Export PDF** — Laporan cetak dengan kop resmi

### Pengaturan & Akses
- **Role-based access** — Super Admin, Admin, Lurah, RW, RT, Kader
- **Profil Kelurahan** — Data kelurahan, logo, alamat
- **Master Data** — Agama, pendidikan, pekerjaan, jenis surat

---

## 🚀 Instalasi

### Persyaratan Sistem

- **PHP** >= 8.4
- **Composer** >= 2.x
- **Node.js** >= 20.x & npm
- **Database** MySQL 8.x / MariaDB 10.x (atau SQLite untuk sekadar mencoba)
- **Web Server** Apache / Nginx

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/rafiicikiwir/kelurahan-ngawi.git
   cd kelurahan-ngawi
   ```

   Repository masih **private**. Untuk bisa clone, minta pemilik menambahkanmu lewat **Settings → Collaborators** (role minimal **Read**) lalu terima undangan di email/notifikasi GitHub. Tanpa itu, clone akan gagal di autentikasi.

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan `.env`**

   Paling cepat pakai SQLite (bawaan `.env.example`):

   ```bash
   php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
   ```

   Atau pakai MySQL:

   ```env
   APP_NAME="SIKEL Kelurahan Ngawi"
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kelurahan_ngawi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Kalau memakai MySQL, buat dulu database `kelurahan_ngawi` (misal lewat Laragon/phpMyAdmin). Kalau SQLite, pastikan baris `DB_CONNECTION=sqlite` di `.env` dan baris `DB_DATABASE`/`DB_HOST` MySQL dihapus atau dikomentari.

5. **Jalankan migrasi & seeder**

   ```bash
   php artisan migrate --seed
   ```

   Seeder sekaligus membuat peran, izin, profil kelurahan, dan akun default, jadi `shield:generate` tidak perlu dijalankan.

6. **Buat symlink storage** (wajib agar file upload seperti bukti kas dan logo tampil)

   ```bash
   php artisan storage:link
   ```

7. **Build frontend assets**

   ```bash
   npm run build
   ```

8. **Jalankan server development**

   ```bash
   php artisan serve
   ```

9. **Akses aplikasi**
   - Landing page: `http://localhost:8000`
   - Admin panel: `http://localhost:8000/admin`

### Login Default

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

⚠️ **Segera ubah password default di production!**

---

## 📊 Struktur Data

### Wilayah
- **RW** → RT → Kartu Keluarga → Anggota Keluarga

### Penduduk
- NIK 16 digit (validasi Dukcapil)
- Status domisili: Tetap / Sementara / Pindah / Meninggal
- Relasi ke KK via `anggota_keluarga` (M:M pivot)

### Surat
- Jenis surat dengan template & field tambahan JSON
- Penomoran otomatis per tahun
- QR code untuk verifikasi publik (`/verifikasi-surat/{token}`)

---

## 🎨 Styling & UI

- **Framework:** Tailwind CSS 4.x via Vite
- **Admin Panel:** Filament v5 (TALL stack: Tailwind + Alpine.js + Laravel + Livewire)
- **Icons:** Heroicons
- **Font:** Inter (Google Fonts via Bunny CDN)
- **Charts:** Chart.js via Filament widgets

Custom styling: `resources/views/filament/panel-styles.blade.php`

---

## 📝 Workflow Development

1. **Buat fitur baru** (contoh: Data Bansos)
   ```bash
   php artisan make:filament-resource Bansos --generate
   ```

2. **Sesuaikan schema** di `app/Filament/Resources/Bansos/Schemas/`

3. **Format code**
   ```bash
   vendor/bin/pint
   ```

4. **Commit**
   ```bash
   git add .
   git commit -m "feat: tambah resource Bansos"
   ```

---

## 🛡️ Security

- ✅ NIK & No KK masked di view publik (verifikasi surat)
- ✅ CSRF protection
- ✅ Rate limiting di routes
- ✅ Role-based authorization (Spatie Laravel Permission + Filament Shield)
- ✅ Data pribadi sebagian disamarkan (UU 27/2022 Pelindungan Data Pribadi)

---

## 🔧 Maintenance

### Clear Cache
```bash
php artisan optimize:clear
```

### Update Dependencies
```bash
composer update
npm update
npm run build
```

---

## 📚 Dokumentasi Tambahan

- **Filament Docs:** https://filamentphp.com/docs
- **Laravel Docs:** https://laravel.com/docs
- **Spatie Permission:** https://spatie.be/docs/laravel-permission

---

## 🤝 Kontribusi

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/nama-fitur`)
3. Commit (`git commit -m 'feat: deskripsi fitur'`)
4. Push (`git push origin feature/nama-fitur`)
5. Buat Pull Request

---

## 📄 Lisensi

Proprietary — © 2026 Kelurahan Ngawi. All rights reserved.

---

## 👥 Tim Pengembang

**Kelurahan Ngawi**  
Kecamatan Ngawi, Kabupaten Ngawi, Jawa Timur

**Support:** sikel@kelurahan-ngawi.id
