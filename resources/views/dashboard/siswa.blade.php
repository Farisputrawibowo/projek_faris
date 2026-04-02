@extends('layouts.app')
@section('title','Dashboard Siswa')
@section('content')
<h1>Dashboard Siswa</h1>
<p>Jumlah aspirasi Anda: <strong>{{ $aspirasi }}</strong></p>
<p><a class="btn btn-success" href="{{ route('aspirasi.create') }}">Kirim Aspirasi</a>
<a class="btn btn-primary" href="{{ route('aspirasi.index') }}">Lihat Semua Aspirasi</a></p>
@endsection