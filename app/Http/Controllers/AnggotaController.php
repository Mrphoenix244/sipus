<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::query();
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nomor_anggota', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('nis_nip', 'like', "%{$q}%")
                    ->orWhere('kelas', 'like', "%{$q}%");
            });
        }
        $anggota = $query->latest()->paginate(10)->withQueryString();
        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        Anggota::create($this->validateData($request));
        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function show(Anggota $anggotum)
    {
        $anggota = $anggotum;
        return view('anggota.show', compact('anggota'));
    }

    public function edit(Anggota $anggotum)
    {
        $anggota = $anggotum;
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $anggotum->update($this->validateData($request, $anggotum->id));
        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggotum)
    {
        if ($anggotum->peminjaman()->exists()) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena sudah memiliki transaksi.');
        }

        $anggotum->delete();
        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        $uniqueNomor = 'unique:anggota,nomor_anggota';
        if ($ignoreId) {
            $uniqueNomor .= ',' . $ignoreId;
        }

        return $request->validate([
            'nomor_anggota' => ['required', 'string', 'max:50', $uniqueNomor],
            'nama' => ['required', 'string', 'max:150'],
            'jenis_anggota' => ['required', 'in:siswa,guru,petugas'],
            'nis_nip' => ['nullable', 'string', 'max:50'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'jurusan' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);
    }
}
