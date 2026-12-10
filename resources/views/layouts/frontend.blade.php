<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Layanan Warga') - Kelurahan Ngawi</title>
    <meta name="description" content="Portal pelayanan administrasi mandiri warga Kelurahan Ngawi, Kabupaten Ngawi. Pengajuan surat online cepat, transparan, dan bebas antre.">

    <!-- Preconnect & Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />

    <!-- Dark Mode Init Script (No Flash) -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 min-h-screen flex flex-col font-sans antialiased transition-colors duration-200">
    <!-- Accessible Skip to Content -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-emerald-600 focus:text-white focus:rounded-lg focus:shadow-lg focus:outline-none">
        Lewati ke konten utama
    </a>

    <!-- Top Government Notification Bar -->
    <aside aria-label="Informasi Resmi" class="bg-emerald-800 text-emerald-50 text-xs py-1.5 px-4 text-center font-medium tracking-wide border-b border-emerald-900/40">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 shrink-0 text-emerald-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                Portal Resmi Pelayanan Administrasi Mandiri Warga Kelurahan Ngawi
            </span>
            <span class="hidden md:inline-block text-emerald-200/90">
                Jam Pelayanan Kantor: Senin - Jumat (08.00 - 15.00 WIB)
            </span>
        </div>
    </aside>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group focus:outline-none focus:ring-2 focus:ring-emerald-500 rounded-xl p-1">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-700 flex items-center justify-center text-white shadow-md shadow-emerald-600/20 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">KELURAHAN NGAWI</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800">WARGA</span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Sistem Informasi Kelurahan Ngawi</p>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-1.5" aria-label="Menu Utama">
                    <a href="{{ route('home') }}" class="px-4 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'text-slate-700 hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        Beranda
                    </a>
                    <a href="{{ route('layanan-surat') }}" class="px-4 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('layanan-surat') ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'text-slate-700 hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        Ajukan Surat
                    </a>
                    <a href="{{ route('cek-surat') }}" class="px-4 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('cek-surat') ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'text-slate-700 hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                        Lacak Status
                    </a>
                </nav>

                <!-- Actions: Theme Toggle & Staff Login -->
                <div class="flex items-center gap-3">
                    <!-- Dark Mode Toggle Button -->
                    <button id="theme-toggle" type="button" aria-label="Ganti mode tampilan" class="p-2.5 rounded-xl text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <!-- Sun Icon (shown in dark mode) -->
                        <svg id="theme-toggle-light-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="5" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                        </svg>
                        <!-- Moon Icon (shown in light mode) -->
                        <svg id="theme-toggle-dark-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                    </button>

                    

                    <!-- Mobile Menu Hamburger Button -->
                    <button id="mobile-menu-btn" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi" class="md:hidden p-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-menu" class="hidden md:hidden py-4 border-t border-slate-200 dark:border-slate-800 space-y-1">
                <a href="{{ route('home') }}" class="block px-4 py-3 text-base font-medium rounded-lg {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 font-semibold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    Beranda
                </a>
                <a href="{{ route('layanan-surat') }}" class="block px-4 py-3 text-base font-medium rounded-lg {{ request()->routeIs('layanan-surat') ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 font-semibold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    Ajukan Surat Online
                </a>
                <a href="{{ route('cek-surat') }}" class="block px-4 py-3 text-base font-medium rounded-lg {{ request()->routeIs('cek-surat') ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 font-semibold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    Lacak Status Surat
                </a>
            </div>
        </div>
    </header>

    <!-- Main Dynamic Content Slot -->
    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 mt-20 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 lg:gap-12">
                <!-- Col 1: Profil -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-white">Kantor Kelurahan Ngawi</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Kecamatan Ngawi, Kabupaten Ngawi, Jawa Timur</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-md">
                        Mewujudkan pelayanan administrasi kependudukan yang prima, transparan, cepat, dan mudah diakses oleh seluruh lapisan masyarakat Ngawi.
                    </p>
                    <div class="text-xs text-slate-500 dark:text-slate-400 space-y-1">
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Jl. Raya Ngawi No. 12, Kelurahan Ngawi 63211
                        </p>
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            Telepon: (0351) 749000 | WhatsApp Layanan: 0812-3456-7890
                        </p>
                    </div>
                </div>

                <!-- Col 2: Menu Cepat -->
                <div>
                    <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">Layanan Warga</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li>
                            <a href="{{ route('layanan-surat') }}" class="text-slate-600 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors">
                                Pengajuan Surat Mandiri
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cek-surat') }}" class="text-slate-600 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors">
                                Lacak Berkas & Surat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#panduan" class="text-slate-600 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors">
                                Panduan Alur Pengajuan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#faq" class="text-slate-600 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors">
                                Pertanyaan Umum (FAQ)
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Jam Kerja & Petugas -->
                <div>
                    <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">Waktu Operasional</h3>
                    <div class="text-sm text-slate-600 dark:text-slate-400 space-y-2">
                        <div class="flex justify-between pb-1 border-b border-slate-100 dark:border-slate-800">
                            <span>Senin - Kamis</span>
                            <span class="font-medium text-slate-800 dark:text-slate-200">08.00 - 15.00</span>
                        </div>
                        <div class="flex justify-between pb-1 border-b border-slate-100 dark:border-slate-800">
                            <span>Jumat</span>
                            <span class="font-medium text-slate-800 dark:text-slate-200">08.00 - 14.30</span>
                        </div>
                        <div class="flex justify-between pb-1 border-b border-slate-100 dark:border-slate-800">
                            <span>Sabtu, Minggu & Libur</span>
                            <span class="text-rose-600 dark:text-rose-400 font-medium">Tutup</span>
                        </div>
                        <p class="text-xs text-slate-500 pt-1">
                            *Pengajuan surat online via portal dapat dikirimkan 24 jam setiap hari.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 dark:text-slate-400">
                <p>&copy; {{ date('Y') }} Pemerintah Kelurahan Ngawi. Hak cipta dilindungi undang-undang.</p>
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400 font-medium">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Sistem Pelayanan Aktif
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Theme Toggle & UI Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeToggleBtn = document.getElementById('theme-toggle');
            const lightIcon = document.getElementById('theme-toggle-light-icon');
            const darkIcon = document.getElementById('theme-toggle-dark-icon');
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            function updateIcons() {
                if (document.documentElement.classList.contains('dark')) {
                    lightIcon.classList.remove('hidden');
                    darkIcon.classList.add('hidden');
                } else {
                    lightIcon.classList.add('hidden');
                    darkIcon.classList.remove('hidden');
                }
            }

            updateIcons();

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function () {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                    updateIcons();
                });
            }

            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', function () {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    mobileBtn.setAttribute('aria-expanded', !isHidden);
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
