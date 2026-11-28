@extends('layouts.app')
@section('title', 'Detail Anggota')
@section('content')
<div class="card"><h1>Detail Anggota</h1><table><tr><th>Nomor</th><td>{{ $anggota->nomor_anggota }}</td></tr><tr><th>Nama</th><td>{{ $anggota->nama }}</td></tr><tr><th>Jenis</th><td>{{ ucfirst($anggota->jenis_anggota) }}</td></tr><tr><th>NIS/NIP</th><td>{{ $anggota->nis_nip ?? '-' }}</td></tr><tr><th>Kelas</th><td>{{ $anggota->kelas ?? '-' }}</td></tr><tr><th>Jurusan</th><td>{{ $anggota->jurusan ?? '-' }}</td></tr><tr><th>Status</th><td>{{ $anggota->status }}</td></tr></table><p><a class="btn light" href="{{ route('anggota.index') }}">Kembali</a></p></div>
@endsection
