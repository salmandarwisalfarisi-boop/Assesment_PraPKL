@extends('layouts.uks')

@section('title', 'Data Kunjungan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kunjungan.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Data Kunjungan</h1>
    <p>Riwayat kunjungan siswa dan pemberian obat</p>
</div>

<div class="toolbar">
    <form action="{{ route('kunjungan.index') }}" method="GET" class="toolbar-filter">
        <div class="search-input-group">
            <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="q" class="form-control" placeholder="Cari nama siswa..." value="{{ request('q') }}">
        </div>

        <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}" title="Pilih Tanggal">

        <button type="submit" class="btn btn-secondary">Filter</button>

        @if (request()->filled('q') || request()->filled('tanggal'))
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    @if(auth()->user()->isAdmin())
    <div style="display:flex; gap: 8px;">
        <a href="{{ route('kunjungan.export.excel') }}" class="btn btn-secondary">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Excel
        </a>
        <a href="{{ route('kunjungan.export.pdf') }}" class="btn btn-secondary">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
            PDF
        </a>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Catat Kunjungan
        </a>
    </div>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;" class="text-center">No</th>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Keluhan</th>
                    <th>Obat</th>
                    <th>Jumlah</th>
                    @if(auth()->user()->isAdmin())
                    <th style="width: 100px;" class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($kunjungan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($kunjungan->firstItem() ? $kunjungan->firstItem() - 1 : 0) }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->translatedFormat('d M Y') }}</td>
                        <td>
                            <strong>{{ $item->siswa->nama ?? 'Siswa Dihapus' }}</strong>
                            <div style="font-size: 0.8rem; color: var(--muted);">{{ $item->siswa->kelas ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="keluhan-text" title="{{ $item->keluhan }}">
                                {{ \Illuminate\Support\Str::limit($item->keluhan, 60) }}
                            </span>
                        </td>
                        <td>{{ $item->obat->nama_obat ?? 'Obat Dihapus' }}</td>
                        <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan ?? '' }}</td>
                        @if(auth()->user()->isAdmin())
                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="{{ route('kunjungan.edit', $item) }}" class="btn-icon btn-icon-info" title="Ubah">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="{{ route('kunjungan.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon btn-icon-danger" title="Hapus">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" style="text-align: center; padding: 32px; color: var(--muted);">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <div class="table-footer-info">
            @if ($kunjungan->total() > 0)
                Menampilkan {{ $kunjungan->firstItem() }}-{{ $kunjungan->lastItem() }} dari {{ $kunjungan->total() }} data
            @else
                Belum ada data
            @endif
        </div>
        <div>
            {{ $kunjungan->links() }}
        </div>
    </div>
</div>
@endsection
