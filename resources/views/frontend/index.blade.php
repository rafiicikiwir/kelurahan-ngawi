@extends('layouts.frontend')

@section('title', 'Beranda Pelayanan Administrasi Warga')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-b from-emerald-50/70 via-white to-slate-50 dark:from-slate-900 dark:via-slate-950 dark:to-slate-950 pt-12 pb-20 lg:pt-20 lg:pb-28 border-b border-slate-200/80 dark:border-slate-800">
    <!-- Subtle Background Pattern -->
    <div class="absolute inset-0 bg-[radial-gradient(#10b981_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none" aria-hidden="true"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto space-y-6">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-100/80 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 text-xs font-semibold tracking-wide">
                <span class="w-2 h-2 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>
                Pelayanan Cepat & Bebas Biaya Retribusi
            </div>

            <!-- Title -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                Layanan Surat Mandiri <span class="text-emerald-600 dark:text-emerald-400">Kelurahan Ngawi</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed font-normal">
                Urus dokumen kependudukan dan surat pengantar dari rumah tanpa antre. Cukup ketik NIK, pantau persetujuan RT/RW hingga tanda tangan Lurah secara transparan.
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 pt-2">
                <a href="{{ route('layanan-surat') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-4 text-base font-bold text-white bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-600 dark:hover:bg-emerald-500 rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-emerald-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Ajukan Surat Sekarang
                </a>
                <a href="{{ route('cek-surat') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-4 text-base font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-700 shadow-sm transition-all focus:outline-none focus:ring-4 focus:ring-slate-300/30">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Lacak Status Pengajuan
                </a>
            </div>

            <!-- Quick Token Search Bar -->
            <div class="pt-6 max-w-lg mx-auto">
                <form action="{{ route('cek-surat') }}" method="GET" class="relative flex items-center">
                    <input type="text" name="token" placeholder="Punya kode pelacakan? Ketik di sini..." required class="w-full pl-11 pr-24 py-3.5 text-sm bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl shadow-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    <div class="absolute left-3.5 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <button type="submit" class="absolute right-1.5 px-4 py-2 text-xs font-bold text-white bg-slate-800 hover:bg-slate-900 dark:bg-emerald-600 dark:hover:bg-emerald-500 rounded-lg transition-colors">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Real-time Stats Strip -->
<section class="border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="p-3">
                <p class="text-2xl sm:text-4xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ number_format($stats['total_penduduk'] ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Warga Terdaftar</p>
            </div>
            <div class="p-3">
                <p class="text-2xl sm:text-4xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ number_format($stats['total_surat'] ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Surat Diterbitkan</p>
            </div>
            <div class="p-3">
                <p class="text-2xl sm:text-4xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $stats['total_rt'] ?? 0 }} RT</p>
                <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Rukun Tetangga</p>
            </div>
            <div class="p-3">
                <p class="text-2xl sm:text-4xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $stats['total_rw'] ?? 0 }} RW</p>
                <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Rukun Warga</p>
            </div>
        </div>
    </div>
</section>

<!-- 3-Step Simple Guide for Citizens -->
<section id="panduan" class="py-16 lg:py-24 bg-slate-50 dark:bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mb-2">Sangat Mudah Dipahami</h2>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Alur Pengajuan Surat Dalam 3 Langkah</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">Warga tidak perlu repot membuat akun. Semua proses cukup menggunakan NIK Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl p-7 border border-slate-200 dark:border-slate-800 shadow-xs relative">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 font-extrabold text-lg flex items-center justify-center mb-5">
                    1
                </div>
                <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Pilih Surat & Isi NIK</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                    Pilih jenis surat yang Anda butuhkan (SKU, Domisili, SKCK, dll). Masukkan 16 digit NIK untuk verifikasi identitas kependudukan Anda secara otomatis.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl p-7 border border-slate-200 dark:border-slate-800 shadow-xs relative">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 font-extrabold text-lg flex items-center justify-center mb-5">
                    2
                </div>
                <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Verifikasi RT & RW</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                    Setelah dikirim, permohonan Anda langsung masuk ke dashboard Ketua RT setempat untuk verifikasi awal, lalu diteruskan ke RW dan Lurah Ngawi.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl p-7 border border-slate-200 dark:border-slate-800 shadow-xs relative">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 font-extrabold text-lg flex items-center justify-center mb-5">
                    3
                </div>
                <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Unduh Surat Resmi (PDF)</h4>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                    Surat yang telah disetujui langsung memiliki QR Code Keabsahan Resmi dan dapat diunduh dalam format PDF atau dicetak langsung.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Available Services Catalog -->
<section id="layanan" class="py-16 lg:py-24 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mb-2">Daftar Layanan</h2>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Jenis Surat Yang Dapat Diajukan</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Pilih jenis surat di bawah ini untuk memulai pengisian formulir online.</p>
            </div>
            <div>
                <a href="{{ route('layanan-surat') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 hover:underline">
                    Lihat Semua Formulir
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($jenisSurats as $surat)
                <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200/90 dark:border-slate-800 rounded-2xl p-6 flex flex-col justify-between hover:border-emerald-500/50 hover:shadow-md transition-all duration-200 group">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300 uppercase tracking-wider">
                                {{ strtoupper($surat->level) }}
                            </span>
                            <span class="text-xs font-mono text-slate-400">
                                {{ $surat->kode }}
                            </span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                            {{ $surat->nama }}
                        </h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                            @if($surat->field_tambahan && count($surat->field_tambahan) > 0)
                                Membutuhkan data pendukung: {{ implode(', ', array_column($surat->field_tambahan, 'label')) }}
                            @else
                                Tanpa berkas tambahan, langsung verifikasi data kependudukan.
                            @endif
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-200/70 dark:border-slate-800 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Bebas Biaya (Gratis)</span>
                        <a href="{{ route('layanan-surat', ['jenis' => $surat->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            Ajukan Surat
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-slate-500">
                    Belum ada jenis surat yang diaktifkan.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Citizen FAQ Section -->
<section id="faq" class="py-16 lg:py-24 bg-slate-50 dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mb-2">Bantuan & Informasi</h2>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Pertanyaan Yang Sering Diajukan Warga</h3>
        </div>

        <div class="space-y-4">
            <details class="group bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 transition-all [&_summary::-webkit-details-marker]:hidden">
                <summary class="flex items-center justify-between cursor-pointer font-bold text-slate-900 dark:text-white">
                    <span>Apakah saya harus membuat akun untuk mengajukan surat?</span>
                    <svg class="w-5 h-5 text-emerald-600 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </summary>
                <p class="mt-4 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Tidak perlu. Anda cukup memasukkan 16 digit Nomor Induk Kependudukan (NIK) Anda yang terdaftar di Kelurahan Ngawi. Sistem akan memvalidasi data Anda secara otomatis.
                </p>
            </details>

            <details class="group bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 transition-all [&_summary::-webkit-details-marker]:hidden">
                <summary class="flex items-center justify-between cursor-pointer font-bold text-slate-900 dark:text-white">
                    <span>Berapa lama waktu proses pengajuan surat hingga terbit?</span>
                    <svg class="w-5 h-5 text-emerald-600 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </summary>
                <p class="mt-4 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Untuk surat tingkat RT biasanya disetujui dalam hitungan jam. Untuk surat tingkat Kelurahan yang memerlukan persetujuan RT, RW, dan tanda tangan Lurah, rata-rata membutuhkan waktu 1 hari kerja selama jam dinas.
                </p>
            </details>

            <details class="group bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 transition-all [&_summary::-webkit-details-marker]:hidden">
                <summary class="flex items-center justify-between cursor-pointer font-bold text-slate-900 dark:text-white">
                    <span>Bagaimana cara mengetahui bahwa surat sudah selesai?</span>
                    <svg class="w-5 h-5 text-emerald-600 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </summary>
                <p class="mt-4 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Anda dapat membuka menu <strong>Lacak Status</strong> dan memasukkan Kode Token Pelacakan yang Anda dapatkan setelah mengirim formulir. Jika status sudah <em>Terbit</em>, tombol <strong>Unduh PDF</strong> akan otomatis muncul.
                </p>
            </details>

            <details class="group bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 transition-all [&_summary::-webkit-details-marker]:hidden">
                <summary class="flex items-center justify-between cursor-pointer font-bold text-slate-900 dark:text-white">
                    <span>Apakah ada pungutan biaya dalam pembuatan surat?</span>
                    <svg class="w-5 h-5 text-emerald-600 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </summary>
                <p class="mt-4 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    Seluruh layanan permohonan surat keterangan dan administrasi kependudukan di Kelurahan Ngawi adalah <strong>GRATIS (Rp 0,-)</strong> tanpa pungutan liar.
                </p>
            </details>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-14 bg-gradient-to-r from-emerald-800 to-teal-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <h3 class="text-2xl sm:text-3xl font-extrabold">Butuh Bantuan Langsung dari Petugas?</h3>
        <p class="text-emerald-100 max-w-xl mx-auto text-sm leading-relaxed">
            Jika data NIK Anda belum terdaftar atau mengalami kendala teknis saat mengisi formulir, silakan hubungi kontak bantuan WhatsApp Kelurahan Ngawi.
        </p>
        <div class="pt-2">
            <a href="https://wa.me/6281234567890?text=Halo%20Kelurahan%20Ngawi,%20saya%20butuh%20bantuan%20terkait%20layanan%20surat" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3.5 bg-white text-emerald-900 hover:bg-emerald-50 rounded-xl font-bold text-sm shadow-md transition-all">
                <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                </svg>
                Hubungi Petugas via WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection
