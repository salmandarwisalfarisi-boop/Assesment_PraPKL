<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    public function kunjungan()
    {
        return Excel::download(new KunjunganExport, 'data-kunjungan.xlsx');
    }
}
