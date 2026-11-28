<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\RakBuku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@sipus.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Perpustakaan',
            'username' => 'petugas',
            'email' => 'petugas@sipus.local',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        $kategori = collect(['Teknologi Informasi', 'Bahasa Indonesia', 'Matematika', 'Kejuruan', 'Fiksi Edukatif'])
            ->mapWithKeys(fn($nama) => [$nama => KategoriBuku::create(['nama_kategori' => $nama])]);

        $rakA = RakBuku::create(['kode_rak' => 'RAK-A1', 'nama_rak' => 'Rak A1', 'lokasi' => 'Ruang Perpustakaan']);
        $rakB = RakBuku::create(['kode_rak' => 'RAK-B1', 'nama_rak' => 'Rak B1', 'lokasi' => 'Ruang Perpustakaan']);

        Buku::create([
            'kode_buku' => 'BK-001',
            'isbn' => '9786020000011',
            'judul' => 'Dasar-Dasar Pemrograman Web',
            'pengarang' => 'Tim Informatika',
            'penerbit' => 'Pustaka Edukasi',
            'tahun_terbit' => 2024,
            'id_kategori' => $kategori['Teknologi Informasi']->id,
            'id_rak' => $rakA->id,
            'stok' => 5,
            'stok_tersedia' => 5,
            'deskripsi' => 'Buku pengantar pemrograman web untuk siswa SMK.',
        ]);

        Buku::create([
            'kode_buku' => 'BK-002',
            'isbn' => '9786020000028',
            'judul' => 'Administrasi Sistem Jaringan',
            'pengarang' => 'R. Saputra',
            'penerbit' => 'Media Sekolah',
            'tahun_terbit' => 2023,
            'id_kategori' => $kategori['Kejuruan']->id,
            'id_rak' => $rakB->id,
            'stok' => 3,
            'stok_tersedia' => 3,
            'deskripsi' => 'Buku materi kejuruan untuk administrasi sistem jaringan.',
        ]);

        Anggota::create([
            'nomor_anggota' => 'AG-001',
            'nama' => 'Ahmad Fauzi',
            'jenis_anggota' => 'siswa',
            'nis_nip' => '2026001',
            'kelas' => 'XI',
            'jurusan' => 'TKJ',
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);

        Anggota::create([
            'nomor_anggota' => 'AG-002',
            'nama' => 'Siti Rahma',
            'jenis_anggota' => 'guru',
            'nis_nip' => '1989001',
            'jenis_kelamin' => 'P',
            'status' => 'aktif',
        ]);
    }
}
