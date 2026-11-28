@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('content')
<div class="card"><h1>Tambah Buku</h1><form method="POST" action="{{ route('buku.store') }}">@csrf @include('buku._form')</form></div>
@endsection
