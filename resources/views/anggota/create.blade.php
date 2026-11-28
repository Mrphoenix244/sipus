@extends('layouts.app')
@section('title', 'Tambah Anggota')
@section('content')
<div class="card"><h1>Tambah Anggota</h1><form method="POST" action="{{ route('anggota.store') }}">@csrf @include('anggota._form')</form></div>
@endsection
