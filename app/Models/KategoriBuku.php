<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriBuku extends Model
{
    use HasFactory;

    protected $table = 'kategori_buku';
    protected $fillable = ['nama_kategori', 'keterangan'];

    public function buku()
    {
        return $this->hasMany(Buku::class, 'id_kategori');
    }
}
