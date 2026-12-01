@extends('layouts.uks')

@section('title', 'Data Obat')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/obat.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Data Obat</h1>
    <p>Kelola data obat dan perlengkapan P3K UKS</p>
</div>

<div class="toolbar">
    <form action="{{ route('obat.index') }}" method="GET" class="toolbar-filter">
        <div class="search-input-group">
            <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="q" class="form-control" placeholder="Cari nama atau kategori obat..." value="{{ request('q') }}">
        </div>

        @if(isset($daftarKategori) && $daftarKategori->count() > 0)
        <select name="kategori" class="form-control" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($daftarKategori as $katItem)
                <option value="{{ $katItem }}" {{ request('kategori') == $katItem ? 'selected' : '' }}>
                    {{ $katItem }}
                </option>
            @endforeach
        </select>
        @endif

        <button type="submit" class="btn btn-secondary">Cari</button>

        @if (request()->filled('q') || request()->filled('kategori'))
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div>
        <a href="{{ route('obat.create') }}" class="btn btn-primary">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Obat
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;" class="text-center">No</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th class="text-center">Jumlah Stok</th>
                    <th>Satuan</th>
                    <th>Kadaluarsa</th>
                    <th style="width: 100px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($obat as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($obat->firstItem() ? $obat->firstItem() - 1 : 0) }}</td>
                        <td>
                            <div class="obat-cell">
                                @if ($item->gambar && file_exists(public_path('assets/obat/' . $item->gambar)))
                                    <img src="{{ asset('assets/obat/' . $item->gambar) }}" alt="{{ $item->nama_obat }}" class="obat-thumb">
                                @elseif ($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_obat }}" class="obat-thumb">
                                @else
                                    <div class="obat-thumb-placeholder">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h10a1 1 0 011 1v2a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1zm-1 4h12a1 1 0 011 1v12a1 1 0 01-1 1H6a1 1 0 01-1-1V8a1 1 0 011-1zm6 3v6m-3-3h6" />
                                        </svg>
                                    </div>
                                @endif
                                <strong>{{ $item->nama_obat }}</strong>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-neutral">{{ $item->kategori }}</span>
                        </td>
                        <td class="text-center">
                            @if ($item->jumlah_stok <= 10)
                                <span class="badge badge-danger">{{ $item->jumlah_stok }}</span>
                            @else
                                <span class="badge badge-success">{{ $item->jumlah_stok }}</span>
                            @endif
                        </td>
                        <td>{{ $item->satuan }}</td>
                        <td>
                            @if ($item->tanggal_kadaluarsa)
                                {{ \Carbon\Carbon::parse($item->tanggal_kadaluarsa)->translatedFormat('d M Y') }}
                            @else
                                <span style="color: var(--muted);">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="{{ route('obat.edit', $item) }}" class="btn-icon btn-icon-info" title="Ubah">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="{{ route('obat.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?');">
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 32px; color: var(--muted);">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <div class="table-footer-info">
            @if ($obat->total() > 0)
                Menampilkan {{ $obat->firstItem() }}-{{ $obat->lastItem() }} dari {{ $obat->total() }} data
            @else
                Belum ada data
            @endif
        </div>
        <div>
            {{ $obat->links() }}
        </div>
    </div>
</div>
@endsection
