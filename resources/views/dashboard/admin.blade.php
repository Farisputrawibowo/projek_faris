@extends('layouts.app')
@section('title','Dashboard Admin')
@section('content')
<h1>Dashboard Admin</h1>
<p>Total aspirasi: <strong>{{ $aspirasi }}</strong></p>
<p><a class="btn btn-primary" href="{{ route('aspirasi.index') }}">Kelola Aspirasi</a>
<a class="btn btn-secondary" href="{{ route('kategori.index') }}">Kelola Kategori</a></p>
@endsection