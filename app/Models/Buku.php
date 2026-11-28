<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $fillable = [
        'kode_buku', 'isbn', 'judul', 'pengarang', 'penerbit', 'tahun_terbit',
        'id_kategori', 'id_rak', 'stok', 'stok_tersedia', 'deskripsi', 'cover'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class, 'id_kategori');
    }

    public function rak()
    {
        return $this->belongsTo(RakBuku::class, 'id_rak');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(PeminjamanDetail::class, 'id_buku');
    }
}
