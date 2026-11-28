<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'petugas', 'details.buku']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;

            $query->where(function ($sub) use ($q) {
                $sub->where('kode_pinjam', 'like', "%{$q}%")
                    ->orWhereHas('anggota', function ($a) use ($q) {
                        $a->where('nama', 'like', "%{$q}%")
                          ->orWhere('nomor_anggota', 'like', "%{$q}%");
                    });
            });
        }

        $peminjaman = $query->latest()->paginate(10)->withQueryString();

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        return view('peminjaman.create');
    }

    public function cariAnggota(Request $request)
    {
        $keyword = $request->q;

        $anggota = Anggota::where('status', 'aktif')
            ->where(function ($query) use ($keyword) {
                $query->where('nomor_anggota', 'like', '%' . $keyword . '%')
                    ->orWhere('nama', 'like', '%' . $keyword . '%');
            })
            ->orderBy('nama')
            ->limit(10)
            ->get();

        return response()->json($anggota);
    }

    public function cariBuku(Request $request)
    {
        $keyword = $request->q;

        $buku = Buku::with(['kategori', 'rak'])
            ->where('stok_tersedia', '>', 0)
            ->where(function ($query) use ($keyword) {
                $query->where('kode_buku', 'like', '%' . $keyword . '%')
                    ->orWhere('judul', 'like', '%' . $keyword . '%')
                    ->orWhere('pengarang', 'like', '%' . $keyword . '%')
                    ->orWhere('isbn', 'like', '%' . $keyword . '%');
            })
            ->orderBy('judul')
            ->limit(10)
            ->get();

        return response()->json($buku);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_anggota' => ['required', 'exists:anggota,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'buku' => ['required', 'array', 'min:1'],
            'buku.*' => ['required', 'exists:buku,id'],
            'jumlah' => ['required', 'array'],
        ]);

        try {
            DB::transaction(function () use ($data, $request) {
                $peminjaman = Peminjaman::create([
                    'kode_pinjam' => 'PJM-' . now()->format('YmdHis'),
                    'id_anggota' => $data['id_anggota'],
                    'id_user' => auth()->id(),
                    'tanggal_pinjam' => $data['tanggal_pinjam'],
                    'tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
                    'status' => 'dipinjam',
                ]);

                foreach (array_unique($data['buku']) as $idBuku) {
                    $buku = Buku::where('id', $idBuku)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $jumlahPinjam = (int) ($request->jumlah[$idBuku] ?? 1);

                    if ($jumlahPinjam < 1) {
                        throw new \Exception('Jumlah pinjam buku tidak valid.');
                    }

                    if ($jumlahPinjam > $buku->stok_tersedia) {
                        throw new \Exception('Stok buku "' . $buku->judul . '" tidak mencukupi. Stok tersedia: ' . $buku->stok_tersedia);
                    }

                    PeminjamanDetail::create([
                        'id_peminjaman' => $peminjaman->id,
                        'id_buku' => $buku->id,
                        'jumlah' => $jumlahPinjam,
                        'status' => 'dipinjam',
                    ]);

                    $buku->decrement('stok_tersedia', $jumlahPinjam);
                }
            });

            return redirect()
                ->route('peminjaman.index')
                ->with('success', 'Transaksi peminjaman berhasil disimpan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['anggota', 'petugas', 'details.buku']);

        return view('peminjaman.show', compact('peminjaman'));
    }
}