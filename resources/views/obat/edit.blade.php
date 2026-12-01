@extends('layouts.uks')

@section('title', 'Ubah Obat')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/obat.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Ubah Data Obat</h1>
    <p>Perbarui informasi obat atau alat P3K</p>
</div>

<div class="form-card">
    <form action="{{ route('obat.update', $obat) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('obat._form')
    </form>
</div>
@endsection
