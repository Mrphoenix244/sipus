@extends('layouts.app')
@section('title', 'Edit Buku')
@section('content')
<div class="card"><h1>Edit Buku</h1><form method="POST" action="{{ route('buku.update', $buku) }}">@csrf @method('PUT') @include('buku._form')</form></div>
@endsection
