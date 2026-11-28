<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengembalianDetail extends Model
{
    use HasFactory;

    protected $table = 'pengembalian_detail';
    protected $fillable = [
        'id_pengembalian', 'id_peminjaman_detail', 'id_buku', 'jumlah',
        'terlambat_hari', 'denda'
    ];

    public function pengembalian()
    {
        return $this->belongsTo(Pengembalian::class, 'id_pengembalian');
    }

    public function detailPeminjaman()
    {
        return $this->belongsTo(PeminjamanDetail::class, 'id_peminjaman_detail');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }
}
