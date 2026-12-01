@extends('layouts.uks')

@section('title', 'Tambah Obat')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/obat.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Tambah Obat</h1>
    <p>Masukkan informasi obat atau alat P3K baru</p>
</div>

<div class="form-card">
    <form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('obat._form')
    </form>
</div>
@endsection
