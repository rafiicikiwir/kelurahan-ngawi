<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat {{ $surat->nomor_surat }}</title>
    <style>
        @page {
            margin: 1.5cm 2cm 1.8cm 2cm;
            size: a4 portrait;
        }

        body {
            font-family: 'Times-Roman', 'DejaVu Serif', serif;
            font-size: 11pt;
            color: #111;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }

        /* KOP SURAT */
        .kop {
            width: 100%;
            margin-bottom: 0;
        }

        .table-kop {
            width: 100%;
            border-collapse: collapse;
        }

        .table-kop td {
            vertical-align: middle;
        }

        .kop-logo {
            width: 80px;
            text-align: center;
        }

        .kop-logo img {
            width: 70px;
            height: auto;
        }

        .kop-text {
            text-align: center;
            padding-right: 15px;
        }

        .kop-pemda {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .kop-kecamatan {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 1px 0;
        }

        .kop-kelurahan {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 2px 0;
        }

        .kop-alamat {
            font-size: 8.5pt;
            font-style: italic;
            color: #333;
            margin-top: 3px;
        }

        .kop-separator {
            margin-top: 6px;
            margin-bottom: 18px;
            border-top: 2.5px solid #000;
            border-bottom: 1px solid #000;
            height: 2px;
        }

        /* JUDUL & NOMOR SURAT */
        .judul-surat {
            text-align: center;
            margin-bottom: 18px;
        }

        .judul-nama {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }

        .judul-nomor {
            font-size: 10.5pt;
            margin-top: 3px;
            font-weight: normal;
        }

        /* ISI SURAT */
        .isi-surat {
            margin-bottom: 15px;
        }

        .paragraf {
            text-align: justify;
            text-indent: 32px;
            margin: 0 0 10px 0;
            line-height: 1.5;
        }

        .table-biodata {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 12px 24px;
        }

        .table-biodata td {
            padding: 2.5px 0;
            vertical-align: top;
            font-size: 10.5pt;
        }

        .col-label {
            width: 165px;
            color: #222;
        }

        .col-sep {
            width: 16px;
            text-align: center;
        }

        .col-value {
            font-weight: 600;
            color: #000;
        }

        .col-note {
            padding-top: 4px;
            font-style: italic;
            color: #444;
        }

        /* TANDA TANGAN (TTD) */
        .area-ttd {
            width: 100%;
            margin-top: 24px;
            page-break-inside: avoid;
        }

        .table-ttd {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        .col-ttd {
            vertical-align: top;
            padding: 0 8px;
        }

        .ttd-keterangan {
            font-size: 10.5pt;
            margin-bottom: 2px;
        }

        .ttd-jabatan {
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .ttd-space {
            height: 65px;
        }

        .ttd-nama {
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
        }

        .ttd-nip {
            font-size: 9.5pt;
            margin-top: 2px;
            color: #222;
        }

        /* FOOTER & QR VERIFIKASI */
        .footer-dokumen {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #cbd5e1;
            padding-top: 8px;
        }

        .table-footer {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-qr {
            width: 62px;
            vertical-align: middle;
            text-align: left;
        }

        .footer-qr img {
            width: 54px;
            height: 54px;
            display: block;
        }

        .footer-text {
            vertical-align: middle;
            padding-left: 10px;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 7.2pt;
            color: #475569;
            line-height: 1.35;
        }

        .footer-judul {
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 2px;
        }

        .footer-token {
            font-family: monospace;
            font-weight: bold;
            color: #1e293b;
            font-size: 7.5pt;
        }
    </style>
</head>
<body>
    {{-- KOP SURAT RESMI --}}
    <div class="kop">
        <table class="table-kop">
            <tr>
                @if ($profil && $profil->logo_path && Storage::disk('public')->exists($profil->logo_path))
                    <td class="kop-logo">
                        <img src="{{ Storage::disk('public')->path($profil->logo_path) }}" alt="Logo">
                    </td>
                @endif
                <td class="kop-text">
                    <div class="kop-pemda">Pemerintah Kabupaten Ngawi</div>
                    <div class="kop-kecamatan">Kecamatan Ngawi</div>
                    <div class="kop-kelurahan">{{ $profil?->nama ?? 'Kelurahan Ngawi' }}</div>
                    <div class="kop-alamat">{{ $profil?->alamat ?? 'Jl. Ronggowarsito No. 1, Ngawi, Jawa Timur 63211' }}</div>
                </td>
            </tr>
        </table>
        <div class="kop-separator"></div>
    </div>

    {{-- JUDUL DAN NOMOR SURAT --}}
    <div class="judul-surat">
        <div class="judul-nama">{{ $surat->jenisSurat->nama }}</div>
        <div class="judul-nomor">Nomor: {{ $surat->nomor_surat ?? '-' }}</div>
    </div>

    {{-- ISI SURAT BERFORMAT RAPI --}}
    <div class="isi-surat">
        {!! $isiHtml !!}

        @if (! str_contains(strtolower($isiSurat), 'demikian'))
            <p class="paragraf">Demikian surat keterangan ini kami buat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
        @endif
    </div>

    {{-- AREA TANDA TANGAN (FLEKSIBEL SESUAI JENIS SURAT) --}}
    <div class="area-ttd">
        <table class="table-ttd">
            <tr>
                @if ($formatTtd === 'mengetahui_rt_rw' && $surat->level === 'kelurahan')
                    {{-- 3 Kolom: Mengetahui RT + RW + Lurah --}}
                    <td class="col-ttd" style="width: 33%;">
                        <div class="ttd-keterangan">Mengetahui,</div>
                        <div class="ttd-jabatan">Ketua RT {{ $penandatangan['rt']['nomor'] }}</div>
                        <div class="ttd-space"></div>
                        <div class="ttd-nama">( {{ $penandatangan['rt']['nama'] }} )</div>
                    </td>
                    <td class="col-ttd" style="width: 33%;">
                        <div class="ttd-keterangan">Mengetahui,</div>
                        <div class="ttd-jabatan">Ketua RW {{ $penandatangan['rw']['nomor'] }}</div>
                        <div class="ttd-space"></div>
                        <div class="ttd-nama">( {{ $penandatangan['rw']['nama'] }} )</div>
                    </td>
                    <td class="col-ttd" style="width: 34%;">
                        <div class="ttd-keterangan">Ngawi, {{ $tanggalTerbitIndo }}</div>
                        <div class="ttd-jabatan">Lurah {{ $profil?->nama ?? 'Kelurahan Ngawi' }}</div>
                        <div class="ttd-space"></div>
                        <div class="ttd-nama">{{ $penandatangan['lurah']['nama'] }}</div>
                        @if ($penandatangan['lurah']['nip'])
                            <div class="ttd-nip">NIP. {{ $penandatangan['lurah']['nip'] }}</div>
                        @endif
                    </td>

                @elseif ($formatTtd === 'mengetahui_rt')
                    {{-- 2 Kolom: Mengetahui RT + Pejabat Penerbit --}}
                    <td class="col-ttd" style="width: 50%;">
                        <div class="ttd-keterangan">Mengetahui,</div>
                        <div class="ttd-jabatan">Ketua RT {{ $penandatangan['rt']['nomor'] }}</div>
                        <div class="ttd-space"></div>
                        <div class="ttd-nama">( {{ $penandatangan['rt']['nama'] }} )</div>
                    </td>
                    <td class="col-ttd" style="width: 50%;">
                        <div class="ttd-keterangan">Ngawi, {{ $tanggalTerbitIndo }}</div>
                        @if ($surat->level === 'kelurahan')
                            <div class="ttd-jabatan">Lurah {{ $profil?->nama ?? 'Kelurahan Ngawi' }}</div>
                            <div class="ttd-space"></div>
                            <div class="ttd-nama">{{ $penandatangan['lurah']['nama'] }}</div>
                            @if ($penandatangan['lurah']['nip'])
                                <div class="ttd-nip">NIP. {{ $penandatangan['lurah']['nip'] }}</div>
                            @endif
                        @else
                            <div class="ttd-jabatan">Ketua RW {{ $penandatangan['rw']['nomor'] }}</div>
                            <div class="ttd-space"></div>
                            <div class="ttd-nama">( {{ $penandatangan['rw']['nama'] }} )</div>
                        @endif
                    </td>

                @elseif ($formatTtd === 'mengetahui_rw' && $surat->level === 'kelurahan')
                    {{-- 2 Kolom: Mengetahui RW + Lurah --}}
                    <td class="col-ttd" style="width: 50%;">
                        <div class="ttd-keterangan">Mengetahui,</div>
                        <div class="ttd-jabatan">Ketua RW {{ $penandatangan['rw']['nomor'] }}</div>
                        <div class="ttd-space"></div>
                        <div class="ttd-nama">( {{ $penandatangan['rw']['nama'] }} )</div>
                    </td>
                    <td class="col-ttd" style="width: 50%;">
                        <div class="ttd-keterangan">Ngawi, {{ $tanggalTerbitIndo }}</div>
                        <div class="ttd-jabatan">Lurah {{ $profil?->nama ?? 'Kelurahan Ngawi' }}</div>
                        <div class="ttd-space"></div>
                        <div class="ttd-nama">{{ $penandatangan['lurah']['nama'] }}</div>
                        @if ($penandatangan['lurah']['nip'])
                            <div class="ttd-nip">NIP. {{ $penandatangan['lurah']['nip'] }}</div>
                        @endif
                    </td>

                @else
                    {{-- DEFAULT: 1 Tanda Tangan Pejabat Penerbit (Di sebelah kanan) --}}
                    <td style="width: 52%;"></td>
                    <td class="col-ttd" style="width: 48%;">
                        <div class="ttd-keterangan">Ngawi, {{ $tanggalTerbitIndo }}</div>

                        @if ($surat->level === 'kelurahan')
                            <div class="ttd-jabatan">Lurah {{ $profil?->nama ?? 'Kelurahan Ngawi' }}</div>
                            <div class="ttd-space"></div>
                            <div class="ttd-nama">{{ $penandatangan['lurah']['nama'] }}</div>
                            @if ($penandatangan['lurah']['nip'])
                                <div class="ttd-nip">NIP. {{ $penandatangan['lurah']['nip'] }}</div>
                            @endif
                        @elseif ($surat->level === 'rw')
                            <div class="ttd-jabatan">Ketua RW {{ $penandatangan['rw']['nomor'] }}</div>
                            <div class="ttd-space"></div>
                            <div class="ttd-nama">( {{ $penandatangan['rw']['nama'] }} )</div>
                        @else
                            {{-- RT --}}
                            <div class="ttd-jabatan">Ketua RT {{ $penandatangan['rt']['nomor'] }}</div>
                            <div class="ttd-space"></div>
                            <div class="ttd-nama">( {{ $penandatangan['rt']['nama'] }} )</div>
                        @endif
                    </td>
                @endif
            </tr>
        </table>
    </div>

    {{-- FOOTER KEASLIAN DOKUMEN & QR CODE --}}
    <div class="footer-dokumen">
        <table class="table-footer">
            <tr>
                <td class="footer-qr">
                    <img src="{{ $qrDataUri }}" alt="QR Code Verifikasi">
                </td>
                <td class="footer-text">
                    <div class="footer-judul">Dokumen Resmi Sistem Informasi Kelurahan (SIKEL)</div>
                    <div>Dokumen ini diterbitkan secara sah oleh Pemerintah Kelurahan Ngawi. Keaslian dan validitas surat dapat diverifikasi dengan memindai kode QR di samping atau mengakses portal verifikasi resmi.</div>
                    <div style="margin-top: 2px;">Kode Dokumen: <span class="footer-token">{{ $surat->verifikasi_token }}</span></div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
