@extends('layouts.uks')

@section('title', 'Data Siswa')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Data Siswa</h1>
    <p>Kelola data siswa yang berkunjung ke UKS</p>
</div>

<div class="toolbar">
    <form action="{{ route('siswa.index') }}" method="GET" class="toolbar-filter">
        <div class="search-input-group">
            <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" name="q" class="form-control" placeholder="Cari nama, kelas, jurusan..." value="{{ request('q') }}">
        </div>

        <select name="kelas" class="form-control" onchange="this.form.submit()">
            <option value="">Semua Kelas</option>
            @foreach ($daftarKelas as $kelasItem)
                <option value="{{ $kelasItem }}" {{ request('kelas') == $kelasItem ? 'selected' : '' }}>
                    {{ $kelasItem }}
                </option>
            @endforeach
        </select>

        @if(isset($daftarJurusan) && $daftarJurusan->count() > 0)
        <select name="jurusan" class="form-control" onchange="this.form.submit()">
            <option value="">Semua Jurusan</option>
            @foreach ($daftarJurusan as $jItem)
                <option value="{{ $jItem }}" {{ request('jurusan') == $jItem ? 'selected' : '' }}>
                    {{ $jItem }}
                </option>
            @endforeach
        </select>
        @endif

        <button type="submit" class="btn btn-secondary">Cari</button>

        @if (request()->filled('q') || request()->filled('kelas') || request()->filled('jurusan'))
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    @if(auth()->user()->isAdmin())
    <div>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Siswa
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
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Jenis Kelamin</th>
                    <th>No. HP</th>
                    @if(auth()->user()->isAdmin())
                    <th style="width: 100px;" class="text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($siswa as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($siswa->firstItem() ? $siswa->firstItem() - 1 : 0) }}</td>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td>{{ $item->kelas }}</td>
                        <td>{{ $item->jurusan ?? '-' }}</td>
                        <td>
                            @if ($item->jenis_kelamin == 'L')
                                <span class="gender-badge gender-l">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 3h5m0 0v5m0-5l-6 6M4 14a7 7 0 1014 0 7 7 0 00-14 0z" />
                                    </svg>
                                    Laki-laki
                                </span>
                            @else
                                <span class="gender-badge gender-p">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14a5 5 0 100-10 5 5 0 000 10zm0 0v7m-3-3h6" />
                                    </svg>
                                    Perempuan
                                </span>
                            @endif
                        </td>
                        <td>{{ $item->no_hp ?? '-' }}</td>
                        @if(auth()->user()->isAdmin())
                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="{{ route('siswa.edit', $item) }}" class="btn-icon btn-icon-info" title="Ubah">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="{{ route('siswa.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?');">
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
            @if ($siswa->total() > 0)
                Menampilkan {{ $siswa->firstItem() }}-{{ $siswa->lastItem() }} dari {{ $siswa->total() }} data
            @else
                Belum ada data
            @endif
        </div>
        <div>
            {{ $siswa->links() }}
        </div>
    </div>
</div>
@endsection
