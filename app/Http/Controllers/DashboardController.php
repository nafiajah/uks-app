<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->limit(5)
            ->get();

        $data = [
            'jumlahSiswa' => Siswa::count(),
            'jumlahObat' => Obat::count(),
            'jumlahKunjungan' => Kunjungan::count(),
            'kunjunganBulanIni' => Kunjungan::whereMonth('tanggal_kunjungan', now()->month)
                ->whereYear('tanggal_kunjungan', now()->year)
                ->count(),
            'kunjunganTerbaru' => $kunjunganTerbaru,
        ];

        if (auth()->user()->isAdmin()) {
            return view('admin.dashboard', $data);
        }

        return view('dashboard', $data);
    }
}
