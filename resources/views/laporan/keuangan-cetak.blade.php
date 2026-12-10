<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - {{ $laporan['kas']->nama }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        @page {
            size: a4 portrait;
            margin: 15mm 20mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #111;
            line-height: 1.4;
            background: #fff;
            padding: 15mm 20mm;
        }

        .no-print {
            font-family: Arial, -apple-system, sans-serif;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            background: #059669;
            color: white;
            border: none;
            border-radius: 6px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .btn-print:hover {
            background: #047857;
        }

        /* KOP SURAT RESMI */
        .kop {
            text-align: center;
            margin-bottom: 0;
        }

        .kop .pemda {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop .kecamatan {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop .kelurahan {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 2px 0;
        }

        .kop .alamat {
            font-size: 9pt;
            font-style: italic;
            color: #333;
        }

        .kop-separator {
            margin-top: 6px;
            margin-bottom: 18px;
            border-top: 2.5px solid #000;
            border-bottom: 1px solid #000;
            height: 2px;
        }

        /* JUDUL LAPORAN */
        .judul {
            text-align: center;
            margin-bottom: 18px;
        }

        .judul h2 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }

        .judul p {
            font-size: 10.5pt;
            margin-top: 4px;
        }

        /* RINGKASAN SALDO */
        .summary-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .summary-box td {
            border: 1px solid #999;
            padding: 8px 12px;
            font-size: 10.5pt;
        }

        .summary-label {
            font-weight: 600;
            color: #333;
            width: 22%;
            background: #f8fafc;
        }

        .summary-value {
            font-weight: bold;
            width: 28%;
            font-variant-numeric: tabular-nums;
        }

        .summary-highlight {
            background: #ecfdf5;
            color: #065f46;
        }

        /* TABEL TRANSAKSI */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .table-data th,
        .table-data td {
            border: 1px solid #888;
            padding: 6px 8px;
            font-size: 9.5pt;
            font-variant-numeric: tabular-nums;
        }

        .table-data th {
            background-color: #f1f5f9;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 9pt;
            letter-spacing: 0.03em;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .badge-masuk {
            display: inline-block;
            font-weight: bold;
            color: #047857;
        }

        .badge-keluar {
            display: inline-block;
            font-weight: bold;
            color: #b91c1c;
        }

        /* TANDA TANGAN */
        .ttd-container {
            width: 100%;
            margin-top: 36px;
            border-collapse: collapse;
        }

        .ttd-container td {
            vertical-align: top;
            width: 50%;
            text-align: center;
            font-size: 10.5pt;
        }

        .ttd-space {
            height: 65px;
        }

        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    @php
        $profil = \App\Models\KelurahanProfil::query()->first();
        $namaKelurahan = $profil?->nama ?? 'Kelurahan Ngawi';
        $alamatKelurahan = $profil?->alamat ?? 'Jl. Ronggowarsito No. 1, Ngawi, Jawa Timur 63211';
        $namaLurah = $profil?->nama_lurah ?? '............................................';
        $nipLurah = $profil?->nip_lurah ?? '............................................';
    @endphp

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak / Simpan PDF
        </button>
    </div>

    {{-- KOP SURAT --}}
    <div class="kop">
        <div class="pemda">Pemerintah Kabupaten Ngawi</div>
        <div class="kecamatan">Kecamatan Ngawi</div>
        <div class="kelurahan">{{ $namaKelurahan }}</div>
        <div class="alamat">{{ $alamatKelurahan }}</div>
    </div>
    <div class="kop-separator"></div>

    {{-- JUDUL LAPORAN --}}
    <div class="judul">
        <h2>Laporan Keuangan Kas</h2>
        <p><strong>{{ $laporan['kas']->nama }}</strong></p>
        <p>Periode: {{ $laporan['bulan'] ? 'Bulan ' . \Carbon\Carbon::create(null, $laporan['bulan'])->translatedFormat('F') . ' ' : '' }}Tahun {{ $laporan['tahun'] }}</p>
    </div>

    {{-- RINGKASAN SALDO --}}
    <table class="summary-box">
        <tr>
            <td class="summary-label">Saldo Awal:</td>
            <td class="summary-value">Rp {{ number_format($laporan['saldo_awal'], 2, ',', '.') }}</td>
            <td class="summary-label">Total Pengeluaran:</td>
            <td class="summary-value" style="color: #b91c1c;">Rp {{ number_format($laporan['total_keluar'], 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="summary-label">Total Pemasukan:</td>
            <td class="summary-value" style="color: #047857;">Rp {{ number_format($laporan['total_masuk'], 2, ',', '.') }}</td>
            <td class="summary-label summary-highlight">Saldo Akhir:</td>
            <td class="summary-value summary-highlight" style="font-size: 11pt;">Rp {{ number_format($laporan['saldo_akhir'], 2, ',', '.') }}</td>
        </tr>
    </table>

    {{-- DAFTAR TRANSAKSI --}}
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 11%;">Tanggal</th>
                <th style="width: 9%;">Arus</th>
                <th style="width: 17%;">Kategori</th>
                <th style="width: 17%;">Nominal</th>
                <th>Keterangan</th>
                <th style="width: 15%;">Dicatat Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan['transaksis'] as $index => $trx)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $trx->tanggal->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <span class="{{ $trx->jenis === 'masuk' ? 'badge-masuk' : 'badge-keluar' }}">
                            {{ strtoupper($trx->jenis) }}
                        </span>
                    </td>
                    <td>{{ $trx->kategori?->nama ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($trx->nominal, 2, ',', '.') }}</td>
                    <td>{{ $trx->keterangan }}</td>
                    <td>{{ $trx->dibuatOleh?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 16px; color: #64748b;">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <table class="ttd-container">
        <tr>
            <td>
                <div>Mengetahui,</div>
                <div><strong>Lurah {{ $namaKelurahan }}</strong></div>
                <div class="ttd-space"></div>
                <div class="ttd-nama">{{ $namaLurah }}</div>
                @if($nipLurah !== '............................................')
                    <div>NIP. {{ $nipLurah }}</div>
                @endif
            </td>
            <td>
                <div>Ngawi, {{ now()->translatedFormat('d F Y') }}</div>
                <div><strong>Pengelola Kas</strong></div>
                <div class="ttd-space"></div>
                <div class="ttd-nama">{{ auth()->user()?->name ?? 'Bendahara' }}</div>
                <div>Petugas Keuangan</div>
            </td>
        </tr>
    </table>
</body>
</html>
