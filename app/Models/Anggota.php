<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';
    protected $fillable = [
        'nomor_anggota', 'nama', 'jenis_anggota', 'nis_nip', 'kelas', 'jurusan',
        'jenis_kelamin', 'no_hp', 'alamat', 'status'
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_anggota');
    }
}
