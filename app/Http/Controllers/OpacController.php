<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\RakBuku;
use Illuminate\Http\Request;

class OpacController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with(['kategori', 'rak']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('pengarang', 'like', "%{$q}%")
                    ->orWhere('penerbit', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('rak')) {
            $query->where('id_rak', $request->rak);
        }

        $buku = $query->orderBy('judul')->paginate(12)->withQueryString();
        $kategori = KategoriBuku::orderBy('nama_kategori')->get();
        $rak = RakBuku::orderBy('kode_rak')->get();

        return view('opac.index', compact('buku', 'kategori', 'rak'));
    }

    public function show(Buku $buku)
    {
        $buku->load(['kategori', 'rak']);
        return view('opac.show', compact('buku'));
    }
}
