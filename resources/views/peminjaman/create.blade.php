@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<style>
    .search-box {
        position: relative;
    }

    .search-result {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 30;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        margin-top: 6px;
        max-height: 260px;
        overflow-y: auto;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
        display: none;
    }

    .search-item {
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        cursor: pointer;
    }

    .search-item:hover {
        background: #f1f5f9;
    }

    .search-item:last-child {
        border-bottom: none;
    }

    .selected-info {
        margin-top: 10px;
        padding: 12px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        color: #1e3a8a;
        display: none;
    }

    .table-pilih-buku {
        width: 100%;
        border-collapse: collapse;
        margin-top: 14px;
    }

    .table-pilih-buku th,
    .table-pilih-buku td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        vertical-align: top;
    }

    .table-pilih-buku th {
        background: #0f172a;
        color: #ffffff;
    }

    .jumlah-input {
        width: 90px;
    }

    .aksi-hapus {
        background: #fee2e2;
        color: #991b1b;
    }

    .aksi-hapus:hover {
        background: #fecaca;
    }
</style>

<div class="card">
    <h1>Tambah Peminjaman</h1>

    <form method="POST" action="{{ route('peminjaman.store') }}" id="formPeminjaman">
        @csrf

        <div class="grid grid-2">
            <div class="form-row search-box">
                <label>Cari Anggota</label>

                <input 
                    type="text" 
                    id="cari_anggota" 
                    placeholder="Ketik nomor anggota atau nama anggota"
                    autocomplete="off"
                >

                <input type="hidden" name="id_anggota" id="id_anggota">

                <div id="hasil_anggota" class="search-result"></div>
                <div id="anggota_terpilih" class="selected-info"></div>
            </div>

            <div class="form-row">
                <label>Tanggal Pinjam</label>
                <input 
                    type="date" 
                    name="tanggal_pinjam" 
                    value="{{ date('Y-m-d') }}" 
                    required
                >
            </div>

            <div class="form-row">
                <label>Tanggal Jatuh Tempo</label>
                <input 
                    type="date" 
                    name="tanggal_jatuh_tempo" 
                    value="{{ now()->addDays(7)->format('Y-m-d') }}" 
                    required
                >
            </div>
        </div>

        <hr>

        <h3>Cari Buku</h3>

        <div class="form-row search-box">
            <label>Cari Buku</label>

            <input 
                type="text" 
                id="cari_buku" 
                placeholder="Ketik kode buku, judul, pengarang, atau ISBN"
                autocomplete="off"
            >

            <div id="hasil_buku" class="search-result"></div>
        </div>

        <table class="table-pilih-buku">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Rak</th>
                    <th>Stok</th>
                    <th>Jumlah Pinjam</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="daftar_buku_dipilih">
                <tr id="kosong_buku">
                    <td colspan="6">Belum ada buku yang dipilih.</td>
                </tr>
            </tbody>
        </table>

        <p>
            <button class="btn" type="submit">Simpan Peminjaman</button>
            <a class="btn light" href="{{ route('peminjaman.index') }}">Batal</a>
        </p>
    </form>
</div>

<script>
    const cariAnggota = document.getElementById('cari_anggota');
    const hasilAnggota = document.getElementById('hasil_anggota');
    const idAnggota = document.getElementById('id_anggota');
    const anggotaTerpilih = document.getElementById('anggota_terpilih');

    const cariBuku = document.getElementById('cari_buku');
    const hasilBuku = document.getElementById('hasil_buku');
    const daftarBukuDipilih = document.getElementById('daftar_buku_dipilih');
    const kosongBuku = document.getElementById('kosong_buku');
    const formPeminjaman = document.getElementById('formPeminjaman');

    let timerAnggota = null;
    let timerBuku = null;
    let bukuDipilih = [];

    cariAnggota.addEventListener('keyup', function () {
        clearTimeout(timerAnggota);

        const keyword = this.value.trim();
        idAnggota.value = '';
        anggotaTerpilih.style.display = 'none';
        anggotaTerpilih.innerHTML = '';

        if (keyword.length < 2) {
            hasilAnggota.style.display = 'none';
            hasilAnggota.innerHTML = '';
            return;
        }

        timerAnggota = setTimeout(function () {
            fetch(`{{ route('peminjaman.cariAnggota') }}?q=${encodeURIComponent(keyword)}`)
                .then(response => response.json())
                .then(data => {
                    hasilAnggota.innerHTML = '';

                    if (data.length === 0) {
                        hasilAnggota.innerHTML = '<div class="search-item">Anggota tidak ditemukan.</div>';
                    }

                    data.forEach(item => {
                        const div = document.createElement('div');
                        div.classList.add('search-item');

                        div.innerHTML = `
                            <strong>${item.nomor_anggota} - ${item.nama}</strong><br>
                            <span>${item.jenis_anggota ?? '-'}</span>
                        `;

                        div.addEventListener('click', function () {
                            idAnggota.value = item.id;
                            cariAnggota.value = `${item.nomor_anggota} - ${item.nama}`;

                            anggotaTerpilih.style.display = 'block';
                            anggotaTerpilih.innerHTML = `
                                Anggota dipilih: <strong>${item.nama}</strong><br>
                                Nomor Anggota: ${item.nomor_anggota}
                            `;

                            hasilAnggota.style.display = 'none';
                        });

                        hasilAnggota.appendChild(div);
                    });

                    hasilAnggota.style.display = 'block';
                });
        }, 300);
    });

    cariBuku.addEventListener('keyup', function () {
        clearTimeout(timerBuku);

        const keyword = this.value.trim();

        if (keyword.length < 2) {
            hasilBuku.style.display = 'none';
            hasilBuku.innerHTML = '';
            return;
        }

        timerBuku = setTimeout(function () {
            fetch(`{{ route('peminjaman.cariBuku') }}?q=${encodeURIComponent(keyword)}`)
                .then(response => response.json())
                .then(data => {
                    hasilBuku.innerHTML = '';

                    if (data.length === 0) {
                        hasilBuku.innerHTML = '<div class="search-item">Buku tidak ditemukan.</div>';
                    }

                    data.forEach(item => {
                        const div = document.createElement('div');
                        div.classList.add('search-item');

                        const kategori = item.kategori ? item.kategori.nama_kategori : '-';
                        const rak = item.rak ? item.rak.kode_rak : '-';

                        div.innerHTML = `
                            <strong>${item.kode_buku} - ${item.judul}</strong><br>
                            <span>
                                Pengarang: ${item.pengarang ?? '-'} |
                                Kategori: ${kategori} |
                                Rak: ${rak} |
                                Stok: ${item.stok_tersedia}
                            </span>
                        `;

                        div.addEventListener('click', function () {
                            tambahBuku(item);
                            cariBuku.value = '';
                            hasilBuku.style.display = 'none';
                        });

                        hasilBuku.appendChild(div);
                    });

                    hasilBuku.style.display = 'block';
                });
        }, 300);
    });

    function tambahBuku(buku) {
        if (bukuDipilih.includes(buku.id)) {
            alert('Buku ini sudah dipilih.');
            return;
        }

        bukuDipilih.push(buku.id);

        if (kosongBuku) {
            kosongBuku.style.display = 'none';
        }

        const rak = buku.rak ? buku.rak.kode_rak : '-';

        const tr = document.createElement('tr');
        tr.setAttribute('id', `row_buku_${buku.id}`);

        tr.innerHTML = `
            <td>
                ${buku.kode_buku}
                <input type="hidden" name="buku[]" value="${buku.id}">
            </td>
            <td>${buku.judul}</td>
            <td>${rak}</td>
            <td>${buku.stok_tersedia}</td>
            <td>
                <input 
                    type="number" 
                    name="jumlah[${buku.id}]" 
                    value="1" 
                    min="1" 
                    max="${buku.stok_tersedia}" 
                    class="jumlah-input"
                    required
                >
            </td>
            <td>
                <button type="button" class="btn light aksi-hapus" onclick="hapusBuku(${buku.id})">
                    Hapus
                </button>
            </td>
        `;

        daftarBukuDipilih.appendChild(tr);
    }

    function hapusBuku(id) {
        bukuDipilih = bukuDipilih.filter(item => item !== id);

        const row = document.getElementById(`row_buku_${id}`);
        if (row) {
            row.remove();
        }

        if (bukuDipilih.length === 0 && kosongBuku) {
            kosongBuku.style.display = '';
        }
    }

    formPeminjaman.addEventListener('submit', function (event) {
        if (!idAnggota.value) {
            event.preventDefault();
            alert('Silakan pilih anggota terlebih dahulu.');
            cariAnggota.focus();
            return;
        }

        if (bukuDipilih.length === 0) {
            event.preventDefault();
            alert('Silakan pilih minimal satu buku.');
            cariBuku.focus();
            return;
        }
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.search-box')) {
            hasilAnggota.style.display = 'none';
            hasilBuku.style.display = 'none';
        }
    });
</script>
@endsection