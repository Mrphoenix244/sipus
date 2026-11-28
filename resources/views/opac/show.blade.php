@extends('layouts.app')
@section('title', 'Detail Buku')
@section('content')
<div class="card">
    <h1>{{ $buku->judul }}</h1>
    <table>
        <tr><th>Kode Buku</th><td>{{ $buku->kode_buku }}</td></tr>
        <tr><th>ISBN</th><td>{{ $buku->isbn ?? '-' }}</td></tr>
        <tr><th>Pengarang</th><td>{{ $buku->pengarang }}</td></tr>
        <tr><th>Penerbit</th><td>{{ $buku->penerbit ?? '-' }}</td></tr>
        <tr><th>Tahun</th><td>{{ $buku->tahun_terbit ?? '-' }}</td></tr>
        <tr><th>Kategori</th><td>{{ $buku->kategori->nama_kategori ?? '-' }}</td></tr>
        <tr><th>Rak</th><td>{{ $buku->rak->kode_rak ?? '-' }} - {{ $buku->rak->nama_rak ?? '-' }}</td></tr>
        <tr><th>Stok</th><td>{{ $buku->stok }}</td></tr>
        <tr><th>Tersedia</th><td>{{ $buku->stok_tersedia }}</td></tr>
        <tr><th>Deskripsi</th><td>{{ $buku->deskripsi ?? '-' }}</td></tr>
    </table>
    <p><a class="btn light" href="{{ route('opac.index') }}">Kembali</a></p>
</div>
@endsection
