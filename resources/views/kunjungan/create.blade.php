@extends('layouts.uks')

@section('title', 'Catat Kunjungan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kunjungan.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Catat Kunjungan</h1>
    <p>Catat pemeriksaan dan pemberian obat pada siswa</p>
</div>

<div class="form-card">
    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf
        @include('kunjungan._form')
    </form>
</div>
@endsection
