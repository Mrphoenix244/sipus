<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\RakBuku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with(['kategori', 'rak']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('kode_buku', 'like', "%{$q}%")
                    ->orWhere('pengarang', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        $buku = $query->latest()->paginate(10)->withQueryString();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['stok_tersedia'] = $data['stok'];
        Buku::create($data);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        $buku->load(['kategori', 'rak']);
        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', array_merge($this->formData(), compact('buku')));
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $this->validateData($request, $buku->id);
        $dipinjam = max(0, $buku->stok - $buku->stok_tersedia);
        $data['stok_tersedia'] = max(0, $data['stok'] - $dipinjam);
        $buku->update($data);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->detailPeminjaman()->exists()) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sudah memiliki transaksi.');
        }

        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'kategori' => KategoriBuku::orderBy('nama_kategori')->get(),
            'rak' => RakBuku::orderBy('kode_rak')->get(),
        ];
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        $uniqueKode = 'unique:buku,kode_buku';
        if ($ignoreId) {
            $uniqueKode .= ',' . $ignoreId;
        }

        return $request->validate([
            'kode_buku' => ['required', 'string', 'max:50', $uniqueKode],
            'isbn' => ['nullable', 'string', 'max:30'],
            'judul' => ['required', 'string', 'max:200'],
            'pengarang' => ['required', 'string', 'max:150'],
            'penerbit' => ['nullable', 'string', 'max:150'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'id_kategori' => ['required', 'exists:kategori_buku,id'],
            'id_rak' => ['required', 'exists:rak_buku,id'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);
    }
}
