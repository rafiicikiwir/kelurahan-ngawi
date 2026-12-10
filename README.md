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
- **Database** MySQL 8.x / MariaDB 10.x / PostgreSQL 15.x
- **Web Server** Apache / Nginx

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/your-org/kelurahan-ngawi.git
   cd kelurahan-ngawi
   ```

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
   ```env
   APP_NAME="SIKEL Kelurahan Ngawi"
   APP_URL=http://localhost

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kelurahan_ngawi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   ```

7. **Generate Shield permissions**
   ```bash
   php artisan shield:generate --all
   ```

8. **Jalankan server development**
   ```bash
   php artisan serve
   ```

9. **Akses aplikasi**
   - Landing page: `http://localhost:8000`
   - Admin panel: `http://localhost:8000/admin`

### Login Default

Setelah seeder:
- **Email:** `admin@kelurahan-ngawi.id`
- **Password:** `password`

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

## 🧪 Testing

```bash
# Jalankan semua test
php artisan test

# Dengan coverage (opsional)
php artisan test --coverage

# Test spesifik
php artisan test --filter=FullSystemSmokeTest
```

**Status:** ✅ 142 tests, 446 assertions — semua passing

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

3. **Test**
   ```bash
   php artisan test
   ```

4. **Format code**
   ```bash
   vendor/bin/pint
   ```

5. **Commit**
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

### Backup Database
```bash
php artisan db:backup
```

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
