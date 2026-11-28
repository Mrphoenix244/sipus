@extends('layouts.app')
@section('title', 'Detail Pengembalian')
@section('content')
<div class="card"><h1>Detail Pengembalian</h1><table><tr><th>Kode Pengembalian</th><td>{{ $pengembalian->kode_kembali }}</td></tr><tr><th>Kode Peminjaman</th><td>{{ $pengembalian->peminjaman->kode_pinjam }}</td></tr><tr><th>Anggota</th><td>{{ $pengembalian->peminjaman->anggota->nama }}</td></tr><tr><th>Tanggal Kembali</th><td>{{ $pengembalian->tanggal_kembali->format('d-m-Y') }}</td></tr><tr><th>Total Denda</th><td>Rp{{ number_format($pengembalian->total_denda,0,',','.') }}</td></tr></table><h3>Daftar Buku</h3><table><tr><th>Buku</th><th>Terlambat</th><th>Denda</th></tr>@foreach($pengembalian->details as $d)<tr><td>{{ $d->buku->judul }}</td><td>{{ $d->terlambat_hari }} hari</td><td>Rp{{ number_format($d->denda,0,',','.') }}</td></tr>@endforeach</table><p><a class="btn light" href="{{ route('pengembalian.index') }}">Kembali</a></p></div>
@endsection
