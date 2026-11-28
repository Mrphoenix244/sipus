@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('content')
<div class="card"><h1>Edit Anggota</h1><form method="POST" action="{{ route('anggota.update', $anggota) }}">@csrf @method('PUT') @include('anggota._form')</form></div>
@endsection
