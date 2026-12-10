@extends('layouts.frontend')

@section('title', 'Lacak Status Surat')

@section('content')
<section class="py-10 lg:py-16 bg-gradient-to-b from-slate-50 to-white dark:from-slate-950 dark:to-slate-900 min-h-[60vh]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">

        <!-- Page Header -->
        <div class="text-center mb-10">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Lacak Status Pengajuan Surat</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">Masukkan Kode Pelacakan yang Anda dapatkan setelah mengajukan surat.</p>
        </div>

        <!-- Search Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-lg p-6 sm:p-8">
            <form id="search-form" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <label for="search-token" class="sr-only">Kode Pelacakan</label>
                    <input type="text" id="search-token" placeholder="Masukkan kode pelacakan surat..." required class="w-full px-4 py-3.5 text-sm bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent font-mono" value="{{ $token ?? '' }}">
                </div>
                <button type="submit" id="btn-search" class="px-6 py-3.5 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/30 disabled:opacity-50 flex items-center justify-center gap-2 whitespace-nowrap">
                    <svg id="search-spinner" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    <span id="search-text">Lacak Surat</span>
                </button>
            </form>

            <p id="search-error" class="text-xs text-red-600 dark:text-red-400 mt-2 hidden"></p>
        </div>

        <!-- Result Container -->
        <div id="result-container" class="hidden mt-8 space-y-6">

            <!-- Status Header Card -->
            <div id="status-card" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-lg overflow-hidden">
                <div id="status-banner" class="px-6 py-5 flex items-center gap-4">
                    <div id="status-icon" class="shrink-0 w-14 h-14 rounded-xl flex items-center justify-center"></div>
                    <div class="flex-1 min-w-0">
                        <p id="status-label" class="text-lg font-extrabold"></p>
                        <p id="status-jenis" class="text-sm opacity-80 truncate"></p>
                    </div>
                </div>

                <!-- Letter Details -->
                <div class="p-6 border-t border-slate-200/80 dark:border-slate-800 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-0.5">Pemohon</p>
                            <p id="detail-pemohon" class="text-sm font-semibold text-slate-900 dark:text-white"></p>
                            <p id="detail-nik" class="text-xs text-slate-500 font-mono"></p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-0.5">Wilayah</p>
                            <p id="detail-wilayah" class="text-sm font-semibold text-slate-900 dark:text-white"></p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-0.5">Tanggal Pengajuan</p>
                            <p id="detail-tanggal" class="text-sm font-semibold text-slate-900 dark:text-white"></p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-0.5">Nomor Surat</p>
                            <p id="detail-nomor" class="text-sm font-semibold text-slate-900 dark:text-white"></p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-0.5">Keperluan</p>
                        <p id="detail-keperluan" class="text-sm text-slate-700 dark:text-slate-300"></p>
                    </div>

                    <!-- Rejection Reason -->
                    <div id="detail-tolak-wrap" class="hidden p-4 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 rounded-xl">
                        <p class="text-xs font-bold text-red-700 dark:text-red-300 uppercase tracking-wider mb-1">Alasan Penolakan</p>
                        <p id="detail-tolak" class="text-sm text-red-800 dark:text-red-200"></p>
                    </div>
                </div>
            </div>

            <!-- Approval Timeline -->
            <div id="timeline-card" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-lg p-6">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-5">Riwayat Persetujuan</h3>
                <div id="timeline-items" class="relative space-y-6 pl-8 border-l-2 border-slate-200 dark:border-slate-800"></div>
                <div id="timeline-empty" class="hidden text-center py-6 text-sm text-slate-500">Belum ada riwayat persetujuan.</div>
            </div>

            <!-- Download PDF Action -->
            <div id="pdf-action" class="hidden">
                <a id="pdf-link" href="#" target="_blank" class="flex items-center justify-center gap-2 w-full py-4 text-base font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-2xl shadow-lg shadow-emerald-600/20 transition-all focus:outline-none focus:ring-4 focus:ring-emerald-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Unduh Surat Resmi (PDF)
                </a>
                <p class="text-xs text-center text-slate-500 mt-2">Surat resmi dilengkapi dengan QR Code keabsahan dokumen.</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const API = '/api/warga';
    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-token');
    const btnSearch = document.getElementById('btn-search');
    const searchSpinner = document.getElementById('search-spinner');
    const searchText = document.getElementById('search-text');
    const searchError = document.getElementById('search-error');
    const resultContainer = document.getElementById('result-container');

    // Auto-search if token is present from URL
    const initialToken = searchInput.value.trim();
    if (initialToken) { performSearch(initialToken); }

    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const token = searchInput.value.trim();
        if (!token) { showError('Masukkan kode pelacakan.'); return; }
        performSearch(token);
    });

    async function performSearch(token) {
        searchError.classList.add('hidden');
        resultContainer.classList.add('hidden');

        btnSearch.disabled = true;
        searchSpinner.classList.remove('hidden');
        searchText.textContent = 'Mencari...';

        try {
            const res = await fetch(API + '/surat/' + encodeURIComponent(token) + '/status', {
                headers: { 'Accept': 'application/json' }
            });

            const data = await res.json();

            if (!res.ok) {
                showError(data.message || 'Surat tidak ditemukan. Periksa kembali kode pelacakan Anda.');
                return;
            }

            renderResult(data.data, token);

        } catch (err) {
            showError('Gagal terhubung ke server. Periksa koneksi internet Anda.');
        } finally {
            btnSearch.disabled = false;
            searchSpinner.classList.add('hidden');
            searchText.textContent = 'Lacak Surat';
        }
    }

    function showError(msg) {
        searchError.textContent = msg;
        searchError.classList.remove('hidden');
    }

    function renderResult(d, token) {
        // Status banner styling
        const statusBanner = document.getElementById('status-banner');
        const statusIcon = document.getElementById('status-icon');
        const statusLabel = document.getElementById('status-label');
        const statusJenis = document.getElementById('status-jenis');

        const statusConfig = getStatusConfig(d.status);
        statusBanner.className = 'px-6 py-5 flex items-center gap-4 ' + statusConfig.bannerClass;
        statusIcon.className = 'shrink-0 w-14 h-14 rounded-xl flex items-center justify-center ' + statusConfig.iconBg;
        statusIcon.innerHTML = statusConfig.iconSvg;
        statusLabel.className = 'text-lg font-extrabold ' + statusConfig.textClass;
        statusLabel.textContent = d.status_label;
        statusJenis.className = 'text-sm truncate ' + statusConfig.subtextClass;
        statusJenis.textContent = d.jenis_surat;

        // Details
        document.getElementById('detail-pemohon').textContent = d.pemohon?.nama || '-';
        document.getElementById('detail-nik').textContent = d.pemohon?.nik || '';
        document.getElementById('detail-wilayah').textContent = 'RT ' + (d.rt || '-') + ' / RW ' + (d.rw || '-');
        document.getElementById('detail-tanggal').textContent = formatDate(d.tanggal_pengajuan);
        document.getElementById('detail-nomor').textContent = d.nomor_surat || 'Belum diterbitkan';
        document.getElementById('detail-keperluan').textContent = d.keperluan || '-';

        // Rejection reason
        const tolakWrap = document.getElementById('detail-tolak-wrap');
        if (d.alasan_tolak) {
            document.getElementById('detail-tolak').textContent = d.alasan_tolak;
            tolakWrap.classList.remove('hidden');
        } else {
            tolakWrap.classList.add('hidden');
        }

        // Timeline
        renderTimeline(d.approvals || [], d.status);

        // PDF download
        const pdfAction = document.getElementById('pdf-action');
        if (d.can_download_pdf) {
            document.getElementById('pdf-link').href = API + '/surat/' + encodeURIComponent(token) + '/pdf';
            pdfAction.classList.remove('hidden');
        } else {
            pdfAction.classList.add('hidden');
        }

        resultContainer.classList.remove('hidden');
        resultContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function renderTimeline(approvals, currentStatus) {
        const container = document.getElementById('timeline-items');
        const empty = document.getElementById('timeline-empty');
        container.innerHTML = '';

        if (!approvals.length) {
            empty.classList.remove('hidden');
            return;
        }
        empty.classList.add('hidden');

        approvals.forEach(function(a) {
            const isApproved = a.keputusan === 'disetujui';
            const isRejected = a.keputusan === 'ditolak';
            const dotColor = isApproved ? 'bg-emerald-500' : (isRejected ? 'bg-red-500' : 'bg-amber-500');
            const textColor = isApproved ? 'text-emerald-700 dark:text-emerald-300' : (isRejected ? 'text-red-700 dark:text-red-300' : 'text-amber-700 dark:text-amber-300');

            const item = document.createElement('div');
            item.className = 'relative';
            item.innerHTML = `
                <div class="absolute -left-[1.4rem] top-1 w-3 h-3 rounded-full ${dotColor} border-2 border-white dark:border-slate-900"></div>
                <div>
                    <p class="text-sm font-bold text-slate-900 dark:text-white">${a.tahap_label}</p>
                    <p class="text-xs ${textColor} font-semibold capitalize">${a.keputusan}${a.user ? ' — ' + a.user : ''}</p>
                    ${a.catatan ? '<p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">' + a.catatan + '</p>' : ''}
                    ${a.diputuskan_pada ? '<p class="text-xs text-slate-400 mt-0.5">' + formatDate(a.diputuskan_pada) + '</p>' : ''}
                </div>
            `;
            container.appendChild(item);
        });
    }

    function getStatusConfig(status) {
        const configs = {
            'terbit': {
                bannerClass: 'bg-emerald-50 dark:bg-emerald-950/40',
                iconBg: 'bg-emerald-100 dark:bg-emerald-900 text-emerald-600 dark:text-emerald-300',
                iconSvg: '<svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>',
                textClass: 'text-emerald-900 dark:text-emerald-100',
                subtextClass: 'text-emerald-700 dark:text-emerald-300',
            },
            'dibatalkan': {
                bannerClass: 'bg-slate-100 dark:bg-slate-800',
                iconBg: 'bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400',
                iconSvg: '<svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>',
                textClass: 'text-slate-800 dark:text-slate-200',
                subtextClass: 'text-slate-500 dark:text-slate-400',
            },
        };

        // Rejected statuses
        if (status?.startsWith('ditolak')) {
            return {
                bannerClass: 'bg-red-50 dark:bg-red-950/40',
                iconBg: 'bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-300',
                iconSvg: '<svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>',
                textClass: 'text-red-900 dark:text-red-100',
                subtextClass: 'text-red-700 dark:text-red-300',
            };
        }

        // Waiting statuses
        if (status?.startsWith('menunggu')) {
            return {
                bannerClass: 'bg-amber-50 dark:bg-amber-950/40',
                iconBg: 'bg-amber-100 dark:bg-amber-900 text-amber-600 dark:text-amber-300',
                iconSvg: '<svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>',
                textClass: 'text-amber-900 dark:text-amber-100',
                subtextClass: 'text-amber-700 dark:text-amber-300',
            };
        }

        return configs[status] || configs['dibatalkan'];
    }

    function formatDate(isoString) {
        if (!isoString) return '-';
        const d = new Date(isoString);
        return d.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' });
    }
});
</script>
@endpush
