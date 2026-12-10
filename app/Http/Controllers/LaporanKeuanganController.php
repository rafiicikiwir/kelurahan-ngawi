<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Services\LaporanKeuanganService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanKeuanganController extends Controller
{
    public function cetak(Request $request, Kas $kas, LaporanKeuanganService $service): View
    {
        $this->authorize('view', $kas);

        $tahun = (int) $request->query('tahun', now()->year);
        $bulan = $request->has('bulan') && $request->query('bulan') !== '0' && $request->query('bulan') !== '' ? (int) $request->query('bulan') : null;

        $laporan = $service->getLaporan($kas, $tahun, $bulan);

        return view('laporan.keuangan-cetak', [
            'laporan' => $laporan,
        ]);
    }
}
