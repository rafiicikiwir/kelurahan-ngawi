# Penguatan Hak Akses Enam Role Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Menegakkan matriks izin enam role di semua permukaan server (resource, action, URL langsung, ekspor) dengan isolasi wilayah RT/RW yang fail-closed, tanpa mengurangi fitur dan tanpa merusak alur surat/API publik.

**Architecture:** Satu matriks allowlist di `ShieldRegistrar` menjadi sumber izin; policy hanya menerjemahkan permission + cakupan wilayah; setiap action domain memeriksa ulang permission dan wilayah dirinya sendiri (tombol hanya kosmetik). `WilayahScope` tetap membatasi baca, `AksesWilayah` diperluas menjadi helper cakupan yang dipakai bersama oleh action, policy, dan tabel. Route non-Filament memakai `auth` + middleware akun aktif + otorisasi eksplisit.

**Tech Stack:** PHP 8.4, Laravel 12, Filament 4, bezhanSalleh/filament-shield, spatie/laravel-permission, Pest.

**Spec:** Keputusan desain yang disetujui pengguna pada percakapan ini (Pendekatan 1: perkuat sistem yang ada; matriks izin konsisten; pemeriksaan wilayah server-side; fail-closed; regression test menyeluruh).

## Global Constraints

- Role tetap persis: `super_admin`, `admin`, `lurah`, `rw`, `rt`, `kader`. Tidak ada role baru, tidak ada fitur yang dihapus.
- Super Admin: akses penuh (Gate `before` Shield sudah aktif). Admin: operasional/verifikasi, **tanpa** `User`/`Role`. Lurah: baca semua data operasional + `surat.tanda_tangan_lurah` + `kas.verifikasi_kelurahan`, tanpa tulis. RW/RT: hanya wilayah sendiri. Kader: baca `Penduduk`/`KartuKeluarga` + laporan.
- Akun tanpa wilayah pada role wilayah tidak boleh membaca/menulis data wilayah (fail-closed).
- Semua pemeriksaan di server: policy, action, controller, route. Menyembunyikan tombol bukan pengaman.
- API publik `routes/api.php` dan halaman publik (`/`, `/layanan-surat`, `/cek-surat`, `/verifikasi-surat/{token}`) tidak berubah perilakunya; `SubmitSurat` tetap boleh dipanggil tanpa user untuk jalur publik.
- Tidak menambah dependency. Tidak mengubah struktur direktori. Ikuti konvensi file sejenis.
- Proyek **bukan git repository**: tidak ada langkah commit; setiap task dianggap selesai setelah tesnya hijau.
- Setelah mengubah PHP: `vendor/bin/pint --dirty --format agent`.
- Jalankan tes tersempit dulu (`php artisan test --compact tests/Feature/<File>.php`), suite penuh di Task 7.

## Review Focus

1. **Filter wilayah palsu pada URL** (`?rt_id=`/`?rw_id=` milik wilayah lain pada laporan/ekspor): server harus menolak 403, bukan sekadar mengandalkan intersection scope. → Task 6, tes `filter wilayah di luar cakupan ditolak pada cetak dan ekspor`.
2. **Action dipanggil langsung dengan model luar wilayah** (melewati route binding yang sudah di-scope): action tetap menolak. → Task 3/4/5, tes penolakan lintas wilayah pada `CloseKasPeriod`, `DecideSurat`, `ResubmitSurat`, `RecordBirth`, `ManageAnggotaKeluarga`.
3. **Sesi akun yang baru dinonaktifkan** masih membuka panel atau URL ber-`auth` di luar Filament: harus 403. → Task 6, tes `akun nonaktif ditolak pada panel, route laporan, dan pdf`.
4. **Akun multi-role** menggabungkan izin RT+admin: form pengguna membatasi satu role dan memvalidasi wilayah. → Task 7, tes validasi penugasan.
5. **Role wilayah tanpa penugasan wilayah**: baca = kosong, tulis = ValidationException, bukan akses global. → Task 2 & 7 (sudah ada sebagian di `AksesWilayahTest`, tambah kasus tulis & kas).
6. **Regresi jalur publik**: permohonan surat tanpa login tetap tersimpan. → Task 4, tes `api publik tetap dapat mengajukan surat tanpa autentikasi`.

---

### Task 1: Matriks Izin Pusat (Allowlist per Role)

**Files:**
- Modify: `app/Support/ShieldRegistrar.php`
- Modify: `config/filament-shield.php` (daftar `custom_permissions`)
- Test: `tests/Feature/RoleAccessTest.php`
- Test: `tests/Feature/FilamentResourceSmokeTest.php`, `tests/Feature/FullSystemSmokeTest.php` (fixture aktor)

**Interfaces:**
- Consumes: permission yang dihasilkan `shield:generate --all --option=permissions --panel=admin`.
- Produces: konstanta `ShieldRegistrar::CUSTOM_PERMISSIONS` berisi `peristiwa.koreksi`, `surat.setujui_rt`, `surat.setujui_rw`, `surat.verifikasi_kelurahan`, `surat.tanda_tangan_lurah`, `surat.batalkan`, `kas.tutup_periode`, **`kas.buka_kembali` (baru)**, **`kas.verifikasi_kelurahan` (baru, sebelumnya direferensikan tapi tidak pernah dibuat)**. Grup resource yang dipakai task lain lewat permission string: `MASTER_DATA = [Agama, Pendidikan, Pekerjaan, Rw, Rt, KelurahanProfil, JenisSurat, KategoriKeuangan]`, `OPERASIONAL = [Penduduk, KartuKeluarga, Kelahiran, Kematian, Mutasi, Surat, Kas, TransaksiKeuangan, PeriodeKas]`, `BACA = [ViewAny, View]`, `TULIS = [Create, Update]`, `HAPUS = [Delete, DeleteAny]`, halaman `View:LaporanPenduduk`, `View:LaporanKartuKeluarga`.

- [ ] **Step 1: Tulis tes matriks yang gagal**

Di `tests/Feature/RoleAccessTest.php` tambahkan dataset per role yang menegaskan izin **dan** larangan, minimal:
- `super_admin`: `Create:User`, `ViewAny:Role`, `kas.verifikasi_kelurahan`, `kas.buka_kembali` = true.
- `admin`: `Create:Penduduk`, `Create:Agama`, `surat.verifikasi_kelurahan`, `surat.batalkan`, `peristiwa.koreksi`, `kas.tutup_periode`, `kas.buka_kembali` = true; `ViewAny:User`, `Create:User`, `Update:User`, `Delete:User`, `ViewAny:Role`, `Create:Role`, `Update:Role`, `surat.setujui_rt`, `surat.setujui_rw`, `surat.tanda_tangan_lurah`, `kas.verifikasi_kelurahan` = false.
- `lurah`: `ViewAny:Penduduk`, `View:Kas`, `ViewAny:KartuKeluarga`, `View:LaporanPenduduk`, `surat.tanda_tangan_lurah`, `kas.verifikasi_kelurahan` = true; `Create:Penduduk`, `Update:Penduduk`, `Delete:Penduduk`, `Create:Kas`, `Update:Surat`, `surat.verifikasi_kelurahan`, `surat.batalkan`, `kas.tutup_periode`, `kas.buka_kembali`, `Create:User` = false.
- `rw`: `Create/Update:Penduduk`, `Create:Surat`, `surat.setujui_rw`, `kas.tutup_periode`, `View:LaporanPenduduk` = true; `surat.setujui_rt`, `surat.verifikasi_kelurahan`, `surat.batalkan`, `kas.buka_kembali`, `Delete:Penduduk`, `Create:Agama`, `ViewAny:User` = false.
- `rt`: sama seperti `rw` tetapi `surat.setujui_rt` = true dan `surat.setujui_rw` = false.
- `kader`: `ViewAny/View:Penduduk`, `ViewAny/View:KartuKeluarga`, `View:LaporanPenduduk`, `View:LaporanKartuKeluarga` = true; `Create:Penduduk`, `Update:KartuKeluarga`, `ViewAny:Surat`, `ViewAny:Kas`, `ViewAny:Kelahiran`, `ViewAny:User` = false.
- Tambah tes: `Permission::whereIn('name', ['kas.buka_kembali', 'kas.verifikasi_kelurahan'])->count() === 2` setelah `ShieldRegistrar::register()`.

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `php artisan test --compact tests/Feature/RoleAccessTest.php`
Expected: FAIL pada izin admin atas `User`/`Role`, `kas.buka_kembali`, `kas.verifikasi_kelurahan`, `View:Laporan*` untuk rw/rt, dan `kas.tutup_periode` untuk rw.

- [ ] **Step 3: Implementasi allowlist**

Tulis ulang bagian pemetaan `ShieldRegistrar::register()` (pertahankan pemanggilan `shield:generate` dan `syncPermissions` untuk `super_admin`): tambahkan dua permission kustom di `CUSTOM_PERMISSIONS` dan di `config/filament-shield.php`, lalu sinkronkan setiap role dari daftar permission yang dihitung dari grup pada Interfaces — bukan `Permission::all()` yang difilter negatif untuk admin. Tidak ada permission `User`/`Role` yang diberikan ke role selain `super_admin`.

- [ ] **Step 4: Selaraskan fixture smoke test**

`FilamentResourceSmokeTest` dan `FullSystemSmokeTest` adalah tes render, bukan tes role: ganti aktor `admin` menjadi `super_admin` agar halaman `users.*` tetap diuji, dan biarkan penolakan admin dibuktikan di `RoleAccessTest` (tambah satu tes HTTP: admin `GET` `filament.admin.pengaturan.resources.users.index` dan `.create` → 403).

- [ ] **Step 5: Jalankan tes**

Run: `php artisan test --compact tests/Feature/RoleAccessTest.php tests/Feature/FilamentResourceSmokeTest.php tests/Feature/FullSystemSmokeTest.php tests/Feature/SemuaFiturTest.php`
Expected: PASS.

### Task 2: Helper Cakupan Wilayah Bersama

**Files:**
- Modify: `app/Support/AksesWilayah.php`
- Test: `tests/Feature/AksesWilayahTest.php`

**Interfaces:**
- Consumes: `WilayahScope` (tidak diubah), model `Rt`, `Kas`, `User`.
- Produces:
  - `AksesWilayah::dapatAksesRt(User $user, int|string|null $rtId): bool` — `super_admin`/`admin`/`lurah` = true; user dengan `rt_id` = hanya RT itu; user dengan `rw_id` = RT harus berada di RW itu; selain itu false (termasuk role wilayah tanpa wilayah).
  - `AksesWilayah::dapatKelolaKas(User $user, Kas $kas): bool` — `super_admin`/`admin` = true; `rt` = kas level `rt` milik `rt_id`-nya; `rw` = kas level `rw` milik `rw_id`-nya; selain itu false. RW tetap **tidak** melihat kas RT di bawahnya (perilaku lama dipertahankan).
  - `AksesWilayah::rtIdsCakupan(User $user): ?array` — `null` untuk global (`super_admin`/`admin`/`lurah`); `[rt_id]` untuk user ber-`rt_id`; daftar RT dalam `rw_id` untuk user ber-`rw_id`; `[]` untuk role wilayah tanpa wilayah.
  - `pastikanRtId()` di-refactor memakai `dapatAksesRt()` dengan pesan ValidationException yang sama (`rt_id`/`field` → "Data di luar wilayah Anda.", "Akun Anda belum memiliki wilayah.") sehingga `pastikanKas()` dan model guard tidak berubah perilaku.

- [ ] **Step 1: Tulis tes yang gagal** — di `AksesWilayahTest`: RT A `dapatAksesRt(rtB)` false dan `dapatKelolaKas(kasRwMilikSendiri)` false; RW A true untuk RT lain di RW A, false untuk RT di RW B; `rtIdsCakupan` untuk `rt` tanpa wilayah = `[]`; `kader` ber-`rw_id` mendapat daftar RT RW-nya; admin = `null`.
- [ ] **Step 2: Run** `php artisan test --compact tests/Feature/AksesWilayahTest.php` → FAIL (method belum ada).
- [ ] **Step 3: Implementasi** tiga method + delegasi `pastikanRtId`.
- [ ] **Step 4: Run ulang file yang sama** → PASS, memastikan pesan error lama tidak berubah.

### Task 3: Kas — Policy dan Action Satu Sumber

**Files:**
- Modify: `app/Policies/KasPolicy.php`, `app/Policies/TransaksiKeuanganPolicy.php`
- Modify: `app/Actions/CloseKasPeriod.php`, `ReopenKasPeriod.php`, `VerifyKasPeriod.php`, `RecordTransaksi.php`, `VoidTransaksi.php`
- Modify: `app/Filament/Resources/Kas/Tables/KasTable.php`
- Test: `tests/Feature/KeuanganTest.php` (tambahkan `ShieldRegistrar::register()` di `beforeEach`, sekarang hanya membuat role kosong)

**Interfaces:**
- Consumes: permission Task 1; `AksesWilayah::dapatKelolaKas()` Task 2.
- Produces: ability policy `closePeriod(Kas)`, `reopenPeriod(Kas)`, `verifyPeriod(Kas)`, `void(TransaksiKeuangan)` yang dipakai tabel dan action; action melempar `ValidationException` dengan key `kas_id`/`user` seperti sekarang.

- [ ] **Step 1: Tulis tes yang gagal** — (a) `lurah` tidak dapat `RecordTransaksi`, `CloseKasPeriod`, `ReopenKasPeriod` meskipun kas kelurahan; (b) `admin` dapat tutup/buka kas kelurahan, `lurah` dapat `VerifyKasPeriod` pada kas kelurahan yang sudah ditutup; (c) `rw` dapat `CloseKasPeriod` pada kas RW-nya (sekarang gagal karena permission tidak ada) tetapi tidak pada kas RW lain dan tidak pada kas RT di RW-nya; (d) `rt` tidak dapat `CloseKasPeriod` pada kas RT lain; (e) `kader` ditolak `RecordTransaksi`/`VoidTransaksi`; (f) `TransaksiKeuanganPolicy::view` untuk `kader` = false; (g) `rt` dengan `rt_id = null` ditolak `RecordTransaksi` pada kas mana pun.
- [ ] **Step 2: Run** `php artisan test --compact tests/Feature/KeuanganTest.php` → FAIL pada kasus baru.
- [ ] **Step 3: Implementasi** — hapus fallback `hasAnyRole` sebagai pengganti permission: `KasPolicy::create/update` murni permission; `closePeriod` = `$authUser->can('kas.tutup_periode') && AksesWilayah::dapatKelolaKas($authUser, $kas)`; `reopenPeriod` = `can('kas.buka_kembali')`; `verifyPeriod` = `$kas->level === 'kelurahan' && can('kas.verifikasi_kelurahan')`; `TransaksiKeuanganPolicy::view` murni `View:TransaksiKeuangan`, `void` = `Update:TransaksiKeuangan` + `dapatKelolaKas` + aturan status/periode yang sudah ada. Action memanggil ability tersebut (`CloseKasPeriod` → `closePeriod`, `ReopenKasPeriod` → `reopenPeriod` pada `$periodeKas->kas`, `VerifyKasPeriod` → `verifyPeriod`, `RecordTransaksi` → `Create:TransaksiKeuangan` + `dapatKelolaKas`, `VoidTransaksi` → `void`). Validasi nominal, kategori, periode, dan alasan tetap dipertahankan.
- [ ] **Step 4: Selaraskan UI** — `KasTable` memakai `can('verifyPeriod', $record)` untuk `verifikasiLurah`, dan `eksporLaporan`/`cetakLaporan` diberi `->visible(fn (Kas $record) => auth()->user()?->can('view', $record))`; aksi ekspor memeriksa ulang `can('view', $record)` di dalam closure sebelum `downloadCsv`.
- [ ] **Step 5: Run** `php artisan test --compact tests/Feature/KeuanganTest.php tests/Feature/ActionsIntegrationTest.php tests/Feature/SemuaFiturTest.php` → PASS.

### Task 4: Surat — Persetujuan, Ajukan Ulang, Pembatalan, API Publik

**Files:**
- Modify: `app/Actions/DecideSurat.php`, `ResubmitSurat.php`, `CancelSurat.php`, `SubmitSurat.php`
- Modify: `app/Filament/Resources/Surats/Tables/SuratsTable.php`, `app/Filament/Resources/Surats/Pages/ViewSurat.php`
- Test: `tests/Feature/SuratAksesTest.php` (baru, `php artisan make:test --pest SuratAksesTest`)
- Test: `tests/Feature/ActionsIntegrationTest.php`, `tests/Feature/FrontendPagesTest.php` (bila fixture perlu penyesuaian)

**Interfaces:**
- Consumes: permission Task 1, `AksesWilayah::dapatAksesRt()`/`pastikanRtId()` Task 2.
- Produces: `DecideSurat::izinTahap(string $tahap): string` memetakan `rt → surat.setujui_rt`, `rw → surat.setujui_rw`, `verifikasi_admin → surat.verifikasi_kelurahan`, `lurah → surat.tanda_tangan_lurah`; `DecideSurat::bolehPutuskan(?User $user, Surat $surat): bool` (permission tahap yang sedang menunggu + `dapatAksesRt`) dipakai `SuratsTable::bolehSetujui()` dan `ViewSurat`. Signature `execute()` semua action tidak berubah.

- [ ] **Step 1: Tulis tes yang gagal** di `SuratAksesTest`: (a) admin tidak dapat memutuskan tahap `rt`/`rw`/`lurah`, dapat tahap `verifikasi_admin`; (b) RT A tidak dapat memutuskan surat RT B walau surat diambil `Surat::withoutGlobalScopes()->find()`; (c) RW dapat tahap `rw` di RW-nya, tidak di RW lain; (d) `lurah` hanya tahap `lurah`; (e) `ResubmitSurat` oleh `lurah`/`kader` ditolak, oleh RT lain ditolak, oleh RT pemilik wilayah pada status `ditolak_rt` berhasil kembali `menunggu_rt`; (f) `CancelSurat` oleh `rw`/`lurah` ditolak, oleh `admin` berhasil; (g) `SubmitSurat` dengan user tanpa `Create:Surat` (kader) ditolak, tanpa user (publik) tetap berhasil.
- [ ] **Step 2: Run** `php artisan test --compact tests/Feature/SuratAksesTest.php` → FAIL.
- [ ] **Step 3: Implementasi** — `DecideSurat::validateUserForTahap()` diganti: cek `$user?->can(self::izinTahap($tahap))` lalu untuk tahap `rt`/`rw` panggil `AksesWilayah::pastikanRtId($surat->rt_id, 'tahap')` (super admin lolos via Gate `before`; pesan ValidationException tetap Bahasa Indonesia). `ResubmitSurat` menambah guard: user terautentikasi + `Update:Surat` + `pastikanRtId($surat->rt_id)` sebelum validasi status. `CancelSurat` memakai `can('surat.batalkan')`. `SubmitSurat` menambah `if ($user !== null && ! $user->can('Create:Surat'))` → ValidationException, dan mengganti dua blok wilayah manual dengan `AksesWilayah::pastikanRtId($pemohon->rt_id, 'pemohon_id')` hanya ketika `$user` ada.
- [ ] **Step 4: Selaraskan UI** — `SuratsTable::bolehSetujui()` mendelegasikan ke `DecideSurat::bolehPutuskan()`; `ajukanUlang` dan `batalkan` pada tabel + `ViewSurat` memakai `can('Update:Surat')`/`can('surat.batalkan')` + status (dan `dapatAksesRt` untuk ajukan ulang); `pdfAction` tetap `status === 'terbit'` ditambah `can('view', $record)`.
- [ ] **Step 5: Regresi API publik** — tambahkan tes `api publik tetap dapat mengajukan surat tanpa autentikasi` (POST `api/warga/surat` dengan NIK & jenis surat valid → 201/200 dan status `menunggu_rt`) bila belum dicakup `FrontendPagesTest`.
- [ ] **Step 6: Run** `php artisan test --compact tests/Feature/SuratAksesTest.php tests/Feature/ActionsIntegrationTest.php tests/Feature/FrontendPagesTest.php tests/Feature/SemuaFiturTest.php tests/Feature/SuratPdfAllJenisTest.php` → PASS.

### Task 5: Kependudukan & Anggota KK — Guard di Dalam Action

**Files:**
- Modify: `app/Actions/RecordBirth.php`, `RecordDeath.php`, `RecordMutation.php`, `ManageAnggotaKeluarga.php`, `AssignHeadOfFamily.php`, `UpdateBirthNik.php`, `CancelEvent.php`
- Modify: `app/Filament/Resources/KartuKeluargas/RelationManagers/AnggotaKeluargasRelationManager.php`
- Modify: `app/Filament/Resources/Kelahirans/Tables/KelahiransTable.php`, `KematiansTable.php`, `MutasisTable.php`
- Modify: `database/seeders/DemoSeeder.php` (login sebagai admin sebelum memakai action kependudukan)
- Test: `tests/Feature/PeristiwaAksesTest.php` (baru), penyesuaian fixture `PeristiwaTest.php`, `PendudukKartuKeluargaTest.php`, `ActionsIntegrationTest.php`

**Interfaces:**
- Consumes: permission Task 1, `AksesWilayah::pastikanRtId()` Task 2.
- Produces: pola guard yang sama di semua action kependudukan: ambil `auth()->user()`, tolak bila null atau tanpa permission lewat `ValidationException` key `user`, lalu `AksesWilayah::pastikanRtId($kartuKeluarga->rt_id)` (untuk `UpdateBirthNik`: `$penduduk->rt_id`). Pemetaan permission: `RecordBirth` = `Create:Kelahiran`; `RecordDeath` = `Create:Kematian`; `RecordMutation` = `Create:Mutasi`; `ManageAnggotaKeluarga::add` = `Create:KartuKeluarga`, `remove` = `Update:KartuKeluarga`; `AssignHeadOfFamily` = `Update:KartuKeluarga`; `UpdateBirthNik` = `Update:Kelahiran`; `CancelEvent` = `peristiwa.koreksi` (fallback role dihapus, parameter `?User $user` tetap).

- [ ] **Step 1: Tulis tes yang gagal** di `PeristiwaAksesTest`: `lurah` dan `kader` ditolak `RecordBirth`/`RecordDeath`/`RecordMutation`/`ManageAnggotaKeluarga::add`/`remove`; RT B ditolak mengolah KK milik RT A untuk kelima action; RW A boleh pada KK di RW A, tidak pada KK di RW B; `CancelEvent` oleh `rt` ditolak, oleh `admin` berhasil; `UpdateBirthNik` oleh `lurah` ditolak.
- [ ] **Step 2: Run** `php artisan test --compact tests/Feature/PeristiwaAksesTest.php` → FAIL.
- [ ] **Step 3: Implementasi guard** sesuai Interfaces; pertahankan seluruh validasi domain (tanggal, anggota aktif, kepala pengganti, NIK unik, transaksi DB).
- [ ] **Step 4: Selaraskan UI & fixture** — relation manager: `isReadOnly` diturunkan dari `! auth()->user()->can('Update:KartuKeluarga')` sehingga Lurah/Kader benar-benar hanya membaca; tombol `batalkan` pada tiga tabel peristiwa memakai `can('peristiwa.koreksi')`; `isi_nik` memakai `can('Update:Kelahiran')`. Fixture tes domain lama diberi aktor berizin (`actingAs($admin)` di `setupKk()`/`beforeEach`) karena action kini menolak user null; `DemoSeeder::run()` memanggil `loginSebagai($admin->id)` sebelum `contohKelahiran/contohPindahKeluar/contohKematian/contohPindahDatang` dan logout setelahnya.
- [ ] **Step 5: Run** `php artisan test --compact tests/Feature/PeristiwaAksesTest.php tests/Feature/PeristiwaTest.php tests/Feature/PendudukKartuKeluargaTest.php tests/Feature/ActionsIntegrationTest.php tests/Feature/ValidasiDuplikatTest.php` → PASS.

### Task 6: URL Langsung, Laporan, Ekspor, Akun Nonaktif

**Files:**
- Create: `app/Http/Middleware/EnsureUserIsActive.php` (`php artisan make:middleware EnsureUserIsActive --no-interaction`)
- Modify: `bootstrap/app.php` (alias middleware `active`)
- Modify: `app/Providers/Filament/AdminPanelProvider.php`
- Modify: `routes/web.php`
- Modify: `app/Http/Controllers/LaporanKeuanganController.php`, `LaporanController.php`
- Modify: `app/Filament/Pages/LaporanPenduduk.php`, `LaporanKartuKeluarga.php`
- Modify: `app/Services/StatistikService.php` (hanya `statistikPerRT`)
- Test: `tests/Feature/AksesRouteTest.php` (baru), penyesuaian `LaporanDashboardTest.php`

**Interfaces:**
- Consumes: `AksesWilayah::rtIdsCakupan()` Task 2; permission halaman Task 1; `KasPolicy::view`, `SuratPolicy::view`.
- Produces: middleware alias `active`; helper controller `LaporanController::rtIdDariRequest(Request): ?array` yang memvalidasi filter terhadap `rtIdsCakupan` (filter di luar cakupan → `abort(403)`), dan pola yang sama dipakai `rtIds()` pada dua halaman Filament.

- [ ] **Step 1: Tulis tes yang gagal** di `AksesRouteTest`:
  - Tamu → redirect login untuk `surat.pdf`, `kas.laporan.cetak`, keempat route laporan.
  - Akun `is_active = false` dengan sesi aktif → 403 pada `laporan.penduduk` dan `surat.pdf`.
  - RT A `GET kas.laporan.cetak` untuk kas RT B → 404 (binding ter-scope); untuk kas RW → 404; untuk kas sendiri → 200. `kader` → 403 (tanpa `View:Kas`).
  - RT A `GET surat.pdf` surat RT B → 404; surat sendiri yang `terbit` → 200; `lurah` → 200 (baca semua).
  - `kader` tanpa `View:Kas` tetap dapat `laporan.penduduk`; `rt`/`rw` dapat laporan + CSV; role tanpa `View:LaporanPenduduk` → 403.
  - `GET laporan.penduduk?rt_id=<RT lain>` dan `.../excel?rw_id=<RW lain>` sebagai RT/RW → 403; filter di wilayah sendiri → 200 dan angkanya benar.
  - `StatistikService::statistikPerRT($rwBLain)` dipanggil saat login RW A → `[]`.
  - Opsi `getRwOptions()`/`getRtOptions()` untuk RW A hanya memuat wilayahnya.
- [ ] **Step 2: Run** `php artisan test --compact tests/Feature/AksesRouteTest.php` → FAIL.
- [ ] **Step 3: Implementasi** — middleware menolak `! $request->user()?->is_active` dengan `abort(403)`; alias didaftarkan; kedua grup route memakai `['auth', 'active']`; `LaporanKeuanganController::cetak` menambah `$this->authorize('view', $kas)`; `LaporanController` mengotorisasi `View:LaporanPenduduk`/`View:LaporanKartuKeluarga` di keempat method dan memvalidasi filter lewat `rtIdsCakupan` (label wilayah memakai filter yang sudah tervalidasi); dua halaman Filament memakai `canAccess()` berbasis permission halaman, opsi RW/RT dibatasi `rtIdsCakupan`, dan `rtIds()` memakai validasi yang sama; `statistikPerRT` mengembalikan `[]` bila RW yang diminta di luar cakupan user non-global.
- [ ] **Step 4: Run** `php artisan test --compact tests/Feature/AksesRouteTest.php tests/Feature/LaporanDashboardTest.php tests/Feature/SemuaFiturTest.php tests/Feature/FoundationTest.php` → PASS.

### Task 7: Penugasan Akun & Verifikasi Penuh

**Files:**
- Modify: `app/Filament/Resources/Users/Schemas/UserForm.php`
- Test: `tests/Feature/UserPenugasanTest.php` (baru, Livewire `CreateUser`/`EditUser`)

**Interfaces:**
- Consumes: resource `UserResource` (hanya Super Admin setelah Task 1), model `Rt`/`Rw`, `Role` Spatie.
- Produces: aturan form — `roles` tetap relationship select tetapi `->multiple()->minItems(1)->maxItems(1)` (satu akun satu role); validasi kombinasi role/wilayah di sisi server pada field `roles`: `rt` wajib `rt_id` (dan `rw_id`, bila diisi, harus RW dari RT tersebut), `rw` wajib `rw_id` dan tanpa `rt_id`, `kader` wajib salah satu `rw_id`/`rt_id`, `super_admin`/`admin`/`lurah` tanpa wilayah.

- [ ] **Step 1: Tulis tes yang gagal** — membuat user `rt` tanpa `rt_id` ditolak; `rt` dengan `rw_id` yang bukan RW dari RT ditolak; `rw` tanpa `rw_id` ditolak; `kader` tanpa wilayah ditolak; dua role sekaligus ditolak; `rt` dengan RT valid berhasil dan hanya punya satu role; `admin` tanpa wilayah berhasil.
- [ ] **Step 2: Run** `php artisan test --compact tests/Feature/UserPenugasanTest.php` → FAIL.
- [ ] **Step 3: Implementasi** aturan form di atas (opsi RT dibatasi konsisten dengan RW yang dipilih; pesan validasi Bahasa Indonesia).
- [ ] **Step 4: Run** `php artisan test --compact tests/Feature/UserPenugasanTest.php` → PASS.
- [ ] **Step 5: Suite penuh & format**

Run: `php artisan test --compact` lalu `vendor/bin/pint --dirty --format agent`.
Expected: seluruh tes lulus (baseline sebelum rencana: 207 tests / 877 assertions; jumlah akhir lebih besar karena tes baru) dan Pint tanpa perubahan tersisa. Laporkan angka aktual, bukan asumsi.
