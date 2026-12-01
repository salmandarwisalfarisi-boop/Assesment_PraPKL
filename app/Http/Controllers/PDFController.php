<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function kunjungan()
    {
        $kunjungan = Kunjungan::with(['siswa', 'obat'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->get();

        $pdf = Pdf::loadView('kunjungan.pdf', compact('kunjungan'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-kunjungan.pdf');
    }
}
