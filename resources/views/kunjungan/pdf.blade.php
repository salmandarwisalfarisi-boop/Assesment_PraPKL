<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kunjungan - Hallo UKS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #000;
            padding: 20px 24px;
        }
        .header {
            margin-bottom: 14px;
            border-bottom: 1px solid #000;
            padding-bottom: 8px;
        }
        .header h1 {
            font-size: 13px;
            font-weight: bold;
        }
        .header p {
            font-size: 9px;
            color: #444;
            margin-top: 2px;
        }
        .meta {
            font-size: 9px;
            color: #444;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: left;
            font-weight: bold;
            background-color: #eee;
            font-size: 9px;
        }
        td {
            border: 1px solid #aaa;
            padding: 5px 8px;
            font-size: 9px;
        }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Data Kunjungan UKS — Hallo UKS</h1>
        <p>Dicetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} &nbsp;|&nbsp; Total: {{ $kunjungan->count() }} data</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:28px;" class="text-center">No</th>
                <th style="width:70px;">Tanggal</th>
                <th style="width:110px;">Nama Siswa</th>
                <th style="width:50px;">Kelas</th>
                <th>Keluhan</th>
                <th style="width:100px;">Obat</th>
                <th style="width:60px;" class="text-center">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungan as $i => $item)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d/m/Y') }}</td>
                    <td>{{ $item->siswa->nama ?? 'Siswa Dihapus' }}</td>
                    <td>{{ $item->siswa->kelas ?? '-' }}</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->obat->nama_obat ?? 'Obat Dihapus' }}</td>
                    <td class="text-center">{{ $item->jumlah_obat }} {{ $item->obat->satuan ?? '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding:14px; color:#666;">
                        Belum ada data kunjungan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
