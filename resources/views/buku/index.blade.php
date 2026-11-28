@extends('layouts.app')
@section('title', 'Data Buku')
@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;">
        <h1>Data Buku / Bibliografi</h1>
        <a class="btn" href="{{ route('buku.create') }}">Tambah Buku</a>
    </div>
    <form method="GET" class="grid grid-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari judul, kode, pengarang, ISBN">
        <button class="btn" type="submit">Cari</button>
    </form>
</div>
<div class="card">
    <table>
        <tr><th>Kode</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Rak</th><th>Stok</th><th>Aksi</th></tr>
        @forelse($buku as $b)
            <tr>
                <td>{{ $b->kode_buku }}</td><td>{{ $b->judul }}</td><td>{{ $b->pengarang }}</td><td>{{ $b->kategori->nama_kategori ?? '-' }}</td><td>{{ $b->rak->kode_rak ?? '-' }}</td><td>{{ $b->stok_tersedia }}/{{ $b->stok }}</td>
                <td class="actions"><a class="btn light" href="{{ route('buku.show', $b) }}">Detail</a><a class="btn warning" href="{{ route('buku.edit', $b) }}">Edit</a><form method="POST" action="{{ route('buku.destroy', $b) }}" onsubmit="return confirm('Hapus data buku?')">@csrf @method('DELETE')<button class="btn danger">Hapus</button></form></td>
            </tr>
        @empty
            <tr><td colspan="7">Data buku belum tersedia.</td></tr>
        @endforelse
    </table>
    {{ $buku->links() }}
</div>
@endsection
