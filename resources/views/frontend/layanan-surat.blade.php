@extends('layouts.frontend')

@section('title', 'Ajukan Surat Online')

@section('content')
<section class="py-10 lg:py-16 bg-gradient-to-b from-emerald-50/50 to-slate-50 dark:from-slate-900 dark:to-slate-950 min-h-[60vh]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">

        <!-- Page Header -->
        <div class="text-center mb-10">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Formulir Pengajuan Surat Mandiri</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">Isi formulir di bawah ini. Pastikan NIK Anda sudah terdaftar di Kelurahan Ngawi.</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-lg overflow-hidden">

            <!-- Step Indicator -->
            <div class="bg-slate-50 dark:bg-slate-950 border-b border-slate-200 dark:border-slate-800 px-6 py-4">
                <div class="flex items-center justify-between max-w-md mx-auto">
                    <div id="step-indicator-1" class="flex items-center gap-2">
                        <span class="step-num w-8 h-8 rounded-full bg-emerald-600 text-white text-sm font-bold flex items-center justify-center">1</span>
                        <span class="text-xs font-semibold text-emerald-700 dark:text-emerald-300 hidden sm:inline">Verifikasi Warga</span>
                    </div>
                    <div class="flex-1 h-0.5 bg-slate-300 dark:bg-slate-700 mx-3" id="step-line-1"></div>
                    <div id="step-indicator-2" class="flex items-center gap-2">
                        <span class="step-num w-8 h-8 rounded-full bg-slate-300 dark:bg-slate-700 text-slate-600 dark:text-slate-400 text-sm font-bold flex items-center justify-center">2</span>
                        <span class="text-xs font-medium text-slate-500 hidden sm:inline">Isi Formulir</span>
                    </div>
                    <div class="flex-1 h-0.5 bg-slate-300 dark:bg-slate-700 mx-3" id="step-line-2"></div>
                    <div id="step-indicator-3" class="flex items-center gap-2">
                        <span class="step-num w-8 h-8 rounded-full bg-slate-300 dark:bg-slate-700 text-slate-600 dark:text-slate-400 text-sm font-bold flex items-center justify-center">3</span>
                        <span class="text-xs font-medium text-slate-500 hidden sm:inline">Selesai</span>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8" id="form-body">

                <!-- Step 1: NIK Verification -->
                <div id="step-1">
                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Verifikasi Data Kependudukan</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Masukkan 16 digit NIK sesuai Kartu Tanda Penduduk (KTP) Anda</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="nik" class="block text-sm font-semibold text-slate-900 dark:text-white mb-1.5">Nomor Induk Kependudukan (NIK) <span class="text-red-500">*</span></label>
                            <input type="text" id="nik" name="nik" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" required placeholder="Contoh: 3517041234560001" class="w-full px-4 py-3.5 text-base font-mono bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all" autocomplete="off">
                            <p id="nik-error" class="text-xs text-red-600 mt-1.5 hidden"></p>
                            <p class="text-xs text-slate-500 mt-1.5">NIK terdapat pada KTP atau Kartu Keluarga (KK) Anda</p>
                        </div>

                        <button type="button" id="btn-verify" class="w-full py-3.5 text-base font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/30 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <svg id="verify-spinner" class="hidden animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            <span id="verify-text">Verifikasi NIK Saya</span>
                        </button>
                    </div>

                    <!-- Verified Info Display -->
                    <div id="warga-info" class="hidden mt-6 p-5 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300 dark:border-emerald-800 rounded-xl">
                        <div class="flex items-start gap-3">
                            <div class="p-1.5 rounded-lg bg-emerald-200 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-300 mt-0.5">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                            <div class="flex-1 space-y-1">
                                <p class="text-sm font-bold text-emerald-900 dark:text-emerald-200">Data Warga Ditemukan</p>
                                <p class="text-sm text-emerald-800 dark:text-emerald-300"><span class="font-medium">Nama:</span> <span id="warga-nama"></span></p>
                                <p class="text-xs text-emerald-700 dark:text-emerald-400"><span class="font-medium">Alamat:</span> <span id="warga-alamat"></span> — RT <span id="warga-rt"></span> / RW <span id="warga-rw"></span></p>
                            </div>
                        </div>
                        <button type="button" id="btn-next-step2" class="mt-4 w-full py-3 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors focus:outline-none focus:ring-4 focus:ring-emerald-500/30 flex items-center justify-center gap-2">
                            Ya, Data Saya Benar — Lanjutkan
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Fill Form -->
                <div id="step-2" class="hidden">
                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Formulir Permohonan Surat</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Lengkapi informasi di bawah ini lalu tekan kirim</p>
                    </div>

                    <form id="surat-form" class="space-y-5">
                        <!-- Jenis Surat Selector -->
                        <div>
                            <label for="jenis_surat_id" class="block text-sm font-semibold text-slate-900 dark:text-white mb-1.5">Pilih Jenis Surat <span class="text-red-500">*</span></label>
                            <select id="jenis_surat_id" name="jenis_surat_id" required class="w-full px-4 py-3.5 text-sm bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                                <option value="">— Pilih jenis surat —</option>
                                @foreach($jenisSurats as $js)
                                    <option value="{{ $js->id }}" data-kode="{{ $js->kode }}" data-nama="{{ $js->nama }}" data-fields='@json($js->field_tambahan ?? [])' @if($selectedId == $js->id) selected @endif>
                                        {{ $js->nama }} ({{ strtoupper($js->level) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Keperluan / Tujuan -->
                        <div>
                            <label for="keperluan" class="block text-sm font-semibold text-slate-900 dark:text-white mb-1.5">Keperluan / Tujuan Surat <span class="text-red-500">*</span></label>
                            <textarea id="keperluan" name="keperluan" rows="3" maxlength="500" required placeholder="Contoh: Untuk persyaratan pendaftaran SIM di Polres Ngawi" class="w-full px-4 py-3 text-sm bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent resize-y"></textarea>
                            <p class="text-xs text-slate-500 mt-1 text-right"><span id="keperluan-count">0</span>/500 karakter</p>
                        </div>

                        <!-- Dynamic Additional Fields Container -->
                        <div id="dynamic-fields" class="space-y-4 hidden"></div>

                        <!-- Form Error Display -->
                        <div id="form-error" class="hidden p-4 bg-red-50 dark:bg-red-950/40 border border-red-300 dark:border-red-800 rounded-xl text-sm text-red-700 dark:text-red-300"></div>

                        <!-- Submit Actions -->
                        <div class="flex gap-3 pt-2">
                            <button type="button" id="btn-back-step1" class="px-5 py-3.5 text-sm font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-slate-400 border border-slate-300 dark:border-slate-700">
                                Kembali
                            </button>
                            <button type="submit" id="btn-submit" class="flex-1 py-3.5 text-base font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/30 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                                <svg id="submit-spinner" class="hidden animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                <span id="submit-text">Kirim Permohonan Surat</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Step 3: Success -->
                <div id="step-3" class="hidden text-center py-6">
                    <div class="w-20 h-20 mx-auto rounded-full bg-emerald-100 dark:bg-emerald-950/80 flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                    <h2 class="text-xl font-extrabold text-slate-900 dark:text-white mb-2">Permohonan Berhasil Dikirim!</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">Simpan kode pelacakan berikut untuk memantau status pengajuan Anda:</p>

                    <div class="bg-slate-100 dark:bg-slate-800 rounded-xl p-5 mb-6 space-y-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Kode Pelacakan</p>
                        <p id="result-token" class="text-xl font-mono font-bold text-emerald-700 dark:text-emerald-300 select-all break-all"></p>
                        <button type="button" id="btn-copy-token" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-700 rounded-lg border border-slate-300 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" ry="2" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                            <span>Salin Kode</span>
                        </button>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a id="result-track-link" href="#" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Lacak Status Sekarang
                        </a>
                        <a href="{{ route('layanan-surat') }}" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 text-sm font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl border border-slate-300 dark:border-slate-700 transition-colors">
                            Ajukan Surat Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Notice -->
        <div class="mt-8 text-center space-y-1">
            <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center justify-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke-width="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4" stroke-width="2"/></svg>
                Data NIK Anda hanya digunakan untuk verifikasi kependudukan dan tidak disimpan di perangkat ini.
            </p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const API = '/api/warga';
    let verifiedNik = null;

    // Elements
    const nikInput = document.getElementById('nik');
    const btnVerify = document.getElementById('btn-verify');
    const verifySpinner = document.getElementById('verify-spinner');
    const verifyText = document.getElementById('verify-text');
    const nikError = document.getElementById('nik-error');
    const wargaInfo = document.getElementById('warga-info');
    const btnNextStep2 = document.getElementById('btn-next-step2');
    const btnBackStep1 = document.getElementById('btn-back-step1');
    const suratForm = document.getElementById('surat-form');
    const jenisSuratSelect = document.getElementById('jenis_surat_id');
    const dynamicFields = document.getElementById('dynamic-fields');
    const keperluanTextarea = document.getElementById('keperluan');
    const keperluanCount = document.getElementById('keperluan-count');
    const formError = document.getElementById('form-error');
    const btnSubmit = document.getElementById('btn-submit');
    const submitSpinner = document.getElementById('submit-spinner');
    const submitText = document.getElementById('submit-text');

    // Auto-select jenis surat from URL
    const selectedId = '{{ $selectedId ?? '' }}';
    if (selectedId && jenisSuratSelect) {
        jenisSuratSelect.value = selectedId;
        renderDynamicFields();
    }

    // Keperluan character counter
    keperluanTextarea.addEventListener('input', function() {
        keperluanCount.textContent = this.value.length;
    });

    // NIK input: numbers only, auto-trigger on 16 digits
    nikInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').slice(0, 16);
        nikError.classList.add('hidden');
        wargaInfo.classList.add('hidden');
    });

    // Step 1: Verify NIK
    btnVerify.addEventListener('click', verifyNik);
    nikInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); verifyNik(); }
    });

    async function verifyNik() {
        const nik = nikInput.value.trim();
        if (nik.length !== 16 || !/^\d{16}$/.test(nik)) {
            showNikError('NIK harus terdiri dari 16 digit angka.');
            return;
        }

        setLoading(btnVerify, verifySpinner, verifyText, 'Memverifikasi...', true);

        try {
            const res = await fetch(API + '/cek-nik', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ nik })
            });

            const data = await res.json();

            if (!res.ok) {
                showNikError(data.message || data.errors?.nik?.[0] || 'NIK tidak ditemukan. Pastikan NIK Anda sudah terdaftar di Kelurahan Ngawi.');
                return;
            }

            verifiedNik = nik;
            document.getElementById('warga-nama').textContent = data.data.nama;
            document.getElementById('warga-alamat').textContent = data.data.alamat || '-';
            document.getElementById('warga-rt').textContent = data.data.rt || '-';
            document.getElementById('warga-rw').textContent = data.data.rw || '-';
            wargaInfo.classList.remove('hidden');

        } catch (err) {
            showNikError('Gagal terhubung ke server. Periksa koneksi internet Anda.');
        } finally {
            setLoading(btnVerify, verifySpinner, verifyText, 'Verifikasi NIK Saya', false);
        }
    }

    function showNikError(msg) {
        nikError.textContent = msg;
        nikError.classList.remove('hidden');
        wargaInfo.classList.add('hidden');
    }

    // Step navigation
    btnNextStep2.addEventListener('click', () => goToStep(2));
    btnBackStep1.addEventListener('click', () => goToStep(1));

    function goToStep(step) {
        document.getElementById('step-1').classList.toggle('hidden', step !== 1);
        document.getElementById('step-2').classList.toggle('hidden', step !== 2);
        document.getElementById('step-3').classList.toggle('hidden', step !== 3);

        if (step === 2) {
            renderDynamicFields();
        }

        // Update step indicators
        for (let i = 1; i <= 3; i++) {
            const indicator = document.getElementById(`step-indicator-${i}`);
            const num = indicator.querySelector('.step-num');
            if (i < step) {
                num.className = 'step-num w-8 h-8 rounded-full bg-emerald-600 text-white text-sm font-bold flex items-center justify-center';
                num.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>';
            } else if (i === step) {
                num.className = 'step-num w-8 h-8 rounded-full bg-emerald-600 text-white text-sm font-bold flex items-center justify-center';
                num.textContent = i;
            } else {
                num.className = 'step-num w-8 h-8 rounded-full bg-slate-300 dark:bg-slate-700 text-slate-600 dark:text-slate-400 text-sm font-bold flex items-center justify-center';
                num.textContent = i;
            }
        }

        // Update step lines
        const line1 = document.getElementById('step-line-1');
        const line2 = document.getElementById('step-line-2');
        line1.className = step > 1 ? 'flex-1 h-0.5 bg-emerald-500 mx-3 transition-colors' : 'flex-1 h-0.5 bg-slate-300 dark:bg-slate-700 mx-3 transition-colors';
        line2.className = step > 2 ? 'flex-1 h-0.5 bg-emerald-500 mx-3 transition-colors' : 'flex-1 h-0.5 bg-slate-300 dark:bg-slate-700 mx-3 transition-colors';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Dynamic fields for selected jenis surat
    jenisSuratSelect.addEventListener('change', renderDynamicFields);

    const defaultKeperluanPlaceholder = 'Contoh: Untuk persyaratan administrasi di instansi terkait';
    const keperluanPlaceholdersByKode = {
        'SRT-RT': 'Contoh: Untuk surat pengantar pembuatan SKCK atau pengurusan administrasi di tingkat RW/Kelurahan',
        'SRT-RW': 'Contoh: Untuk surat pengantar pengurusan administrasi ke tingkat Kelurahan',
        'DOM': 'Contoh: Untuk persyaratan melamar pekerjaan, pembukaan rekening bank, atau pendaftaran sekolah',
        'SKD': 'Contoh: Untuk persyaratan melamar pekerjaan, pembukaan rekening bank, atau pendaftaran sekolah',
        'KTPKK': 'Contoh: Untuk pengantar pembuatan atau pembaruan KTP/Kartu Keluarga di Disdukcapil',
        'SKTM': 'Contoh: Untuk persyaratan pengajuan bantuan sosial (bansos), KIP Kuliah, atau keringanan biaya rumah sakit',
        'USH': 'Contoh: Untuk persyaratan pengajuan kredit usaha (KUR) di bank atau perizinan UMKM',
        'SKU': 'Contoh: Untuk persyaratan pengajuan kredit usaha (KUR) di bank atau perizinan UMKM',
        'KEL': 'Contoh: Untuk persyaratan pengurusan akta kelahiran dan pembaruan Kartu Keluarga',
        'MTI': 'Contoh: Untuk persyaratan pengurusan akta kematian, BPJS, atau administrasi ahli waris',
        'PND': 'Contoh: Untuk persyaratan pengajuan surat pindah domisili ke alamat tujuan',
        'SKCK': 'Contoh: Untuk persyaratan pendaftaran kerja atau pembuatan SKCK di Polres/Polsek',
    };

    function updateKeperluanPlaceholder(selectedOption) {
        if (!selectedOption || !selectedOption.value) {
            keperluanTextarea.placeholder = defaultKeperluanPlaceholder;
            return;
        }
        const kode = (selectedOption.dataset.kode || '').toUpperCase();
        if (keperluanPlaceholdersByKode[kode]) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode[kode];
            return;
        }
        const nama = (selectedOption.dataset.nama || '').toLowerCase();
        if (nama.includes('tidak mampu') || nama.includes('sktm')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['SKTM'];
        } else if (nama.includes('domisili')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['DOM'];
        } else if (nama.includes('usaha')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['USH'];
        } else if (nama.includes('kelahiran')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['KEL'];
        } else if (nama.includes('kematian')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['MTI'];
        } else if (nama.includes('pindah')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['PND'];
        } else if (nama.includes('skck') || nama.includes('berkelakuan baik')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['SKCK'];
        } else if (nama.includes('ktp') || nama.includes('kartu keluarga')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['KTPKK'];
        } else if (nama.includes('rt')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['SRT-RT'];
        } else if (nama.includes('rw')) {
            keperluanTextarea.placeholder = keperluanPlaceholdersByKode['SRT-RW'];
        } else {
            keperluanTextarea.placeholder = defaultKeperluanPlaceholder;
        }
    }

    function renderDynamicFields() {
        const selected = jenisSuratSelect.options[jenisSuratSelect.selectedIndex];
        updateKeperluanPlaceholder(selected);
        if (!selected || !selected.value) {
            dynamicFields.classList.add('hidden');
            dynamicFields.innerHTML = '';
            return;
        }

        let fields = [];
        try { fields = JSON.parse(selected.dataset.fields || '[]'); } catch(e) {}

        if (!fields || fields.length === 0) {
            dynamicFields.classList.add('hidden');
            dynamicFields.innerHTML = '';
            return;
        }

        dynamicFields.classList.remove('hidden');
        dynamicFields.innerHTML = '<p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider border-t border-slate-200 dark:border-slate-800 pt-4">Informasi Tambahan</p>';

        fields.forEach(function(field) {
            const wrap = document.createElement('div');
            const label = document.createElement('label');
            label.className = 'block text-sm font-semibold text-slate-900 dark:text-white mb-1.5';
            label.textContent = field.label;
            label.setAttribute('for', 'field-' + field.key);
            wrap.appendChild(label);

            let input;
            if (field.type === 'textarea') {
                input = document.createElement('textarea');
                input.rows = 2;
            } else {
                input = document.createElement('input');
                input.type = field.type === 'number' ? 'number' : 'text';
            }
            input.id = 'field-' + field.key;
            input.name = 'data_tambahan[' + field.key + ']';
            input.className = 'w-full px-4 py-3 text-sm bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent';
            if (field.placeholder) input.placeholder = field.placeholder;
            wrap.appendChild(input);
            dynamicFields.appendChild(wrap);
        });
    }

    // Step 2: Submit form
    suratForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        formError.classList.add('hidden');

        if (!verifiedNik) {
            goToStep(1);
            return;
        }

        const jenisSuratId = jenisSuratSelect.value;
        const keperluan = keperluanTextarea.value.trim();

        if (!jenisSuratId) { showFormError('Silakan pilih jenis surat.'); return; }
        if (!keperluan) { showFormError('Silakan isi tujuan/keperluan surat.'); return; }

        // Collect dynamic fields
        const dataTambahan = {};
        dynamicFields.querySelectorAll('input, textarea').forEach(function(el) {
            const key = el.name.replace('data_tambahan[', '').replace(']', '');
            if (el.value.trim()) dataTambahan[key] = el.value.trim();
        });

        setLoading(btnSubmit, submitSpinner, submitText, 'Mengirim...', true);

        try {
            const res = await fetch(API + '/surat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({
                    jenis_surat_id: parseInt(jenisSuratId),
                    nik: verifiedNik,
                    keperluan: keperluan,
                    data_tambahan: Object.keys(dataTambahan).length ? dataTambahan : null,
                })
            });

            const data = await res.json();

            if (!res.ok) {
                const msg = data.message || Object.values(data.errors || {}).flat().join(' ') || 'Gagal mengirim permohonan.';
                showFormError(msg);
                return;
            }

            // Success!
            const token = data.data.verifikasi_token;
            document.getElementById('result-token').textContent = token;
            document.getElementById('result-track-link').href = '/cek-surat/' + token;
            goToStep(3);

        } catch (err) {
            showFormError('Gagal terhubung ke server. Periksa koneksi internet Anda.');
        } finally {
            setLoading(btnSubmit, submitSpinner, submitText, 'Kirim Permohonan Surat', false);
        }
    });

    function showFormError(msg) {
        formError.textContent = msg;
        formError.classList.remove('hidden');
    }

    // Copy token
    document.getElementById('btn-copy-token').addEventListener('click', async function() {
        const token = document.getElementById('result-token').textContent.trim();
        const label = this.querySelector('span');
        if (!token) return;

        let copied = false;
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(token);
                copied = true;
            } catch (e) {}
        }

        if (!copied) {
            const ta = document.createElement('textarea');
            ta.value = token;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            ta.setSelectionRange(0, token.length);
            try {
                copied = document.execCommand('copy');
            } finally {
                document.body.removeChild(ta);
            }
        }

        if (copied) {
            label.textContent = 'Tersalin!';
            setTimeout(() => { label.textContent = 'Salin Kode'; }, 2000);
        }
    });

    // Utility
    function setLoading(btn, spinner, text, label, loading) {
        btn.disabled = loading;
        spinner.classList.toggle('hidden', !loading);
        text.textContent = label;
    }
});
</script>
@endpush
