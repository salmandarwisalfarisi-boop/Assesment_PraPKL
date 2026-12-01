<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $total_siswa = Siswa::count();
        $total_obat = Obat::count();
        $total_kunjungan = Kunjungan::count();
        $kunjungan_hari_ini = Kunjungan::whereDate('tanggal_kunjungan', Carbon::today())->count();

        $kunjungan_terbaru = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->limit(5)
            ->get();

        $stok_menipis = Obat::where('jumlah_stok', '<=', 10)
            ->orderBy('jumlah_stok', 'asc')
            ->get();

        return view('dashboard', compact(
            'total_siswa',
            'total_obat',
            'total_kunjungan',
            'kunjungan_hari_ini',
            'kunjungan_terbaru',
            'stok_menipis'
        ));
    }
}
