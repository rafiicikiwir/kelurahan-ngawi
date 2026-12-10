<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Keaslian Dokumen - Kelurahan Ngawi</title>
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
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #ecfdf5 0%, #f8fafc 35%, #f1f5f9 100%);
            min-height: 100vh;
            padding: 40px 16px;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 580px;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            border: 1px solid rgba(226, 232, 240, 0.9);
            overflow: hidden;
            transition-property: box-shadow;
            transition-duration: 0.2s;
            transition-timing-function: ease-out;
        }

        .header {
            padding: 28px 32px 20px;
            text-align: center;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
        }

        .emblem-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: #ecfdf5;
            color: #059669;
            margin-bottom: 14px;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.15);
        }

        .header h1 {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.025em;
            text-wrap: balance;
        }

        .header p {
            margin-top: 5px;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            text-wrap: pretty;
        }

        .badge-status {
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 14.5px;
            font-weight: 700;
            border-bottom: 1px solid transparent;
            text-wrap: balance;
        }

        .badge-status.valid {
            background: #ecfdf5;
            color: #047857;
            border-bottom-color: #d1fae5;
        }

        .badge-status.cancelled {
            background: #fffbeb;
            color: #b45309;
            border-bottom-color: #fef3c7;
        }

        .badge-status.invalid {
            background: #fef2f2;
            color: #b91c1c;
            border-bottom-color: #fee2e2;
        }

        .badge-icon {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
        }

        .content {
            padding: 12px 32px 28px;
        }

        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-data tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .table-data tr:last-child {
            border-bottom: none;
        }

        .table-data th,
        .table-data td {
            padding: 13px 4px;
            font-size: 13.5px;
            vertical-align: top;
            text-align: left;
        }

        .table-data th {
            color: #64748b;
            font-weight: 500;
            width: 38%;
        }

        .table-data td {
            color: #0f172a;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .token-chip {
            display: inline-block;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            background: #f1f5f9;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            color: #475569;
            word-break: break-all;
            border: 1px solid #e2e8f0;
        }

        .actions-wrap {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition-property: background-color, border-color, color, transform, box-shadow;
            transition-duration: 0.15s;
            transition-timing-function: ease-out;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-primary {
            background: #059669;
            color: white;
            border: none;
            box-shadow: 0 1px 3px rgba(5, 150, 105, 0.3);
        }

        .btn-primary:hover {
            background: #047857;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.25);
        }

        .btn-secondary {
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .footer {
            padding: 16px 32px;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            line-height: 1.6;
            color: #94a3b8;
            text-align: center;
            text-wrap: pretty;
        }

        .footer strong {
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="emblem-wrap">
                    <svg class="badge-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h1>Verifikasi Keaslian Surat</h1>
                <p>Pelayanan Administrasi Kelurahan Ngawi</p>
            </div>

            @if ($valid)
                <div class="badge-status valid">
                    <svg class="badge-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>Surat Sah &amp; Terdaftar Resmi</span>
                </div>
                <div class="content">
                    <table class="table-data">
                        <tr>
                            <th>Jenis Surat</th>
                            <td>{{ $surat->jenisSurat->nama }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Surat</th>
                            <td>{{ $surat->nomor_surat }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Terbit</th>
                            <td>{{ optional($surat->tanggal_terbit)->translatedFormat('d F Y') ?? optional($surat->tanggal_terbit)->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <th>Nama Pemohon</th>
                            <td>{{ $namaMasked }}</td>
                        </tr>
                        <tr>
                            <th>Wilayah Pemohon</th>
                            <td>RT {{ str_pad((string) ($surat->rt?->nomor ?? '0'), 3, '0', STR_PAD_LEFT) }} / RW {{ str_pad((string) ($surat->rt?->rw?->nomor ?? '0'), 3, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <th>Status Dokumen</th>
                            <td><span style="color: #059669; font-weight: 700;">● Terbit &amp; Berlaku</span></td>
                        </tr>
                    </table>

                    <div class="actions-wrap">
                        <a href="/admin" class="btn btn-secondary">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Kembali ke Portal Kelurahan
                        </a>
                    </div>
                </div>
            @elseif ($dibatalkan)
                <div class="badge-status cancelled">
                    <svg class="badge-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span>Dokumen Telah Dibatalkan</span>
                </div>
                <div class="content">
                    <table class="table-data">
                        <tr>
                            <th>Jenis Surat</th>
                            <td>{{ $surat->jenisSurat->nama }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Surat</th>
                            <td>{{ $surat->nomor_surat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td style="color: #b45309;">Dokumen ini telah ditarik atau dibatalkan oleh pihak kelurahan dan tidak berlaku lagi.</td>
                        </tr>
                    </table>

                    <div class="actions-wrap">
                        <a href="/admin" class="btn btn-secondary">Kembali ke Portal Kelurahan</a>
                    </div>
                </div>
            @else
                <div class="badge-status invalid">
                    <svg class="badge-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <span>Dokumen Tidak Ditemukan / Tidak Sah</span>
                </div>
                <div class="content">
                    <table class="table-data">
                        <tr>
                            <th>Token Verifikasi</th>
                            <td><span class="token-chip">{{ $token }}</span></td>
                        </tr>
                        <tr>
                            <th>Peringatan</th>
                            <td style="color: #b91c1c;">Kode QR atau token verifikasi tidak cocok dengan arsip surat resmi yang telah diterbitkan oleh Kelurahan Ngawi.</td>
                        </tr>
                    </table>

                    <div class="actions-wrap">
                        <a href="/admin" class="btn btn-secondary">Kembali ke Portal Kelurahan</a>
                    </div>
                </div>
            @endif

            <div class="footer">
                Pemeriksaan keaslian otomatis oleh <strong>Pemerintah Kelurahan Ngawi</strong>.<br>
                Sebagian data pribadi disamarkan sesuai prinsip pelindungan data pribadi (UU No. 27 Tahun 2022).
            </div>
        </div>
    </div>
</body>
</html>
