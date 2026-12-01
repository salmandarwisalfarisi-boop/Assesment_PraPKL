@extends('layouts.uks')

@section('title', 'Tambah Siswa')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Tambah Siswa</h1>
    <p>Masukkan informasi siswa baru UKS</p>
</div>

<div class="form-card">
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        @include('siswa._form')
    </form>
</div>
@endsection
