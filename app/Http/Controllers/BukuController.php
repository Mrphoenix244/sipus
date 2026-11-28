<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\RakBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class BukuController extends Controller
{
    /**
     * Menentukan disk penyimpanan sampul buku.
     * Lokal menggunakan public, production menggunakan s3/R2.
     */
    private function coverDisk(): string
    {
        $disk = config('filesystems.default', 'local');

        return $disk === 'local' ? 'public' : $disk;
    }

    /**
     * Menampilkan daftar buku.
     */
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

        $buku = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', compact('buku'));
    }

    /**
     * Form tambah buku.
     */
    public function create()
    {
        return view('buku.create', $this->formData());
    }

    /**
     * Menyimpan buku baru beserta foto sampul.
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $coverFile = $data['cover'] ?? null;
        unset($data['cover']);

        $data['stok_tersedia'] = $data['stok'];

        $coverPath = null;

        try {
            if ($coverFile) {
                $coverPath = $coverFile->store(
                    'covers',
                    $this->coverDisk()
                );

                if (!$coverPath) {
                    throw new \RuntimeException(
                        'Gagal menyimpan foto sampul buku.'
                    );
                }

                $data['cover'] = $coverPath;
            }

            Buku::create($data);

        } catch (Throwable $e) {
            if ($coverPath) {
                Storage::disk($this->coverDisk())
                    ->delete($coverPath);
            }

            throw $e;
        }

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    /**
     * Detail buku.
     */
    public function show(Buku $buku)
    {
        $buku->load(['kategori', 'rak']);

        return view('buku.show', compact('buku'));
    }

    /**
     * Form edit buku.
     */
    public function edit(Buku $buku)
    {
        return view(
            'buku.edit',
            array_merge($this->formData(), compact('buku'))
        );
    }

    /**
     * Memperbarui data buku dan foto sampul.
     */
    public function update(Request $request, Buku $buku)
    {
        $data = $this->validateData($request, $buku->id);

        $coverFile = $data['cover'] ?? null;
        unset($data['cover']);

        // Mempertahankan jumlah buku yang sedang dipinjam.
        $dipinjam = max(
            0,
            $buku->stok - $buku->stok_tersedia
        );

        $data['stok_tersedia'] = max(
            0,
            $data['stok'] - $dipinjam
        );

        $oldCover = $buku->cover;
        $newCover = null;

        try {
            if ($coverFile) {
                $newCover = $coverFile->store(
                    'covers',
                    $this->coverDisk()
                );

                if (!$newCover) {
                    throw new \RuntimeException(
                        'Gagal mengunggah foto sampul baru.'
                    );
                }

                $data['cover'] = $newCover;
            }

            $buku->update($data);

        } catch (Throwable $e) {
            // Bersihkan file baru jika update database gagal.
            if ($newCover) {
                Storage::disk($this->coverDisk())
                    ->delete($newCover);
            }

            throw $e;
        }

        // Hapus sampul lama setelah data berhasil diperbarui.
        if (
            $newCover &&
            $oldCover &&
            $oldCover !== $newCover
        ) {
            Storage::disk($this->coverDisk())
                ->delete($oldCover);
        }

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * Menghapus data buku.
     */
    public function destroy(Buku $buku)
    {
        // Buku yang sudah memiliki transaksi tidak boleh dihapus.
        if ($buku->detailPeminjaman()->exists()) {
            return back()->with(
                'error',
                'Buku tidak dapat dihapus karena sudah memiliki transaksi.'
            );
        }

        $cover = $buku->cover;

        $buku->delete();

        // Hapus foto setelah data buku berhasil dihapus.
        if ($cover) {
            Storage::disk($this->coverDisk())
                ->delete($cover);
        }

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    /**
     * Data kategori dan rak untuk form.
     */
    private function formData(): array
    {
        return [
            'kategori' => KategoriBuku::orderBy('nama_kategori')->get(),
            'rak' => RakBuku::orderBy('kode_rak')->get(),
        ];
    }

    /**
     * Validasi data buku.
     */
    private function validateData(
        Request $request,
        ?int $ignoreId = null
    ): array {
        return $request->validate([
            'kode_buku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('buku', 'kode_buku')
                    ->ignore($ignoreId),
            ],

            'isbn' => [
                'nullable',
                'string',
                'max:30',
            ],

            'judul' => [
                'required',
                'string',
                'max:200',
            ],

            'pengarang' => [
                'required',
                'string',
                'max:150',
            ],

            'penerbit' => [
                'nullable',
                'string',
                'max:150',
            ],

            'tahun_terbit' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ],

            'id_kategori' => [
                'required',
                'exists:kategori_buku,id',
            ],

            'id_rak' => [
                'required',
                'exists:rak_buku,id',
            ],

            'stok' => [
                'required',
                'integer',
                'min:0',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);
    }
}
