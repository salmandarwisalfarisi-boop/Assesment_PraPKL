@extends('layouts.uks')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
    <p>Ringkasan informasi dan aktivitas Unit Kesehatan Sekolah</p>
</div>

<!-- 4 Kartu Angka -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon-siswa">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-number">{{ number_format($total_siswa) }}</div>
            <div class="stat-label">Total Siswa</div>
        </div>
    </div>

    @if(auth()->check() && auth()->user()->isAdmin())
    <div class="stat-card">
        <div class="stat-icon stat-icon-obat">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path>
                <path d="m8.5 8.5 7 7"></path>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-number">{{ number_format($total_obat) }}</div>
            <div class="stat-label">Total Obat & P3K</div>
        </div>
    </div>
    @endif

    <div class="stat-card">
        <div class="stat-icon stat-icon-kunjungan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-number">{{ number_format($total_kunjungan) }}</div>
            <div class="stat-label">Total Kunjungan</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-today">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-number">{{ number_format($kunjungan_hari_ini) }}</div>
            <div class="stat-label">Kunjungan Hari Ini</div>
        </div>
    </div>
</div>

<!-- 2 Kartu Sejajar: Kunjungan Terbaru & Stok Menipis -->
<div class="dashboard-details-grid">
    <!-- Kunjungan Terbaru -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Kunjungan Terbaru</h2>
            <a href="{{ route('kunjungan.index') }}" style="font-size: 0.85rem; color: var(--brand); text-decoration: none; font-weight: 500;">Lihat Semua &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Obat</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kunjungan_terbaru as $item)
                        <tr>
                            <td style="font-weight: 500;">
                                {{ $item->siswa->nama ?? 'Siswa Dihapus' }}
                                <div style="font-size: 0.8rem; color: var(--muted); font-weight: 400;">{{ $item->siswa->kelas ?? '-' }}</div>
                            </td>
                            <td>{{ $item->obat->nama_obat ?? '-' }} ({{ $item->jumlah_obat }})</td>
                            <td style="color: var(--muted); font-size: 0.85rem; white-space: nowrap;">
                                {{ $item->tanggal_kunjungan ? \Carbon\Carbon::parse($item->tanggal_kunjungan)->translatedFormat('d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">Belum ada data kunjungan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Stok Menipis -->
    @if(auth()->check() && auth()->user()->isAdmin())
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Stok Obat Menipis</h2>
            <a href="{{ route('obat.index') }}" style="font-size: 0.85rem; color: var(--brand); text-decoration: none; font-weight: 500;">Kelola Obat &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th class="text-center">Sisa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stok_menipis as $item)
                        <tr>
                            <td style="font-weight: 500;">{{ $item->nama_obat }}</td>
                            <td><span class="badge badge-neutral">{{ $item->kategori }}</span></td>
                            <td class="text-center">
                                <span class="badge badge-danger">{{ $item->jumlah_stok }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">Semua stok obat masih aman</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
