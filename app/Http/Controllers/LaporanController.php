<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'peminjaman');
        $tanggalMulai = $request->get('tanggal_mulai');
        $tanggalSelesai = $request->get('tanggal_selesai');

        $data = collect();
        if ($jenis === 'buku') {
            $data = Buku::with(['kategori', 'rak'])->orderBy('judul')->get();
        } elseif ($jenis === 'anggota') {
            $data = Anggota::orderBy('nama')->get();
        } elseif ($jenis === 'pengembalian') {
            $query = Pengembalian::with(['peminjaman.anggota', 'petugas']);
            if ($tanggalMulai) $query->whereDate('tanggal_kembali', '>=', $tanggalMulai);
            if ($tanggalSelesai) $query->whereDate('tanggal_kembali', '<=', $tanggalSelesai);
            $data = $query->latest()->get();
        } else {
            $query = Peminjaman::with(['anggota', 'petugas']);
            if ($tanggalMulai) $query->whereDate('tanggal_pinjam', '>=', $tanggalMulai);
            if ($tanggalSelesai) $query->whereDate('tanggal_pinjam', '<=', $tanggalSelesai);
            $data = $query->latest()->get();
        }

        return view('laporan.index', compact('jenis', 'tanggalMulai', 'tanggalSelesai', 'data'));
    }
}
