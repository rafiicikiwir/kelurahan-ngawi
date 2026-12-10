# PRD — Sistem Informasi Kelurahan (SIKEL)

Aplikasi pengelolaan kependudukan dan administrasi kelurahan · Contoh implementasi: Kelurahan Ngawi · Versi 1.1 · 9 Oktober 2026 · Disusun untuk tugas akhir PKL Rekayasa Perangkat Lunak dan dirancang untuk dikerjakan AI agent (spesifikasi teknis ada di tab kedua)

## 1. Ringkasan

### 1.1 Latar Belakang

Pencatatan kependudukan di tingkat RT, RW, dan kelurahan umumnya masih terpisah-pisah (buku register, spreadsheet, berkas kertas). Akibatnya satu peristiwa, misalnya kematian atau pindah, harus dicatat berulang di banyak tempat, data mudah tidak sinkron, pembuatan surat lambat, dan laporan jumlah penduduk harus direkap manual.

### 1.2 Tujuan Produk

1. Satu sumber data penduduk dan kartu keluarga (KK) yang dipakai bersama oleh RT, RW, dan kelurahan.
2. Peristiwa kependudukan (kelahiran, kematian, pindah datang, pindah keluar) dicatat satu kali, lalu status di modul terkait berubah otomatis.
3. Administrasi surat berjenjang RT → RW → Kelurahan secara digital, bernomor otomatis, dan keasliannya dapat diverifikasi.
4. Laporan dan dashboard terisi otomatis sesuai wilayah dan peran pengguna.
5. Pencatatan kas sederhana per RT, RW, dan Kelurahan yang tertib dan dapat diaudit.
6. Hak akses dibatasi menurut peran dan wilayah sehingga data pribadi warga terlindungi.

### 1.3 Bukan Tujuan (Non-Goals) Versi 1.0

- Bukan pengganti SIAK/Dukcapil; tidak ada integrasi API Dukcapil maupun BPJS.
- Tidak mengelola APBD atau anggaran resmi kelurahan; modul keuangan hanya pembukuan kas sederhana.
- Tidak ada portal mandiri warga (warga tidak punya akun); surat diproses oleh petugas.
- Tidak memakai tanda tangan elektronik tersertifikasi (TTE); keaslian surat diverifikasi lewat QR.
- Tidak mendukung banyak kelurahan dalam satu instalasi (single-tenant).
- Tidak ada aplikasi mobile native; cukup web responsif.

Dikeluarkan dari scope karena tidak ada di papan tulis: Posyandu, Hunian dan unit, Peserta BPJS, Peserta KB, Import Excel, Landing page publik, dan peta lokasi.

Aplikasi hanya dijalankan secara lokal, tanpa hosting dan tanpa deploy produksi.

### 1.4 Indikator Keberhasilan (usulan, divalidasi dengan pembimbing)

| Indikator | Target |
| --- | --- |
| Peristiwa kematian / pindah keluar memperbarui penduduk dan KK | 1 kali input, 0 input ulang |
| Duplikasi NIK atau nomor KK | 0 (dijaga constraint database) |
| Waktu pembuatan laporan jumlah penduduk | < 10 detik untuk 10.000 penduduk |
| Surat dari pengajuan sampai terbit | < 1 hari kerja bila semua pihak menyetujui |
| Data di luar wilayah yang dapat dilihat user RT/RW | 0 (dibuktikan dengan uji otomatis) |

## 2. Keputusan, Asumsi, dan Pertanyaan Terbuka

### 2.1 Keputusan yang Sudah Dikonfirmasi

| Keputusan | Pilihan | Dampak pada PRD |
| --- | --- | --- |
| Bentuk output | PRD + ERD/alur database + user flow, untuk dikerjakan AI agent | Tab 1 = PRD produk; tab 2 = spesifikasi teknis untuk AI agent (ERD, Shield, fase kerja, uji) |
| Jenis wilayah | Kelurahan (Lurah, tanpa APBDes) | Kata 'Desa' di papan tulis dibaca 'Kelurahan'; Keuangan bukan APBDes |
| Acuan scope | Hanya yang ada di papan tulis | 10 modul papan tulis saja. Posyandu, Hunian, BPJS, KB, Import Excel, dan Landing page dikeluarkan |
| Pengelolaan role | Filament Shield | Role dan permission lewat Shield; pembatasan wilayah lewat scope data (A1, ROL-04) |

### 2.2 Asumsi Kerja (belum dikonfirmasi pembimbing)

| ID | Asumsi | Alasan |
| --- | --- | --- |
| A1 | Stack Laravel + Filament + Filament Shield (spatie/laravel-permission) dengan MySQL atau PostgreSQL; versi mengikuti yang terpasang | Mengikuti demo pembimbing (Laravel 13, Filament v5) dan permintaan memakai Shield |
| A2 | Ada role tambahan Lurah/Perangkat Kelurahan | Papan tulis punya Surat Desa dan Dashboard Desa, tetapi daftar Role tidak memuat pengesah tingkat kelurahan |
| A3 | Role Kader hanya punya akses lihat ke data penduduk, KK, peristiwa, dan laporan di wilayah penugasannya; tanpa dashboard | Kader ada di papan tulis tetapi tidak punya modul sendiri setelah Posyandu dikeluarkan (Q4) |
| A4 | Keuangan = kas masuk/keluar sederhana (iuran, kas sosial, donasi, operasional) per RT, RW, dan Kelurahan | Kelurahan tidak punya APBDes |
| A5 | Jenis surat awal: Pengantar RT, Domisili, Pengantar KTP/KK, SKTM, Usaha, Keterangan Kelahiran, Keterangan Kematian, Keterangan Pindah, Pengantar SKCK | Papan tulis hanya menyebut Surat RT/RW/Desa; daftar final dari kelurahan (Q2) |
| A6 | Satu instalasi untuk satu kelurahan | Menyederhanakan skema data |
| A7 | Struktur wilayah Kelurahan → RW → RT | Sesuai papan tulis |
| A8 | Bayi baru lahir tanpa NIK langsung dibuat sebagai record penduduk dengan status NIK 'belum terbit' | Agar bayi langsung masuk KK dan hitungan penduduk. Ini PERUBAHAN dari demo yang punya dua jalur (lihat 5.3) |
| A9 | RT boleh membuat dan mengubah penduduk, KK, dan peristiwa di wilayahnya; hapus hanya Admin | RT paling dekat dengan warga; perlu dikonfirmasi |
| A10 | Alamat tinggal disimpan di KK (jalan/blok, nomor, RT) | Modul Hunian dikeluarkan, sehingga alamat tidak lagi diambil dari data hunian |

### 2.3 Keputusan atas Pertanyaan Terbuka (dapat direvisi bila pembimbing meminta)

| ID | Pertanyaan | Keputusan (berlaku untuk implementasi) |
| --- | --- | --- |
| Q1 | Apa arti tanda centang dan tanda lain di papan tulis? | Diabaikan: semua item papan tulis dikerjakan penuh, termasuk Pindah keluar |
| Q2 | Jenis surat, template, dan format nomor | Sembilan jenis surat pada asumsi A5. Nomor: {urut 3 digit}/{kode jenis}/{kode kelurahan}/{bulan romawi}/{tahun}, urutan direset tiap tahun per level. Template memakai kop dari profil kelurahan dan dapat diubah Admin; kode jenis dan kode kelurahan juga dapat diubah Admin tanpa mengubah program |
| Q3 | Persetujuan dan sumber dana keuangan | Tanpa persetujuan per transaksi. Pemasukan: iuran warga, kas sosial, donasi, lain-lain. Pengeluaran: operasional, kegiatan, sosial, lain-lain. Periode bulanan ditutup oleh pemilik kas; laporan Kas Kelurahan diverifikasi Lurah. Kas RT dan RW tidak dikonsolidasikan ke kas kelurahan |
| Q4 | Tugas role Kader | Hanya melihat data penduduk, KK, peristiwa, dan laporan di wilayah penugasannya (RT atau RW), tanpa dashboard dan tanpa hak ubah |
| Q5 | Durasi PKL dan jumlah anggota tim | Dikeluarkan dari PRD karena tidak memengaruhi isi dokumen |
| Q6 | Penggantian kepala keluarga saat kepala meninggal atau pindah | Wajib memilih kepala baru dari anggota aktif sebelum peristiwa disimpan; bila tidak ada anggota aktif tersisa, KK otomatis nonaktif |

## 3. Pengguna dan Peran

| Peran | Siapa | Cakupan data | Tugas utama |
| --- | --- | --- | --- |
| Admin | Operator kelurahan | Semua wilayah | Kelola semua data, pengguna, role, master data, surat kelurahan, laporan |
| Lurah | Lurah atau perangkat kelurahan (asumsi A2) | Semua (lihat) | Menyetujui Surat Kelurahan, memantau dashboard, memverifikasi kas kelurahan |
| RW | Ketua RW | RW-nya | Menyetujui surat, memantau wilayah, mengelola kas RW |
| RT | Ketua RT atau pengurus | RT-nya | Input penduduk, KK, peristiwa; surat RT; kas RT |
| Kader | Kader wilayah (asumsi A3) | RT atau RW penugasan | Melihat data penduduk, KK, peristiwa, dan laporan |

Matriks hak akses. C = buat, R = lihat, U = ubah, D = hapus, A = setujui. Pembatasan wilayah berlaku untuk RT dan RW.

| Modul | Admin | Lurah | RW | RT | Kader |
| --- | --- | --- | --- | --- | --- |
| Penduduk, KK | CRUD | R | R | CRU | R |
| Kelahiran, Kematian, Mutasi | CRUD | R | R | CRU | R |
| Surat level RT | CRUD | R | R | CRUA | - |
| Surat level RW | CRUD | R | CRUA | CR | - |
| Surat level Kelurahan | CRUD + verifikasi | A | A (tahap RW) | CRA (tahap RT) | - |
| Laporan | R + ekspor semua | R + ekspor | R + ekspor RW | R + ekspor RT | R |
| Keuangan RT | R | R | R | CRU | - |
| Keuangan RW | R | R | CRU | - | - |
| Keuangan Kelurahan | CRU | R + A | - | - | - |
| Dashboard | Admin | Kelurahan | RW | RT | - |
| Wilayah, Master data, Pengguna dan Role | CRUD | - | - | - | - |

## 4. Ruang Lingkup dan Prioritas

| Prioritas | Fitur | Sumber |
| --- | --- | --- |
| Must (seluruh scope v1.0) | Fondasi (login, wilayah, audit log, master data); M01 Data Penduduk; M02 Kartu Keluarga; M03 Kelahiran; M04 Kematian; M05 Mutasi (pindah datang, pindah keluar); M06 Administrasi Surat (RT, RW, Kelurahan); M07 Laporan (jumlah penduduk, jumlah KK); M08 Role dan hak akses dengan Filament Shield; M09 Keuangan (RT, RW, Kelurahan); M10 Dashboard (Admin, RT, RW, Kelurahan) | Papan tulis |
| Won't (v1.0) | Posyandu, Hunian dan unit, Peserta BPJS, Peserta KB, Import Excel, Landing page publik, peta lokasi; semua butir di 1.3; mutasi antar-RT/RW dalam kelurahan | Keputusan scope: hanya papan tulis |

Urutan pengerjaan per fase, definisi selesai, dan uji penerimaan ada di tab kedua.

## 5. Kebutuhan Fungsional

### 5.0 Fondasi (FND)

- FND-01: Login dengan email/username dan kata sandi; logout; ganti kata sandi.
- FND-02: Akses berbasis peran (RBAC) dengan pembatasan wilayah (user RT hanya melihat rt\_id miliknya, RW hanya rw\_id miliknya). Pembatasan diterapkan di level query dan policy, bukan sekadar menyembunyikan menu.
- FND-03: Pengelolaan wilayah RW dan RT oleh Admin; setiap RT milik tepat satu RW; ketua RT/RW dikaitkan ke data penduduk.
- FND-04: Profil kelurahan (nama, kode, alamat, nama Lurah, logo/kop) yang dipakai di surat dan laporan.
- FND-05: Audit log untuk setiap buat, ubah, hapus, persetujuan, dan ekspor (pengguna, waktu, objek, nilai sebelum dan sesudah).
- FND-06: Master data (agama, pekerjaan, pendidikan, jenis surat, kategori kas) dapat dikelola Admin.
- FND-07: Penghapusan data inti bersifat soft delete.
- FND-08: Dark mode dan tampilan responsif (bawaan Filament).

### 5.1 M01 Data Penduduk

Field: NIK (16 digit numerik, unik; boleh kosong hanya bila status NIK = belum terbit), nama lengkap, jenis kelamin, tempat lahir, tanggal lahir, agama, status perkawinan, pendidikan terakhir, pekerjaan, golongan darah, no HP/email, status domisili (tetap, sementara, pindah, meninggal), tanggal masuk/terdaftar, status aktif.

- PND-01: CRUD penduduk dengan validasi NIK tepat 16 digit dan unik.
- PND-02: Daftar dengan pencarian (nama, NIK) dan filter (RT, RW, jenis kelamin, kelompok umur, status).
- PND-03: Halaman detail berisi identitas, info sistem (waktu dibuat/diubah), relasi KK (nomor KK dan hubungan), dan riwayat peristiwa.
- PND-04: Umur dihitung otomatis dari tanggal lahir.
- PND-05: Penduduk yang sudah punya relasi tidak dihapus permanen, hanya dinonaktifkan.
- PND-06: NIK dimasking pada daftar untuk selain Admin.
- PND-07: Ekspor daftar sesuai filter ke Excel.

Acceptance criteria:

- Given NIK 15 digit, when disimpan, then ditolak dengan pesan kesalahan.
- Given NIK sudah terdaftar, when disimpan, then ditolak.
- Given user RT 01, when membuka daftar penduduk, then hanya penduduk RT 01 yang tampil.

### 5.2 M02 Kartu Keluarga

Field: nomor KK (16 digit, unik), status KK (KK Kelurahan atau KK Luar Kelurahan), alamat tinggal (jalan/blok dan nomor), alamat asal (wajib bila KK Luar), RT, kepala keluarga, status aktif. Anggota: penduduk, hubungan (kepala keluarga, suami, istri, anak, menantu, cucu, orang tua, mertua, famili lain, pembantu, lainnya), tanggal masuk, tanggal keluar.

- KK-01: CRUD KK; bila KK Luar dipilih, tampil form alamat asal.
- KK-02: Kelola anggota (tambah atau keluarkan) beserta hubungannya.
- KK-03: Satu penduduk hanya boleh punya satu keanggotaan KK aktif; setiap KK aktif punya tepat satu kepala keluarga.
- KK-04: Bila kepala keluarga meninggal atau pindah sementara anggota aktif masih ada, sistem mewajibkan memilih kepala keluarga baru (tidak ada di demo; lihat Q6).
- KK-05: KK otomatis nonaktif bila tidak ada anggota aktif.
- KK-06: Detail KK menampilkan anggota, alamat, dan riwayat.

Acceptance criteria:

- Given Budi sudah aktif di KK A, when ditambahkan ke KK B, then ditolak.
- Given KK aktif, when kepala keluarga dikeluarkan tanpa pengganti, then ditolak.

### 5.3 M03 Data Kelahiran

Field: KK, ayah, ibu (default dari KK), nama bayi, jenis kelamin, tempat lahir, tanggal lahir, anak ke-, nomor akta (opsional).

- KLH-01: Input kelahiran dari KK terpilih; ayah dan ibu terisi dari KK.
- KLH-02: Sistem otomatis membuat penduduk bayi (status NIK 'belum terbit' bila belum ada NIK), menambahkannya ke KK dengan hubungan anak.
- KLH-03: Aksi 'Isi NIK' melengkapi NIK saat sudah terbit (validasi 16 digit dan unik); nama dapat dikoreksi.
- KLH-04: Validasi: tanggal lahir tidak melebihi hari ini; ayah/ibu yang diisi harus anggota KK terpilih.
- KLH-05: Dapat membuat Surat Keterangan Kelahiran dari data ini.

Catatan perubahan dari demo: demo memakai dua jalur (bayi tanpa NIK disimpan di data kelahiran saja, lalu ditautkan lewat aksi Hubungkan ke Penduduk setelah NIK ada). Transkrip demo juga tidak konsisten soal apakah bayi tanpa NIK langsung masuk KK. PRD ini memilih satu jalur agar bayi tidak hilang dari hitungan KK dan penduduk (asumsi A8). Jika pembimbing mewajibkan dua jalur seperti demo, bagian ini disesuaikan.

Acceptance criteria:

- Given KK Fikri aktif, when kelahiran 'Thomas' disimpan tanpa NIK, then muncul penduduk Thomas (NIK belum terbit) sebagai anak di KK Fikri.
- Given Thomas belum ber-NIK, when NIK 16 digit diisi, then NIK tersimpan dan status berubah menjadi terbit.

### 5.4 M04 Data Kematian

Field: KK, penduduk (aktif dan anggota KK), tanggal meninggal, tempat meninggal, penyebab, nomor akta (opsional), keterangan.

- KMT-01: Input kematian hanya untuk penduduk aktif.
- KMT-02: Efek otomatis dalam satu transaksi database: status penduduk menjadi tidak aktif/meninggal; keanggotaan KK berakhir; KK nonaktif bila tidak ada anggota aktif; pemilihan kepala keluarga baru dipicu bila perlu (KK-04).
- KMT-03: Validasi: tanggal meninggal tidak lebih awal dari tanggal lahir dan tidak melebihi hari ini; satu penduduk hanya satu catatan kematian.
- KMT-04: Koreksi/pembatalan oleh Admin dengan alasan; efek otomatis dibalik dan dicatat di audit log (tidak dibahas di demo).
- KMT-05: Dapat membuat Surat Keterangan Kematian.

Acceptance criteria:

- Given Michael aktif sebagai satu-satunya anggota KK, when kematiannya disimpan, then status penduduk Michael tidak aktif dan KK-nya tidak aktif.
- Given penyimpanan gagal di salah satu modul, then tidak ada perubahan yang tersimpan sama sekali (atomik).

### 5.5 M05 Mutasi Penduduk

Field: jenis (pindah datang atau pindah keluar), KK, anggota (satu atau banyak), tanggal mutasi, alamat lama, alamat baru, alasan, nomor surat pindah (opsional).

- MUT-01 Pindah datang: pilih KK dan anggota; alamat lama otomatis dari KK; alamat baru diisi dari alamat tinggal pada KK tujuan atau manual. Efek: status domisili menjadi tetap, tanggal masuk terisi, KK aktif.
- MUT-02 Pindah keluar: pilih KK dan satu atau lebih anggota; alamat lama otomatis dari KK; alamat baru diisi manual oleh petugas. Efek: penduduk nonaktif (status pindah), keanggotaan KK berakhir (tanggal keluar terisi); KK nonaktif bila semua anggota keluar; pemilihan kepala keluarga baru dipicu bila perlu.
- MUT-03: Validasi: anggota pindah keluar harus aktif; tanggal mutasi tidak boleh di masa depan.
- MUT-04: Koreksi/pembatalan oleh Admin dengan alasan, tercatat di audit log.
- MUT-05: Pindah keluar dapat membuat Surat Keterangan Pindah.

Acceptance criteria:

- Given KK Najamul Fikri dengan empat anggota aktif, when Fikri dan Sakila dimutasi pindah keluar ke Pedalarang, then keduanya tidak aktif, KK kehilangan dua anggota dan anggota aktifnya tinggal dua.
- Given pindah datang untuk Tania, when disimpan, then kolom tanggal masuk Tania terisi.

Catatan: pindah antar-RT/RW dalam kelurahan tidak ada di papan tulis dan di luar scope v1.0.

### 5.6 M06 Administrasi Surat

Alur persetujuan menurut level surat:

| Level | Alur | Contoh |
| --- | --- | --- |
| RT | Draft → disetujui Ketua RT → Terbit | Surat pengantar RT |
| RW | Draft → setuju RT → setuju RW → Terbit | Surat keterangan RW |
| Kelurahan | Pengajuan oleh RT → setuju RT → setuju RW → verifikasi Admin → setuju dan tanda tangan Lurah → Terbit | Domisili, SKTM, Usaha, Pengantar KTP/KK |

- SRT-01: Master jenis surat: kode, nama, level, template (dengan placeholder data penduduk), dan field tambahan (misalnya keperluan).
- SRT-02: Pembuatan surat: pilih pemohon (penduduk), jenis surat, dan keperluan; data identitas terisi otomatis dari data penduduk.
- SRT-03: Setiap tahap dapat menyetujui atau menolak dengan alasan; pembuat dapat memperbaiki dan mengajukan ulang.
- SRT-04: Nomor surat otomatis dan unik, dengan format {urut}/{kode surat}/{kode wilayah}/{bulan romawi}/{tahun}, diberikan saat terbit.
- SRT-05: Cetak PDF dengan kop kelurahan, nama pejabat, dan QR verifikasi. Surat terbit tidak dapat diubah; koreksi lewat pembatalan lalu terbit ulang.
- SRT-06: Halaman verifikasi publik lewat QR menampilkan keabsahan, jenis, nomor, tanggal, dan nama pemohon yang disamarkan, tanpa data pribadi lengkap. Karena aplikasi hanya berjalan lokal, QR hanya dapat dibuka dari perangkat di jaringan yang sama (APP\_URL diatur ke alamat IP lokal saat demo).
- SRT-07: Daftar surat dengan filter status, jenis, dan periode; penanda surat yang menunggu persetujuan pengguna.
- SRT-08: RT dan RW hanya melihat surat di wilayahnya.

Acceptance criteria:

- Given surat level Kelurahan berstatus menunggu RW, when user RT membuka persetujuan, then aksi setuju tidak tersedia (bukan gilirannya).
- Given semua tahap disetujui, then nomor surat terbit otomatis dan tidak bentrok dengan surat lain.
- Given QR dipindai, then halaman verifikasi menampilkan keabsahan tanpa NIK lengkap.

### 5.7 M07 Laporan

- LAP-01 Jumlah Penduduk: per RT, RW, dan kelurahan; per jenis kelamin; per kelompok umur (0–4, 5–14, 15–24, 25–44, 45–59, 60+); per status domisili.
- LAP-02 Jumlah KK: aktif dan nonaktif; per RT dan RW; KK Kelurahan dibanding KK Luar; rata-rata anggota per KK.
- LAP-03: Filter wilayah sesuai peran; pilihan tanggal posisi data (Should, default hari ini).
- LAP-04: Ekspor PDF dan Excel; setiap ekspor tercatat di audit log.
- LAP-05 (Should): Laporan mutasi per periode: kelahiran, kematian, pindah datang, pindah keluar.

### 5.8 M08 Role dan Hak Akses

- ROL-01: Role dibuat dan dikelola dengan Filament Shield: Admin, Lurah, RW, RT, Kader, ditambah satu akun super\_admin teknis untuk pengembang (bukan untuk operasional).
- ROL-02: Permission tiap resource dan halaman dihasilkan Shield. Permission khusus (setujui surat per tahap, verifikasi surat kelurahan, tanda tangan Lurah, verifikasi kas kelurahan, tutup atau buka periode kas, koreksi peristiwa) didaftarkan sebagai custom permission Shield.
- ROL-03: Admin membuat dan menonaktifkan pengguna, mereset kata sandi, serta menautkan pengguna ke RT atau RW (Kader ke RT atau RW penugasannya).
- ROL-04: Pembatasan wilayah RT/RW ditegakkan terpisah dari Shield lewat global scope dan policy, karena Shield mengatur izin per aksi, bukan baris data.
- ROL-05: Matriks pada bagian 3 ditegakkan dan diuji otomatis untuk setiap role.

### 5.9 M09 Keuangan (RT, RW, Kelurahan)

Setiap RT, setiap RW, dan Kelurahan masing-masing memiliki satu akun kas. Ini bukan APBDes (asumsi A4, lihat Q3).

- KEU-01: Master kategori. Pemasukan: iuran, kas sosial, donasi, lain-lain. Pengeluaran: operasional, kegiatan, sosial, lain-lain.
- KEU-02: Catat transaksi: tanggal, jenis, kategori, nominal (lebih dari 0), keterangan, bukti (JPG/PDF, opsional).
- KEU-03: Saldo awal dan saldo berjalan dihitung otomatis.
- KEU-04: Transaksi tidak dihapus; koreksi lewat pembatalan (void) dengan alasan, tercatat di audit log.
- KEU-05: Tutup periode bulanan; setelah ditutup transaksi tidak dapat diubah, hanya Admin yang dapat membuka kembali.
- KEU-06: Laporan kas bulanan dan tahunan per akun kas; ekspor PDF dan Excel.
- KEU-07: Kas Kelurahan dicatat Admin; laporan periode diverifikasi Lurah.
- KEU-08: RT dan RW hanya mengelola kas miliknya; Admin dan Lurah melihat semua kas.

Acceptance criteria:

- Given periode Oktober sudah ditutup, when user RT menambah transaksi bertanggal Oktober, then ditolak.
- Given transaksi di-void, then saldo dihitung ulang dan transaksi tetap terlihat berstatus void.

### 5.10 M10 Dashboard

| Peran | Isi dashboard |
| --- | --- |
| Admin | Total penduduk aktif, total KK aktif, kelahiran/kematian/mutasi bulan ini, surat menunggu proses, ringkasan kas, grafik kelompok umur dan jenis kelamin |
| Lurah | Statistik kelurahan (penduduk, KK, jumlah RW dan RT, rata-rata RT per RW), surat menunggu tanda tangan, ringkasan kas kelurahan, tren peristiwa bulanan |
| RW | Statistik RW dan perbandingan antar-RT, surat menunggu persetujuan RW, saldo kas RW |
| RT | Statistik RT, surat menunggu persetujuan RT, saldo kas RT |

- DSB-01: Angka dan grafik dihitung dari data terkini sesuai wilayah dan peran.
- DSB-02: Dashboard dimuat kurang dari 3 detik pada 10.000 penduduk (memakai agregasi terindeks atau cache singkat).

## 6. Kebutuhan Non-Fungsional

| Kategori | Kebutuhan |
| --- | --- |
| Keamanan | Berjalan lokal sehingga HTTPS tidak diwajibkan; kata sandi di-hash (bcrypt/argon2); pembatasan percobaan login; sesi kedaluwarsa; perlindungan CSRF, XSS, dan SQL injection bawaan framework; validasi tipe dan ukuran file unggahan |
| Privasi (UU 27/2022 tentang Pelindungan Data Pribadi) | Minimisasi data; NIK dimasking di daftar; ekspor tercatat; verifikasi surat tanpa data pribadi lengkap; masa retensi data ditentukan kelurahan. Catatan: ini rancangan teknis, bukan nasihat hukum; konfirmasi kebutuhan kepatuhan dengan pembimbing |
| Integritas data | Semua peristiwa kependudukan dalam satu transaksi database; unique index pada NIK dan nomor KK; foreign key; satu keanggotaan KK aktif per penduduk dijaga di level database dan aplikasi |
| Performa | Pagination server-side; index pada NIK, nomor KK, rt\_id, rw\_id; daftar penduduk 10.000 baris dimuat < 2 detik; laporan < 10 detik; dashboard < 3 detik |
| Ketersediaan dan backup | Tanpa hosting; backup manual dengan ekspor database sebelum dan sesudah demo, disimpan di luar folder proyek |
| Usability | Bahasa Indonesia; format tanggal dd-mm-yyyy; zona waktu Asia/Jakarta; responsif (mobile, tablet, desktop); dark mode |
| Auditabilitas | Audit log tidak dapat diubah atau dihapus lewat antarmuka |
| Kualitas | Setiap aturan bisnis dan hak akses punya uji otomatis; fase dianggap selesai hanya bila semua uji lulus (tab 2) |
| Kompatibilitas | Browser modern versi terbaru (Chrome, Edge, Firefox, Safari) |

## 7. Arsitektur dan Tech Stack

| Lapisan | Pilihan | Catatan |
| --- | --- | --- |
| Backend | Laravel (versi stabil terbaru; demo memakai Laravel 13) | Mengikuti demo pembimbing (asumsi A1) |
| Antarmuka admin | Filament (demo memakai v5) | Satu panel dengan navigasi per peran |
| Role dan permission | Filament Shield (bezhansalleh/filament-shield) di atas spatie/laravel-permission | Versi Shield harus kompatibel dengan versi Filament terpasang |
| Database | MySQL 8 atau PostgreSQL | Relasional, foreign key, transaksi |
| Audit | spatie/laravel-activitylog | Nilai sebelum dan sesudah |
| PDF dan QR | DomPDF atau Snappy; simple-qrcode | Surat dan laporan |
| Excel | Laravel Excel atau fitur export Filament | Ekspor laporan |
| Grafik | Widget chart Filament | Dashboard |
| Antrian | Queue driver database | Ekspor besar |
| Pengujian | Pest + helper pengujian Filament (Livewire) | Uji aturan bisnis dan hak akses |
| Deploy | Hanya lokal: PHP sesuai versi Laravel dan database lokal, dijalankan dengan php artisan serve atau Laragon/XAMPP | Tanpa hosting |

Prinsip desain:

- Logika peristiwa kependudukan ditempatkan di class Action/Service, satu per peristiwa (RecordBirth, RecordDeath, RecordMutation), dibungkus DB::transaction, dan dipanggil dari Filament. Logika tidak diletakkan di form.
- Pembatasan wilayah memakai global scope dan policy sehingga berlaku di semua query, laporan, dan ekspor.
- Status penduduk dan KK diubah oleh Action peristiwa, bukan diedit manual, agar tidak terjadi data yang bertentangan.
