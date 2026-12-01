@extends('layouts.uks')

@section('title', 'Ubah Siswa')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
@endpush

@section('content')
<div class="page-header">
    <h1>Ubah Data Siswa</h1>
    <p>Perbarui informasi siswa UKS</p>
</div>

<div class="form-card">
    <form action="{{ route('siswa.update', $siswa) }}" method="POST">
        @csrf
        @method('PUT')
        @include('siswa._form')
    </form>
</div>
@endsection
