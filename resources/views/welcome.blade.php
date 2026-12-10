<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SIKEL Kelurahan Ngawi') }} - Layanan Administrasi Kependudukan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        :root {
            --emerald-50: #ecfdf5;
            --emerald-100: #d1fae5;
            --emerald-200: #a7f3d0;
            --emerald-500: #10b981;
            --emerald-600: #059669;
            --emerald-700: #047857;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-300: #cbd5e1;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --slate-900: #0f172a;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--slate-50);
            color: var(--slate-900);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ---- NAVBAR ---- */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--slate-200);
            padding: 0 1.5rem;
        }

        .navbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .navbar-logo {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--emerald-600), var(--emerald-500));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.25);
            outline: 1px solid rgba(0, 0, 0, 0.08);
            outline-offset: -1px;
        }

        .navbar-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .navbar-brand-text strong {
            font-size: 15px;
            font-weight: 800;
            color: var(--slate-900);
            letter-spacing: -0.02em;
        }

        .navbar-brand-text span {
            font-size: 11.5px;
            color: var(--slate-500);
            font-weight: 500;
        }

        .navbar-cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--emerald-600);
            color: white;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 8px;
            transition-property: background-color, transform, box-shadow;
            transition-duration: 0.15s;
            transition-timing-function: ease-out;
        }

        .navbar-cta:hover {
            background: var(--emerald-700);
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.25);
        }

        .navbar-cta:active {
            transform: scale(0.97);
        }

        /* ---- HERO ---- */
        .hero {
            background: linear-gradient(
                180deg,
                #ecfdf5 0%,
                #f0fdf4 35%,
                var(--slate-50) 100%
            );
            border-bottom: 1px solid var(--emerald-100);
            padding: 72px 1.5rem 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2310b981' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: white;
            border: 1px solid var(--emerald-200);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--emerald-700);
            margin-bottom: 24px;
            box-shadow: 0 1px 4px rgba(16, 185, 129, 0.12);
        }

        .hero-badge-dot {
            width: 7px;
            height: 7px;
            background: var(--emerald-500);
            border-radius: 50%;
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .hero h1 {
            font-size: clamp(28px, 5vw, 50px);
            font-weight: 800;
            color: var(--slate-900);
            letter-spacing: -0.03em;
            line-height: 1.12;
            text-wrap: balance;
            max-width: 760px;
            margin: 0 auto 18px;
            position: relative;
        }

        .hero h1 .accent {
            color: var(--emerald-600);
        }

        .hero p {
            font-size: clamp(15px, 2vw, 17.5px);
            color: var(--slate-500);
            line-height: 1.65;
            max-width: 580px;
            margin: 0 auto 36px;
            font-weight: 400;
            text-wrap: pretty;
            position: relative;
        }

        /* TRACKING / LOOKUP CARD */
        .lookup-wrap {
            max-width: 540px;
            margin: 0 auto 28px;
            position: relative;
            background: white;
            border-radius: 14px;
            padding: 6px;
            border: 1px solid var(--slate-200);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 4px 6px -2px rgba(15, 23, 42, 0.03);
            display: flex;
            align-items: center;
            gap: 6px;
            transition-property: border-color, box-shadow;
            transition-duration: 0.15s;
            transition-timing-function: ease-out;
        }

        .lookup-wrap:focus-within {
            border-color: var(--emerald-500);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18), 0 10px 25px -5px rgba(15, 23, 42, 0.08);
        }

        .lookup-input {
            flex: 1;
            border: none;
            outline: none;
            padding: 10px 14px;
            font-size: 14px;
            color: var(--slate-800);
            font-family: inherit;
        }

        .lookup-input::placeholder {
            color: var(--slate-400);
            font-size: 13.5px;
        }

        .lookup-btn {
            background: var(--emerald-600);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition-property: background-color, transform;
            transition-duration: 0.15s;
            transition-timing-function: ease-out;
        }

        .lookup-btn:hover {
            background: var(--emerald-700);
        }

        .lookup-btn:active {
            transform: scale(0.97);
        }

        /* ---- SECTIONS ---- */
        .section {
            padding: 72px 1.5rem;
        }

        .section-inner {
            max-width: 1120px;
            margin: 0 auto;
        }

        .section-label {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--emerald-600);
            text-align: center;
            margin-bottom: 8px;
        }

        .section-title {
            font-size: clamp(22px, 3vw, 32px);
            font-weight: 800;
            color: var(--slate-900);
            text-align: center;
            letter-spacing: -0.025em;
            text-wrap: balance;
            margin-bottom: 10px;
        }

        .section-sub {
            font-size: 15px;
            color: var(--slate-500);
            text-align: center;
            max-width: 520px;
            margin: 0 auto 52px;
            line-height: 1.6;
            text-wrap: pretty;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
        }

        .feature-card {
            background: white;
            border-radius: 14px;
            border: 1px solid var(--slate-200);
            padding: 24px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition-property: box-shadow, border-color, transform;
            transition-duration: 0.18s;
            transition-timing-function: ease-out;
        }

        .feature-card:hover {
            box-shadow: 0 10px 24px -4px rgba(15, 23, 42, 0.08);
            border-color: var(--emerald-200);
            transform: translateY(-2px);
        }

        .feature-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .feature-icon.green { background: var(--emerald-50); color: var(--emerald-600); }
        .feature-icon.blue { background: #eff6ff; color: #2563eb; }
        .feature-icon.purple { background: #f5f3ff; color: #7c3aed; }
        .feature-icon.teal { background: #f0fdfa; color: #0d9488; }
        .feature-icon.amber { background: #fffbeb; color: #d97706; }
        .feature-icon.rose { background: #fff1f2; color: #e11d48; }

        .feature-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--slate-800);
            margin-bottom: 6px;
            letter-spacing: -0.015em;
        }

        .feature-card p {
            font-size: 13.5px;
            color: var(--slate-500);
            line-height: 1.55;
            text-wrap: pretty;
        }

        /* ---- FOOTER ---- */
        .footer {
            background: var(--slate-900);
            color: var(--slate-400);
            padding: 48px 1.5rem 36px;
            border-top: 1px solid var(--slate-800);
        }

        .footer-inner {
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 32px;
            margin-bottom: 36px;
        }

        .footer-brand strong {
            font-size: 16px;
            font-weight: 700;
            color: white;
            display: block;
            margin-bottom: 8px;
            letter-spacing: -0.01em;
        }

        .footer-brand p {
            font-size: 13px;
            line-height: 1.6;
            color: var(--slate-400);
            max-width: 380px;
        }

        .footer-col h4 {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: white;
            margin-bottom: 12px;
        }

        .footer-col ul {
            list-style: none;
            font-size: 13px;
            line-height: 1.8;
        }

        .footer-col a {
            color: var(--slate-400);
            text-decoration: none;
            transition-property: color;
            transition-duration: 0.15s;
        }

        .footer-col a:hover {
            color: var(--emerald-500);
        }

        .footer-bottom {
            max-width: 1120px;
            margin: 0 auto;
            padding-top: 24px;
            border-top: 1px solid var(--slate-800);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: var(--slate-500);
            flex-wrap: wrap;
            gap: 12px;
        }

        @media (max-width: 768px) {
            .footer-inner {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .hero {
                padding: 56px 1.25rem 64px;
            }

            .lookup-wrap {
                flex-direction: column;
                padding: 10px;
            }

            .lookup-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="navbar-inner">
            <a href="/" class="navbar-brand">
                <div class="navbar-logo">
                    <svg width="20" height="20" fill="none" stroke="white" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <div class="navbar-brand-text">
                    <strong>SIKEL Kelurahan Ngawi</strong>
                    <span>Kec. Ngawi, Kab. Ngawi, Jawa Timur</span>
                </div>
            </a>
            <a href="{{ route('filament.admin.auth.login') }}" class="navbar-cta">
                Masuk Pegawai
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
            </a>
        </div>
    </header>

    <main>
        <!-- HERO -->
        <section class="hero">
            <div class="hero-badge">
                <span class="hero-badge-dot"></span>
                Pelayanan Digital Kependudukan Aktif
            </div>
            <h1>
                Sistem Informasi &amp; Administrasi<br>
                Kelurahan <span class="accent">Ngawi</span>
            </h1>
            <p>
                Platform terpadu untuk pelayanan administrasi kependudukan, pengurusan surat resmi,
                serta transparansi tata kelola data warga Kelurahan Ngawi.
            </p>

            <!-- CEK DOKUMEN CEPAT -->
            <form onsubmit="handleCekSurat(event)" class="lookup-wrap">
                <input
                    type="text"
                    id="tokenInput"
                    class="lookup-input"
                    placeholder="Masukkan Token / Kode Verifikasi Surat Resmi..."
                    aria-label="Token verifikasi surat"
                    required
                />
                <button type="submit" class="lookup-btn">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Verifikasi Dokumen
                </button>
            </form>
        </section>

        <!-- LAYANAN UTAMA -->
        <section class="section">
            <div class="section-inner">
                <div class="section-label">Portal Administrasi</div>
                <h2 class="section-title">Layanan Terintegrasi</h2>
                <p class="section-sub">
                    Seluruh proses pelayanan warga terdata terpusat dengan kepatuhan tata kelola kependudukan.
                </p>

                <div class="feature-grid">
                    <div class="feature-card">
                        <div class="feature-icon green">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h3>Data Kependudukan</h3>
                        <p>Pencatatan NIK 16-digit, status domisili tetap/pindah, dan riwayat mutasi warga secara tertib.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon blue">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3>Layanan Surat Digital</h3>
                        <p>Pengajuan surat keterangan dengan alur persetujuan RT, RW, hingga Lurah dilengkapi QR Code verifikasi.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon purple">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3>Kartu Keluarga</h3>
                        <p>Pengelolaan struktur keluarga, hubungan kepala keluarga, dan mutasi keluar/datang tanpa data ganda.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon teal">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </div>
                        <h3>Mutasi &amp; Kejadian</h3>
                        <p>Pencatatan kelahiran, kematian, dan perpindahan penduduk secara akurat dan terverifikasi.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon amber">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3>Pengelolaan Kas</h3>
                        <p>Transparansi pencatatan iuran dan buku kas pada tingkat RT, RW, dan Kelurahan dengan tutup buku berkala.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon rose">
                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3>Verifikasi Dokumen Resmi</h3>
                        <p>Penerima surat dapat memindai QR Code untuk memeriksa keaslian surat langsung ke pangkalan data resmi.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <strong>SIKEL — Kelurahan Ngawi</strong>
                <p>
                    Pemerintah Kelurahan Ngawi, Kecamatan Ngawi, Kabupaten Ngawi, Provinsi Jawa Timur.
                    Penyelenggaraan tata kelola kependudukan dan layanan warga berbasis teknologi digital.
                </p>
            </div>
            <div class="footer-col">
                <h4>Alamat Kantor</h4>
                <p style="font-size: 13px; line-height: 1.6; color: var(--slate-400);">
                    Jl. Ronggowarsito No. 1<br>
                    Kecamatan Ngawi, Kabupaten Ngawi<br>
                    Jawa Timur 63211
                </p>
            </div>
            <div class="footer-col">
                <h4>Jam Pelayanan</h4>
                <p style="font-size: 13px; line-height: 1.6; color: var(--slate-400);">
                    Senin - Kamis: 07.30 - 15.30 WIB<br>
                    Jumat: 07.30 - 14.30 WIB<br>
                    Sabtu, Minggu &amp; Hari Libur: Tutup
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <div>&copy; {{ date('Y') }} Kelurahan Ngawi, Kabupaten Ngawi. Hak Cipta Dilindungi.</div>
            <div>Berdasarkan UU No. 24 Tahun 2013 tentang Administrasi Kependudukan.</div>
        </div>
    </footer>

    <script>
        function handleCekSurat(event) {
            event.preventDefault();
            const token = document.getElementById('tokenInput').value.trim();
            if (token) {
                window.location.href = '/verifikasi-surat/' + encodeURIComponent(token);
            }
        }
    </script>
</body>
</html>
