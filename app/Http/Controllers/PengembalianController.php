<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\PengembalianDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    private int $dendaPerHari = 1000;

    public function index()
    {
        $pengembalian = Pengembalian::with(['peminjaman.anggota', 'petugas', 'details.buku'])
            ->latest()
            ->paginate(10);

        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create(Request $request)
    {
        $peminjaman = null;

        if ($request->filled('peminjaman_id')) {
            $peminjaman = Peminjaman::with([
                    'anggota',
                    'details' => function ($q) {
                        $q->where('status', 'dipinjam')->with('buku');
                    }
                ])
                ->whereIn('status', ['dipinjam', 'sebagian'])
                ->find($request->peminjaman_id);
        }

        /*
            Variabel ini dibuat kosong agar tidak error jika file blade lama
            masih memakai $peminjamanList. Kalau blade sudah diganti versi pencarian,
            variabel ini sebenarnya tidak dipakai.
        */
        $peminjamanList = collect();

        return view('pengembalian.create', compact('peminjaman', 'peminjamanList'));
    }

    public function cariPeminjaman(Request $request)
    {
        $keyword = $request->q;

        $peminjaman = Peminjaman::with(['anggota', 'details'])
            ->whereIn('status', ['dipinjam', 'sebagian'])
            ->where(function ($query) use ($keyword) {
                $query->where('kode_pinjam', 'like', '%' . $keyword . '%')
                    ->orWhereHas('anggota', function ($anggota) use ($keyword) {
                        $anggota->where('nama', 'like', '%' . $keyword . '%')
                            ->orWhere('nomor_anggota', 'like', '%' . $keyword . '%');
                    });
            })
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'kode_pinjam' => $p->kode_pinjam,
                    'anggota_nama' => $p->anggota->nama ?? '-',
                    'anggota_nomor' => $p->anggota->nomor_anggota ?? '-',
                    'tanggal_pinjam' => $p->tanggal_pinjam,
                    'tanggal_jatuh_tempo' => $p->tanggal_jatuh_tempo,
                    'total_buku' => $p->details
                        ->where('status', 'dipinjam')
                        ->sum('jumlah'),
                ];
            });

        return response()->json($peminjaman);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_peminjaman' => ['required', 'exists:peminjaman,id'],
            'tanggal_kembali' => ['required', 'date'],
            'detail' => ['required', 'array', 'min:1'],
            'detail.*' => ['required', 'exists:peminjaman_detail,id'],
            'catatan' => ['nullable', 'string'],
        ]);

        try {
            DB::transaction(function () use ($data) {
                $peminjaman = Peminjaman::with('details')
                    ->lockForUpdate()
                    ->findOrFail($data['id_peminjaman']);

                $tanggalKembali = \Carbon\Carbon::parse($data['tanggal_kembali']);
                $jatuhTempo = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo);

                $terlambat = $tanggalKembali->gt($jatuhTempo)
                    ? $tanggalKembali->diffInDays($jatuhTempo)
                    : 0;

                $pengembalian = Pengembalian::create([
                    'kode_kembali' => 'KMB-' . now()->format('YmdHis'),
                    'id_peminjaman' => $peminjaman->id,
                    'id_user' => auth()->id(),
                    'tanggal_kembali' => $data['tanggal_kembali'],
                    'total_denda' => 0,
                    'catatan' => $data['catatan'] ?? null,
                ]);

                $totalDenda = 0;

                foreach ($data['detail'] as $idDetail) {
                    $detail = $peminjaman->details()
                        ->where('status', 'dipinjam')
                        ->findOrFail($idDetail);

                    $jumlah = $detail->jumlah ?? 1;

                    $denda = $terlambat * $this->dendaPerHari * $jumlah;
                    $totalDenda += $denda;

                    PengembalianDetail::create([
                        'id_pengembalian' => $pengembalian->id,
                        'id_peminjaman_detail' => $detail->id,
                        'id_buku' => $detail->id_buku,
                        'jumlah' => $jumlah,
                        'terlambat_hari' => $terlambat,
                        'denda' => $denda,
                    ]);

                    $detail->update([
                        'status' => 'dikembalikan',
                    ]);

                    Buku::where('id', $detail->id_buku)
                        ->increment('stok_tersedia', $jumlah);
                }

                $pengembalian->update([
                    'total_denda' => $totalDenda,
                ]);

                $sisa = $peminjaman->details()
                    ->where('status', 'dipinjam')
                    ->count();

                $peminjaman->update([
                    'status' => $sisa > 0 ? 'sebagian' : 'dikembalikan',
                ]);
            });

            return redirect()
                ->route('pengembalian.index')
                ->with('success', 'Transaksi pengembalian berhasil disimpan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.anggota', 'petugas', 'details.buku']);

        return view('pengembalian.show', compact('pengembalian'));
    }
}