<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    /**
     * Halaman Utama (Beranda Publik Kelurahan Ngawi)
     */
    public function index(): View
    {
        $jenisSurats = JenisSurat::query()
            ->where('is_active', true)
            ->orderBy('level')
            ->orderBy('nama')
            ->get();

        $stats = [
            'total_penduduk' => Penduduk::query()->where('is_active', true)->count(),
            'total_surat' => Surat::query()->where('status', 'terbit')->count(),
            'total_rt' => Rt::query()->count(),
            'total_rw' => Rw::query()->count(),
        ];

        return view('frontend.index', [
            'jenisSurats' => $jenisSurats,
            'stats' => $stats,
        ]);
    }

    /**
     * Portal Pengajuan Surat Mandiri Warga
     */
    public function layananSurat(Request $request): View
    {
        $selectedId = $request->query('jenis');

        $jenisSurats = JenisSurat::query()
            ->where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view('frontend.layanan-surat', [
            'jenisSurats' => $jenisSurats,
            'selectedId' => $selectedId,
        ]);
    }

    /**
     * Pelacakan Status Surat Warga
     */
    public function cekSurat(Request $request, ?string $token = null): View
    {
        $searchToken = $token ?? $request->query('token');

        return view('frontend.cek-surat', [
            'token' => $searchToken,
        ]);
    }
}
