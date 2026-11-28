@extends('layouts.app')
@section('title', 'Pengembalian')
@section('content')
<div class="card"><div style="display:flex;justify-content:space-between;gap:12px;align-items:center;"><h1>Pengembalian</h1><a class="btn" href="{{ route('pengembalian.create') }}">Tambah Pengembalian</a></div></div>
<div class="card"><table><tr><th>Kode</th><th>Peminjaman</th><th>Anggota</th><th>Tanggal Kembali</th><th>Total Denda</th><th>Aksi</th></tr>@forelse($pengembalian as $p)<tr><td>{{ $p->kode_kembali }}</td><td>{{ $p->peminjaman->kode_pinjam }}</td><td>{{ $p->peminjaman->anggota->nama }}</td><td>{{ $p->tanggal_kembali->format('d-m-Y') }}</td><td>Rp{{ number_format($p->total_denda,0,',','.') }}</td><td><a class="btn light" href="{{ route('pengembalian.show', $p) }}">Detail</a></td></tr>@empty<tr><td colspan="6">Data pengembalian belum tersedia.</td></tr>@endforelse</table>{{ $pengembalian->links() }}</div>
@endsection
