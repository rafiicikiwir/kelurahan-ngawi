# Spesifikasi Teknis untuk AI Agent — SIKEL

Dokumen ini adalah kontrak kerja untuk AI agent yang membangun SIKEL. Simpan PRD (tab 1) sebagai docs/PRD.md dan salin bagian 1 ke AGENTS.md di root repo; agent membaca keduanya di awal setiap sesi.

## 1. Aturan Kerja Agent (salin ke AGENTS.md)

1. Sumber kebenaran adalah PRD tab 1 dan dokumen ini. Jangan menambah fitur di luar scope (Posyandu, Hunian, BPJS, KB, Import Excel, Landing page). Bila ada hal ambigu atau dua bagian PRD bertentangan, berhenti dan tulis pertanyaannya di docs/QUESTIONS.md; jangan menebak.
2. Sebelum menulis kode, cek versi yang terpasang (composer show laravel/framework filament/filament bezhansalleh/filament-shield) lalu baca dokumentasi versi itu. Jangan memakai API Filament dari ingatan: v3, v4, dan v5 berbeda.
3. Kerjakan satu fase per sesi sesuai bagian 7. Jangan mulai fase berikutnya sebelum definisi selesai (DoD) fase berjalan terpenuhi.
4. Satu fitur dianggap lengkap bila punya: migration, model, factory, policy dan permission Shield, resource atau halaman Filament, dan uji otomatis. Buat resource dengan php artisan make:filament-resource NamaModel --generate --view (jalankan migrasi lebih dulu karena --generate membaca kolom dari database; cek flag di make:filament-resource --help pada versi terpasang), lalu rapikan hasilnya sesuai PRD: validasi, label Indonesia, relasi, dan WilayahScope. Hasil --generate hanya kerangka. Tanpa stub, TODO, atau data palsu di kode produksi.
5. Logika peristiwa kependudukan, penomoran surat, dan penutupan periode kas berada di class Action/Service yang dibungkus DB::transaction, bukan di form atau resource.
6. Di akhir setiap fase jalankan: php artisan migrate:fresh --seed, php artisan test, vendor/bin/pint --test. Semuanya harus lulus; tempel ringkasan hasilnya di laporan fase.
7. Dilarang menghapus, melewati, atau melemahkan uji supaya lulus. Bila sebuah uji dianggap salah, jelaskan alasannya di laporan dan minta keputusan.
8. Jangan menulis nama permission Shield dengan tangan. Ambil dari yang dihasilkan Shield, dan simpan pemetaannya di folder tests agar uji hak akses mengikuti.
9. Semua teks antarmuka berbahasa Indonesia, tanggal d-m-Y, zona waktu Asia/Jakarta, nominal rupiah tanpa desimal di tampilan.
10. Laporan akhir fase berisi: yang dibuat, uji yang lulus, yang belum selesai, dan pertanyaan terbuka.

## 2. Setup Proyek dan Filament Shield

Perintah di bawah adalah urutan kerja, bukan salinan final; agent wajib mencocokkannya dengan dokumentasi versi terpasang.

```bash
composer create-project laravel/laravel sikel
composer require filament/filament
php artisan filament:install --panels
composer require bezhansalleh/filament-shield
composer require spatie/laravel-activitylog barryvdh/laravel-dompdf simplesoftwareio/simple-qrcode maatwebsite/excel
composer require --dev pestphp/pest pestphp/pest-plugin-laravel larastan/larastan laravel/pint
```

- Pasang Shield sesuai panduan versi yang terpasang: trait HasRoles pada model User, daftarkan plugin Shield di panel provider, lalu jalankan perintah setup dan generate permission milik Shield.
- Pastikan setiap paket kompatibel dengan versi Laravel dan Filament yang dipakai sebelum memasangnya. Bila ada yang belum kompatibel, catat di docs/QUESTIONS.md dan pilih alternatif; jangan memaksa.
- Role: super\_admin (akun teknis pengembang, melewati semua Gate), admin, lurah, rw, rt, kader. Admin dibuat sebagai role biasa dengan semua permission lewat seeder, supaya aturan tahap persetujuan surat tetap berlaku untuk Admin.
- Opsional: Laravel Boost untuk memberi agent konteks dan dokumentasi sesuai versi proyek (verifikasi dulu kompatibilitasnya).
- Struktur kode: app/Actions (RecordBirth, RecordDeath, RecordMutation, CancelEvent, SubmitSurat, DecideSurat, IssueSurat, CloseKasPeriod), app/Models/Scopes/WilayahScope, app/Policies, app/Filament/Resources, app/Filament/Widgets, tests/Feature, tests/Feature/Permissions.

Lingkungan: proyek hanya berjalan lokal, tanpa hosting. Jalankan dengan php artisan serve (atau Laragon/XAMPP) dan database lokal. Agent tidak boleh membuat konfigurasi deploy, Docker produksi, atau CI/CD. Untuk demo QR surat dari HP, hubungkan HP ke jaringan yang sama dan atur APP\_URL ke alamat IP lokal komputer.

## 3. Model Data dan ERD

Penduduk dan KK adalah pusat data; peristiwa, surat, dan kas bergantung padanya. Panah pada diagram menunjuk dari tabel anak ke tabel induk lewat foreign key.

&#91;embedded content: ERD inti · penduduk, KK, peristiwa, surat\]

Tabel anggota\_keluarga menghubungkan penduduk dan KK, dan setiap peristiwa kependudukan mengubah keduanya sekaligus.

### 3.1 Wilayah dan Pengguna

| Tabel | Kolom utama | Constraint dan catatan |
| --- | --- | --- |
| kelurahan\_profil | id, nama, kode, alamat, nama\_lurah, nip\_lurah, logo\_path | Satu baris; dipakai di kop surat dan laporan |
| rw | id, nomor, ketua\_penduduk\_id (null) | nomor unik |
| rt | id, rw\_id, nomor, ketua\_penduduk\_id (null) | Unik (rw\_id, nomor) |
| users | id, name, email, password, is\_active, rw\_id (null), rt\_id (null) | email unik; role lewat tabel spatie milik Shield; user RT mengisi rt\_id, user RW mengisi rw\_id, Kader mengisi salah satunya |
| agama, pekerjaan, pendidikan | id, nama | nama unik; dikelola Admin |

### 3.2 Kependudukan

| Tabel | Kolom utama | Constraint dan catatan |
| --- | --- | --- |
| penduduk | id, nik (char 16, null), nik\_status (terbit, belum\_terbit), nama, jenis\_kelamin (L, P), tempat\_lahir, tanggal\_lahir, agama\_id, status\_perkawinan, pendidikan\_id, pekerjaan\_id, golongan\_darah, no\_hp, email, rt\_id, status\_domisili (tetap, sementara, pindah, meninggal), tanggal\_masuk (null), is\_active, deleted\_at | nik unik (NULL boleh berulang); nik wajib 16 digit bila nik\_status = terbit; rt\_id wajib agar pembatasan wilayah bisa bekerja; anggota KK harus satu RT dengan KK-nya |
| kartu\_keluarga | id, no\_kk (char 16), status\_kk (kelurahan, luar\_kelurahan), rt\_id, alamat\_tinggal, alamat\_asal (null), is\_active, deleted\_at | no\_kk unik; alamat\_asal wajib bila luar\_kelurahan; kepala keluarga diturunkan dari anggota, tidak disimpan di kolom |
| anggota\_keluarga | id, kartu\_keluarga\_id, penduduk\_id, hubungan, tanggal\_masuk, tanggal\_keluar (null), alasan\_keluar (null), aktif\_penduduk\_id (null) | aktif\_penduduk\_id berisi penduduk\_id selama aktif dan NULL saat berakhir; unique index pada kolom ini menjamin satu penduduk hanya satu KK aktif. Tepat satu kepala keluarga aktif per KK divalidasi di Action |

### 3.3 Peristiwa Kependudukan

| Tabel | Kolom utama | Constraint dan catatan |
| --- | --- | --- |
| kelahiran | id, kartu\_keluarga\_id, penduduk\_id (unik), ayah\_id (null), ibu\_id (null), anak\_ke, nomor\_akta (null), dicatat\_oleh, dibatalkan\_pada (null), alasan\_batal (null) | penduduk\_id = bayi yang dibuat otomatis oleh Action |
| kematian | id, penduduk\_id (unik), kartu\_keluarga\_id, tanggal\_meninggal, tempat\_meninggal, penyebab, nomor\_akta (null), keterangan (null), dicatat\_oleh, dibatalkan\_pada (null), alasan\_batal (null) | Penduduk harus aktif saat dicatat |
| mutasi | id, jenis (pindah\_datang, pindah\_keluar), kartu\_keluarga\_id, tanggal\_mutasi, alamat\_lama, alamat\_baru, alasan (null), nomor\_surat\_pindah (null), dicatat\_oleh, dibatalkan\_pada (null), alasan\_batal (null) | Satu mutasi dapat mencakup banyak penduduk |
| mutasi\_penduduk | id, mutasi\_id, penduduk\_id | Tabel detail anggota yang dimutasi |

### 3.4 Administrasi Surat

| Tabel | Kolom utama | Constraint dan catatan |
| --- | --- | --- |
| jenis\_surat | id, kode, nama, level (rt, rw, kelurahan), template, field\_tambahan (json), is\_active | kode unik; template berisi placeholder data penduduk |
| surat | id, jenis\_surat\_id, level, pemohon\_id (penduduk), rt\_id, keperluan, data\_tambahan (json), status, nomor\_surat (null), tanggal\_terbit (null), verifikasi\_token (unik), dibuat\_oleh, alasan\_tolak (null), deleted\_at | nomor\_surat unik per level dan tahun, terisi hanya saat terbit; surat terbit tidak boleh diubah |
| surat\_persetujuan | id, surat\_id, tahap (rt, rw, verifikasi\_admin, lurah), user\_id, keputusan (setuju, tolak), catatan, diputuskan\_pada | Riwayat keputusan; tidak dihapus saat surat diajukan ulang |
| penomoran\_surat | level, tahun, terakhir | Dikunci dengan lockForUpdate saat menerbitkan agar nomor tidak bentrok |

### 3.5 Keuangan

&#91;embedded content: ERD keuangan · 5 tabel\]

Saldo dihitung dari transaksi valid, dan transaksi pada periode yang sudah ditutup tidak dapat diubah.

| Tabel | Kolom utama | Constraint dan catatan |
| --- | --- | --- |
| kas | id, level (rt, rw, kelurahan), rt\_id (null), rw\_id (null), nama, saldo\_awal | Tepat satu kas per RT, per RW, dan satu untuk kelurahan |
| kategori\_keuangan | id, jenis (masuk, keluar), nama | Dikelola Admin |
| transaksi\_keuangan | id, kas\_id, tanggal, jenis, kategori\_id, nominal (decimal 15,2, lebih dari 0), keterangan, bukti\_path (null), status (valid, void), alasan\_void (null), dibuat\_oleh | Tidak ada hapus; koreksi lewat void dengan alasan. Saldo dihitung dari query, bukan kolom |
| periode\_kas | id, kas\_id, tahun, bulan, ditutup\_pada (null), ditutup\_oleh (null), diverifikasi\_pada (null), diverifikasi\_oleh (null) | Unik (kas\_id, tahun, bulan) |
| activity\_log | Bawaan spatie/laravel-activitylog | Audit semua perubahan data inti |

## 4. Role, Permission Shield, dan Pembatasan Wilayah

Shield mengatur siapa boleh melakukan aksi apa, tetapi tidak mengatur baris data milik wilayah mana. Karena itu pekerjaan dibagi dua.

### 4.1 Pembagian Tugas

| Hal | Dikerjakan oleh | Catatan |
| --- | --- | --- |
| Izin lihat, buat, ubah, hapus tiap resource | Shield (permission per resource dan role) | Nama permission mengikuti versi Shield terpasang |
| Aksi khusus (setujui surat per tahap, tanda tangan, tutup periode kas, koreksi peristiwa) | Custom permission Shield + validasi di Action | Nama indikatif ada di 4.2 |
| Data wilayah mana yang boleh dilihat | WilayahScope (kode sendiri) | Shield tidak mengatur baris data |
| Urutan tahap surat dan aturan bisnis | Action/Service (kode sendiri) | Tidak bergantung pada Shield |

### 4.2 Permission Khusus (nama indikatif)

| Permission | Admin | Lurah | RW | RT | Kader |
| --- | --- | --- | --- | --- | --- |
| surat.setujui\_rt | - | - | - | Ya | - |
| surat.setujui\_rw | - | - | Ya | - | - |
| surat.verifikasi\_kelurahan | Ya | - | - | - | - |
| surat.tanda\_tangan\_lurah | - | Ya | - | - | - |
| surat.batalkan | Ya | - | - | - | - |
| kas.tutup\_periode | Ya (kas Kelurahan) | - | Ya (kas RW) | Ya (kas RT) | - |
| kas.buka\_periode | Ya | - | - | - | - |
| kas.verifikasi\_kelurahan | - | Ya | - | - | - |
| peristiwa.koreksi | Ya | - | - | - | - |

Admin adalah role biasa dengan semua permission resource, bukan super\_admin. Karena itu Admin tidak dapat melompati tahap persetujuan RT, RW, atau Lurah. Akun super\_admin hanya untuk pengembang.

### 4.3 Pembatasan Wilayah (WilayahScope)

- Global scope pada penduduk, kartu\_keluarga, kelahiran, kematian, mutasi, surat, kas, transaksi\_keuangan, dan periode\_kas.
- Aturan: role rt melihat rt\_id miliknya; role rw melihat RT yang berada di rw\_id miliknya (untuk kas, kas RW-nya); kader sesuai rt\_id atau rw\_id penugasan; admin, lurah, dan super\_admin tanpa batas.
- Berlaku di tabel dan detail Filament, dropdown relasi, widget dashboard, laporan, ekspor, dan halaman verifikasi.
- Wajib diuji: user RT 01 yang membuka URL langsung milik RT 02 mendapat 404 atau 403; dropdown KK tidak memuat KK RT 02; angka dashboard hanya milik RT 01.

### 4.4 Uji Hak Akses Berbasis Data

Satu file uji (Pest dataset) membaca matriks hak akses pada bagian 3 PRD sebagai array (role, modul, aksi) dan memastikan hasil Gate dan Policy sesuai. Perubahan matriks cukup mengubah array ini; uji lain tidak ikut berubah.

## 5. Aturan Bisnis dan Action

Setiap baris adalah satu class Action dalam satu DB::transaction. Gagal di langkah mana pun membatalkan seluruh perubahan.

### 5.1 Peristiwa Kependudukan

| Action | Efek | Ditolak bila |
| --- | --- | --- |
| RecordBirth | Membuat penduduk bayi (nik\_status terbit bila NIK diisi, selain itu belum\_terbit; status\_domisili tetap; rt\_id dari KK; tanggal\_masuk = tanggal lahir), menambahkannya ke anggota\_keluarga sebagai anak, membuat kelahiran | KK tidak aktif; tanggal lahir di masa depan; ayah atau ibu bukan anggota aktif KK; NIK bukan 16 digit atau sudah ada |
| RecordDeath | Penduduk is\_active false dan status\_domisili meninggal; keanggotaan KK ditutup (tanggal\_keluar = tanggal meninggal, alasan meninggal, aktif\_penduduk\_id NULL); KK nonaktif bila tidak ada anggota aktif; membuat kematian | Penduduk tidak aktif atau sudah punya kematian; tanggal sebelum tanggal lahir atau di masa depan; penduduk kepala keluarga, masih ada anggota aktif, dan kepala\_baru\_id tidak diberikan |
| RecordMutation (pindah\_datang) | Tiap anggota terpilih: status\_domisili tetap, tanggal\_masuk = tanggal mutasi, is\_active true; KK menjadi aktif; alamat\_lama = alamat\_asal KK; alamat\_baru = isian atau alamat\_tinggal KK; membuat mutasi dan mutasi\_penduduk | Penduduk sudah punya tanggal\_masuk; penduduk bukan anggota KK terpilih; tanggal di masa depan |
| RecordMutation (pindah\_keluar) | Tiap anggota: is\_active false, status\_domisili pindah, keanggotaan KK ditutup (alasan pindah); KK nonaktif bila tidak ada anggota aktif; alamat\_lama = alamat\_tinggal KK; membuat mutasi dan detail | Anggota tidak aktif; alamat\_baru kosong; kepala keluarga ikut pindah, masih ada anggota tersisa, dan kepala\_baru\_id tidak diberikan |
| AssignHeadOfFamily | Menjadikan anggota terpilih kepala keluarga dan menutup status kepala sebelumnya | Anggota bukan anggota aktif KK itu |
| CancelEvent | Membalik seluruh efek peristiwa (aktifkan kembali penduduk, buka kembali keanggotaan, aktifkan KK, soft delete bayi pada kelahiran), mengisi dibatalkan\_pada dan alasan | Bukan Admin; alasan kosong; ada peristiwa lebih baru pada penduduk yang sama |

### 5.2 Surat

| Action | Efek | Ditolak bila |
| --- | --- | --- |
| SubmitSurat | Membuat surat berstatus menunggu\_rt; rt\_id diambil dari pemohon | Pemohon tidak aktif; jenis surat nonaktif; pembuat di luar wilayah pemohon |
| DecideSurat | Mencatat surat\_persetujuan; setuju memajukan status sesuai alur level (6.2); tolak mengubah status menjadi ditolak dengan alasan | User bukan role tahap itu; wilayah tidak cocok; surat tidak sedang menunggu tahap tersebut |
| IssueSurat | Mengunci penomoran\_surat (lockForUpdate), menaikkan terakhir, membentuk nomor {urut 3 digit}/{kode jenis}/{kode kelurahan}/{bulan romawi}/{tahun}, mengisi tanggal\_terbit dan verifikasi\_token, status terbit | Ada tahap yang belum menyetujui |
| ResubmitSurat | Surat ditolak diperbaiki dan kembali ke menunggu\_rt; riwayat persetujuan tetap | Surat tidak berstatus ditolak |
| CancelSurat | Status dibatalkan dengan alasan; halaman QR menampilkan 'dibatalkan' | Surat belum terbit; bukan Admin |

### 5.3 Keuangan

| Action | Efek | Ditolak bila |
| --- | --- | --- |
| RecordTransaksi | Membuat transaksi valid pada kas milik wilayah user | Nominal 0 atau kurang; kategori tidak sesuai jenis; periode bulan transaksi sudah ditutup; kas bukan milik wilayah user |
| VoidTransaksi | Status void dengan alasan | Periode sudah ditutup; alasan kosong |
| CloseKasPeriod | Mengisi ditutup\_pada dan ditutup\_oleh | Bulan masih di masa depan; user bukan pemilik kas |
| ReopenKasPeriod | Mengosongkan penutupan dengan alasan, tercatat di audit | Bukan Admin; alasan kosong |
| VerifyKasPeriod | Lurah mengisi diverifikasi\_pada | Periode belum ditutup; kas bukan kas kelurahan |

### 5.4 Rumus Laporan dan Dashboard

- Saldo kas = saldo\_awal + total transaksi masuk valid − total transaksi keluar valid.
- Penduduk aktif = penduduk dengan is\_active true. Umur dihitung dari tanggal\_lahir terhadap hari ini; kelompok 0–4, 5–14, 15–24, 25–44, 45–59, 60+.
- KK aktif = kartu\_keluarga dengan is\_active true.
- Angka dashboard, laporan, dan hitungan langsung di database harus identik: semuanya memakai satu class query/service yang sama.

## 6. User Flow

### 6.1 Alur per Skenario

**Login dan akses**

1. Pengguna login; Shield memuat role dan menu hanya menampilkan resource yang diizinkan.
2. WilayahScope membatasi seluruh data ke RT atau RW pengguna.
3. Halaman awal adalah dashboard sesuai role; Kader langsung ke daftar penduduk.

**Kelahiran (RT atau Admin)**

1. Kelahiran → Buat; pilih KK (hanya KK di wilayahnya).
2. Ayah dan ibu terisi dari KK; isi data bayi, anak ke-, nomor akta (opsional), dan NIK (opsional).
3. Simpan → RecordBirth: bayi muncul di Penduduk dan di anggota KK.
4. Saat NIK terbit: buka penduduk bayi → Isi NIK.

**Kematian**

1. Kematian → Buat; pilih KK lalu anggota aktif; isi tanggal, tempat, dan penyebab.
2. Bila yang meninggal kepala keluarga dan masih ada anggota lain, pilih kepala keluarga baru.
3. Simpan → RecordDeath: penduduk nonaktif, keanggotaan KK berakhir, KK nonaktif bila tidak ada anggota aktif.
4. Bila salah input, Admin memakai Koreksi dengan alasan.

**Pindah datang**

1. Pastikan penduduk dan KK (status KK luar kelurahan) sudah didaftarkan.
2. Mutasi → Buat, jenis pindah datang; pilih KK dan anggota. Alamat lama terisi dari alamat asal KK, alamat baru dari alamat tinggal KK.
3. Simpan → tanggal masuk terisi dan status domisili menjadi tetap.

**Pindah keluar**

1. Mutasi → Buat, jenis pindah keluar; pilih KK dan satu atau lebih anggota; isi alamat tujuan.
2. Pilih kepala keluarga baru bila diperlukan.
3. Simpan → anggota nonaktif, keanggotaan KK berakhir, KK nonaktif bila tidak ada anggota aktif.
4. Opsional: buat Surat Keterangan Pindah dari data mutasi (form surat terisi otomatis).

**Keuangan**

1. RT, RW, atau Admin membuka kas milik wilayahnya dan mencatat transaksi (kategori, nominal, bukti).
2. Salah catat: void dengan alasan; transaksi tidak dihapus.
3. Akhir bulan: tutup periode; transaksi bulan itu terkunci.
4. Kas Kelurahan: Admin menutup periode, Lurah memverifikasi.
5. Laporan kas bulanan diekspor ke PDF atau Excel.

### 6.2 Alur Persetujuan Surat

&#91;embedded content: alur persetujuan surat · 3 level\]

Tahap RT diputuskan role rt di RT pemohon, tahap RW oleh role rw di RW yang menaungi RT itu, verifikasi oleh Admin, dan tanda tangan oleh Lurah. Nomor surat baru dibuat saat terbit.

## 7. Rencana Fase dan Definisi Selesai

Aplikasi berfungsi penuh bukan karena PRD-nya panjang, tetapi karena lima gerbang ini dijalankan di setiap fase: (1) fase kecil dan berurutan; (2) uji otomatis untuk setiap aturan bisnis dan hak akses; (3) data seed dan akun uji untuk setiap role; (4) UAT manual per role (bagian 10); (5) review manusia sebelum fase berikutnya. Fase dianggap selesai hanya bila definisi selesai dan semua uji wajibnya lulus.

| Fase | Isi | Definisi selesai | Uji wajib |
| --- | --- | --- | --- |
| F0 Fondasi | Install Laravel, Filament, Shield, Pest; panel; login; RW dan RT; profil kelurahan; master data; pengguna, role, dan seeder; audit log; WilayahScope; kerangka uji | Enam role dapat login dan menu sesuai role; Admin dapat CRUD RW, RT, dan pengguna; migrate:fresh --seed bersih | Matriks akses untuk modul yang sudah ada; user RT 01 tidak melihat data RT 02 |
| F1 Penduduk dan KK | Resource Penduduk dan KK, anggota, aturan KK-03 sampai KK-06, masking NIK, ekspor Excel | Semua FR PND dan KK terpenuhi | NIK 15 digit dan NIK ganda ditolak; satu KK aktif per penduduk (sampai level database); tepat satu kepala keluarga; KK nonaktif otomatis |
| F2 Peristiwa | Kelahiran, Kematian, Mutasi, CancelEvent, pemilihan kepala keluarga baru | Semua FR KLH, KMT, dan MUT terpenuhi | Skenario acceptance criteria PRD 5.3 sampai 5.5; atomik (gagal di tengah, tidak ada perubahan tersimpan); koreksi membalik efek |
| F3 Surat | Master jenis surat dan template, alur tiga level, penomoran, PDF dengan QR, halaman verifikasi publik, tombol buat surat dari peristiwa | Semua FR SRT terpenuhi; PDF dapat dicetak | Urutan tahap dan role; tolak lalu ajukan ulang; nomor unik pada dua penerbitan bersamaan; surat terbit tidak dapat diubah; QR tanpa NIK lengkap |
| F4 Keuangan | Kas per RT, RW, dan Kelurahan, kategori, transaksi, void, tutup periode, verifikasi Lurah, laporan kas | Semua FR KEU terpenuhi | Periode tutup memblokir tambah dan void; saldo benar; RT hanya melihat kas sendiri |
| F5 Laporan dan Dashboard | Laporan jumlah penduduk dan KK, ekspor PDF dan Excel, dashboard Admin, Lurah, RW, RT | Semua FR LAP dan DSB terpenuhi | Dashboard = laporan = hitungan langsung di database; per role; seed 10.000 penduduk memenuhi target performa |
| F6 Pemantapan | Audit log lengkap, README, seed demo, skrip UAT, perbaikan temuan | Checklist UAT (bagian 10) 100%; php artisan test hijau dari clone bersih | Seluruh suite |

F4 tidak bergantung pada F1 sampai F3 sehingga boleh dikerjakan paralel bila ada lebih dari satu orang. Urutan lain tidak boleh dibalik.

## 8. Data Seed dan Akun Uji

| Email | Role | Wilayah | Password |
| --- | --- | --- | --- |
| superadmin@ngawi.com | super\_admin | Semua (akun teknis) | superadmin123 |
| admin@ngawi.com | admin | Semua | admin123 |
| lurah@ngawi.com | lurah | Semua (lihat) | lurah123 |
| rw@ngawi.com | rw | RW 01 | rw123 |
| rt01@ngawi.com | rt | RW 01, RT 01 | rt123 |
| rt02@ngawi.com | rt | RW 01, RT 02 | rt123 |
| kader@ngawi.com | kader | RW 01 | kader123 |

Seeder ini hanya untuk lingkungan lokal dan pengujian, tidak boleh berjalan di produksi.

- Data demo deterministik (faker dengan seed tetap): 2 RW masing-masing 2 RT, sekitar 40 penduduk dan 12 KK dengan umur 0 sampai 80 tahun, 2 KK luar kelurahan.
- Contoh peristiwa (kelahiran, kematian, pindah datang, pindah keluar) dan surat pada setiap status.
- Kas pada tiap level dengan transaksi tiga bulan dan satu periode yang sudah ditutup.
- Angka hasil seed dicatat di folder tests sehingga angka dashboard dan laporan dapat diuji.
- LargeDatasetSeeder (10.000 penduduk) dijalankan manual untuk uji performa.

## 9. Prompt Siap Pakai untuk Agent

Prompt per fase:

```text
Baca AGENTS.md dan docs/PRD.md (tab 1 dan tab 2). Kerjakan HANYA Fase N: <nama fase>.
1. Cek versi paket terpasang dan baca dokumentasinya.
2. Tulis rencana singkat: file yang dibuat dan uji yang akan ditulis. Tunggu persetujuan saya.
3. Setelah disetujui, implementasikan semua FR fase ini sesuai PRD beserta ujinya.
4. Jalankan php artisan migrate:fresh --seed, php artisan test, vendor/bin/pint --test sampai lulus.
5. Laporkan sesuai butir 10 AGENTS.md. Jangan lanjut ke fase berikutnya.
```

Prompt review (jalankan di sesi baru setelah fase selesai):

```text
Review hasil Fase N terhadap docs/PRD.md. Jangan mengubah kode. Cari: FR yang belum atau salah diimplementasikan, aturan bisnis yang dilanggar, permission atau data wilayah yang bocor, uji yang terlalu lemah (hanya memeriksa status 200), dan kode stub atau TODO. Keluarkan temuan berurutan dari yang paling berat beserta file dan barisnya.
```

Prompt perbaikan:

```text
Uji berikut gagal: <tempel output>. Temukan akar masalah di kode produksi dan perbaiki di sana. Jangan mengubah atau menghapus uji kecuali kamu dapat menunjukkan bahwa uji itu bertentangan dengan PRD; jelaskan bila demikian.
```

## 10. Checklist UAT dan Persiapan Presentasi

Jalankan sendiri sebelum fase ditutup dan sebelum presentasi. Jangan hanya mempercayai laporan agent.

- [ ] Dari clone bersih: composer install, migrate:fresh --seed, php artisan test hijau.
- [ ] Tiap akun uji dapat login dan hanya melihat menu sesuai role.
- [ ] User RT 01 membuka URL record RT 02 langsung: ditolak.
- [ ] NIK 15 digit dan NIK ganda ditolak saat tambah penduduk.
- [ ] Kelahiran: bayi muncul di Penduduk dan di anggota KK; NIK diisi belakangan.
- [ ] Kematian satu-satunya anggota KK: penduduk dan KK nonaktif. Kematian kepala keluarga memaksa memilih kepala baru.
- [ ] Pindah keluar dua anggota sekaligus: keduanya nonaktif, anggota KK berkurang dua.
- [ ] Pindah datang: tanggal masuk terisi.
- [ ] Koreksi peristiwa oleh Admin membalik efeknya dan tercatat di audit log.
- [ ] Surat level Kelurahan melewati RT, RW, Admin, dan Lurah; PDF bernomor dengan QR; QR dipindai dan valid.
- [ ] Surat ditolak di tahap RW, diperbaiki, diajukan ulang sampai terbit.
- [ ] Surat terbit tidak dapat diubah; pembatalan oleh Admin membuat QR menampilkan dibatalkan.
- [ ] Kas RT: tambah transaksi, void, tutup periode, lalu coba tambah di periode tertutup (ditolak).
- [ ] Kas Kelurahan ditutup Admin dan diverifikasi Lurah.
- [ ] Laporan jumlah penduduk dan jumlah KK sama dengan angka dashboard; ekspor PDF dan Excel terbuka.
- [ ] Dashboard Admin, Lurah, RW, dan RT menampilkan angka sesuai wilayahnya.
- [ ] Audit log memuat semua perubahan di atas.

Persiapan presentasi PKL: kode ditulis agent, tetapi yang dinilai adalah pemahamanmu. Pastikan kamu dapat menjelaskan tanpa membaca: (1) mengapa satu peristiwa memperbarui banyak modul dalam satu transaksi; (2) pembagian tugas Shield dan WilayahScope; (3) mengapa nik boleh NULL untuk bayi dan bagaimana satu KK aktif per penduduk dijaga di database; (4) alur tiga level surat dan penomoran yang aman dari bentrok.
