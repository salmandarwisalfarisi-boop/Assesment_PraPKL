<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KunjunganExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    private int $rowNumber = 0;

    public function collection(): Enumerable
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->orderBy('id', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Kunjungan',
            'Nama Siswa',
            'Kelas',
            'Keluhan',
            'Obat',
            'Jumlah',
        ];
    }

    public function map(mixed $row): array
    {
        $this->rowNumber++;
        $satuan = $row->obat->satuan ?? '';

        return [
            $this->rowNumber,
            Carbon::parse($row->tanggal_kunjungan)->format('d/m/Y'),
            $row->siswa->nama ?? 'Siswa Dihapus',
            $row->siswa->kelas ?? '-',
            $row->keluhan,
            $row->obat->nama_obat ?? 'Obat Dihapus',
            trim($row->jumlah_obat . ' ' . $satuan),
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

