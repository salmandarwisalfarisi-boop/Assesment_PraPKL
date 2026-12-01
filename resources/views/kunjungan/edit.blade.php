@extends('layouts.uks')

@section('title', 'Ubah Kunjungan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kunjungan.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Ubah Data Kunjungan</h1>
    <p>Perbarui informasi kunjungan siswa</p>
</div>

<div class="form-card">
    <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kunjungan._form')
    </form>
</div>
@endsection
