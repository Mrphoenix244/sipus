<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalBuku' => Buku::count(),
            'totalStok' => Buku::sum('stok'),
            'totalAnggota' => Anggota::count(),
            'dipinjam' => Peminjaman::whereIn('status', ['dipinjam', 'sebagian'])->count(),
            'dikembalikan' => Pengembalian::count(),
            'terlambat' => Peminjaman::whereIn('status', ['dipinjam', 'sebagian'])
                ->whereDate('tanggal_jatuh_tempo', '<', now()->toDateString())->count(),
            'bukuTerbaru' => Buku::with(['kategori', 'rak'])->latest()->limit(5)->get(),
            'peminjamanTerbaru' => Peminjaman::with(['anggota', 'details.buku'])->latest()->limit(5)->get(),
            'kategoriPopuler' => Buku::select('id_kategori', DB::raw('COUNT(*) as total'))
                ->with('kategori')->groupBy('id_kategori')->orderByDesc('total')->limit(5)->get(),
        ];

        return view('dashboard.index', $data);
    }
}
