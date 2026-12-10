<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Jumlah Penduduk - {{ $wilayah_label }}</title>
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
            max-width: 920px;
            margin: 0 auto 20px;
            padding: 10px 0;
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

        /* KOP SURAT */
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

        .judul h3 {
            font-size: 11pt;
            font-weight: normal;
            margin-top: 3px;
        }

        .judul p {
            font-size: 9.5pt;
            color: #444;
            margin-top: 2px;
        }

        /* RINGKASAN */
        .ringkasan {
            display: inline-block;
            border: 1.5px solid #059669;
            background: #ecfdf5;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 11.5pt;
            color: #065f46;
            margin-bottom: 18px;
            font-variant-numeric: tabular-nums;
        }

        .section-title {
            margin-top: 16px;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 10.5pt;
            border-left: 3px solid #059669;
            padding-left: 8px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #888;
            padding: 5px 10px;
            text-align: left;
            font-size: 10pt;
            font-variant-numeric: tabular-nums;
        }

        th {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 9.5pt;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        tr:nth-child(even) td {
            background-color: #fafafa;
        }

        .text-right { text-align: right; }

        /* TANDA TANGAN */
        .ttd-container {
            width: 100%;
            margin-top: 36px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .ttd-container td {
            border: none;
            background: transparent !important;
            vertical-align: top;
            width: 50%;
            text-align: center;
            font-size: 10.5pt;
            padding: 0;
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

    {{-- JUDUL --}}
    <div class="judul">
        <h2>Laporan Demografi Penduduk</h2>
        <h3>Wilayah: {{ $wilayah_label }}</h3>
        <p>Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}</p>
    </div>

    <div class="ringkasan">Total Penduduk Aktif: {{ number_format($total_aktif) }} Jiwa</div>

    <div class="section-title">1. Berdasarkan Jenis Kelamin</div>
    <table>
        <thead>
            <tr>
                <th style="width: 70%;">Jenis Kelamin</th>
                <th class="text-right" style="width: 30%;">Jumlah (Jiwa)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($per_jenis_kelamin as $jenisKelamin => $total)
                <tr>
                    <td>{{ $jenisKelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td class="text-right font-bold">{{ number_format($total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">2. Berdasarkan Kelompok Umur</div>
    <table>
        <thead>
            <tr>
                <th style="width: 70%;">Kelompok Umur</th>
                <th class="text-right" style="width: 30%;">Jumlah (Jiwa)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($per_kelompok_umur as $kelompok => $total)
                <tr>
                    <td>{{ $kelompok }} Tahun</td>
                    <td class="text-right">{{ number_format($total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">3. Berdasarkan Status Domisili</div>
    <table>
        <thead>
            <tr>
                <th style="width: 70%;">Status Domisili</th>
                <th class="text-right" style="width: 30%;">Jumlah (Jiwa)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($per_status_domisili as $status => $total)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $status)) }}</td>
                    <td class="text-right">{{ number_format($total) }}</td>
                </tr>
            @endforeach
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
                <div><strong>Petugas Registrasi</strong></div>
                <div class="ttd-space"></div>
                <div class="ttd-nama">{{ auth()->user()?->name ?? 'Petugas Kependudukan' }}</div>
                <div>Staf Kelurahan Ngawi</div>
            </td>
        </tr>
    </table>
</body>
</html>
