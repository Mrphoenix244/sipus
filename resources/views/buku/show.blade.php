@extends('layouts.app')
@section('title', 'Detail Buku')
@section('content')
<div class="card">
    <h1>Detail Buku</h1>
    <table>
        <tr><th>Kode Buku</th><td>{{ $buku->kode_buku }}</td></tr>
        <tr><th>ISBN</th><td>{{ $buku->isbn ?? '-' }}</td></tr>
        <tr><th>Judul</th><td>{{ $buku->judul }}</td></tr>
        <tr><th>Pengarang</th><td>{{ $buku->pengarang }}</td></tr>
        <tr><th>Penerbit</th><td>{{ $buku->penerbit ?? '-' }}</td></tr>
        <tr><th>Tahun</th><td>{{ $buku->tahun_terbit ?? '-' }}</td></tr>
        <tr><th>Kategori</th><td>{{ $buku->kategori->nama_kategori ?? '-' }}</td></tr>
        <tr><th>Rak</th><td>{{ $buku->rak->kode_rak ?? '-' }}</td></tr>
        <tr><th>Stok</th><td>{{ $buku->stok }}</td></tr>
        <tr><th>Tersedia</th><td>{{ $buku->stok_tersedia }}</td></tr>
    </table>
    <p><a class="btn light" href="{{ route('buku.index') }}">Kembali</a></p>
</div>
@endsection
