@extends('layouts.app')

@section('title', 'Tambah Pengembalian')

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
        max-height: 280px;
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

    .book-return-item {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .book-return-item input {
        margin-top: 5px;
        width: auto;
    }

    .detail-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 14px;
    }
</style>

<div class="card">
    <h1>Tambah Pengembalian</h1>

    <form method="GET" action="{{ route('pengembalian.create') }}">
        <div class="grid grid-2">
            <div class="form-row search-box">
                <label>Cari Transaksi Peminjaman</label>

                <input 
                    type="text" 
                    id="cari_peminjaman" 
                    placeholder="Ketik kode peminjaman, nama anggota, atau nomor anggota"
                    autocomplete="off"
                    value="{{ $peminjaman ? $peminjaman->kode_pinjam . ' - ' . $peminjaman->anggota->nama : '' }}"
                >

                <input 
                    type="hidden" 
                    name="peminjaman_id" 
                    id="peminjaman_id"
                    value="{{ $peminjaman->id ?? '' }}"
                >

                <div id="hasil_peminjaman" class="search-result"></div>

                <div 
                    id="peminjaman_terpilih" 
                    class="selected-info"
                    style="{{ $peminjaman ? 'display:block' : '' }}"
                >
                    @if($peminjaman)
                        Transaksi dipilih:
                        <strong>{{ $peminjaman->kode_pinjam }}</strong><br>
                        Anggota: {{ $peminjaman->anggota->nama }}<br>
                        Jatuh Tempo: {{ $peminjaman->tanggal_jatuh_tempo }}
                    @endif
                </div>
            </div>

            <div class="form-row" style="align-self:end">
                <button class="btn" type="submit">Tampilkan</button>
            </div>
        </div>
    </form>
</div>

@if($peminjaman)
    <div class="card">
        <h3>Data Peminjaman</h3>

        <div class="detail-box">
            <p>
                <strong>Kode Peminjaman:</strong> {{ $peminjaman->kode_pinjam }}<br>
                <strong>Nama Anggota:</strong> {{ $peminjaman->anggota->nama }}<br>
                <strong>Nomor Anggota:</strong> {{ $peminjaman->anggota->nomor_anggota ?? '-' }}<br>
                <strong>Tanggal Pinjam:</strong> {{ $peminjaman->tanggal_pinjam }}<br>
                <strong>Jatuh Tempo:</strong> {{ $peminjaman->tanggal_jatuh_tempo }}
            </p>
        </div>

        <form method="POST" action="{{ route('pengembalian.store') }}">
            @csrf

            <input type="hidden" name="id_peminjaman" value="{{ $peminjaman->id }}">

            <div class="form-row">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" value="{{ date('Y-m-d') }}" required>
            </div>

            <h3>Buku yang Dikembalikan</h3>

            @foreach($peminjaman->details as $d)
                <label class="card book-return-item">
                    <input 
                        type="checkbox" 
                        name="detail[]" 
                        value="{{ $d->id }}" 
                        checked
                    >

                    <span>
                        <strong>{{ $d->buku->kode_buku }} - {{ $d->buku->judul }}</strong><br>
                        <span class="small">
                            Jumlah dipinjam: {{ $d->jumlah ?? 1 }} |
                            Status: {{ $d->status }}
                        </span>
                    </span>
                </label>
            @endforeach

            <div class="form-row">
                <label>Catatan</label>
                <textarea name="catatan" placeholder="Masukkan catatan jika ada"></textarea>
            </div>

            <button class="btn" type="submit">Simpan Pengembalian</button>
            <a class="btn light" href="{{ route('pengembalian.index') }}">Batal</a>
        </form>
    </div>
@endif

<script>
    const cariPeminjaman = document.getElementById('cari_peminjaman');
    const hasilPeminjaman = document.getElementById('hasil_peminjaman');
    const peminjamanId = document.getElementById('peminjaman_id');
    const peminjamanTerpilih = document.getElementById('peminjaman_terpilih');

    let timerPeminjaman = null;

    cariPeminjaman.addEventListener('keyup', function () {
        clearTimeout(timerPeminjaman);

        const keyword = this.value.trim();

        peminjamanId.value = '';

        if (keyword.length < 2) {
            hasilPeminjaman.style.display = 'none';
            hasilPeminjaman.innerHTML = '';
            return;
        }

        timerPeminjaman = setTimeout(function () {
            fetch(`{{ route('pengembalian.cariPeminjaman') }}?q=${encodeURIComponent(keyword)}`)
                .then(response => response.json())
                .then(data => {
                    hasilPeminjaman.innerHTML = '';

                    if (data.length === 0) {
                        hasilPeminjaman.innerHTML = '<div class="search-item">Transaksi peminjaman tidak ditemukan.</div>';
                    }

                    data.forEach(item => {
                        const div = document.createElement('div');
                        div.classList.add('search-item');

                        div.innerHTML = `
                            <strong>${item.kode_pinjam} - ${item.anggota_nama}</strong><br>
                            <span>
                                Nomor Anggota: ${item.anggota_nomor} |
                                Jatuh Tempo: ${item.tanggal_jatuh_tempo} |
                                Total Buku: ${item.total_buku}
                            </span>
                        `;

                        div.addEventListener('click', function () {
                            peminjamanId.value = item.id;
                            cariPeminjaman.value = `${item.kode_pinjam} - ${item.anggota_nama}`;

                            peminjamanTerpilih.style.display = 'block';
                            peminjamanTerpilih.innerHTML = `
                                Transaksi dipilih:
                                <strong>${item.kode_pinjam}</strong><br>
                                Anggota: ${item.anggota_nama}<br>
                                Jatuh Tempo: ${item.tanggal_jatuh_tempo}<br>
                                Total Buku: ${item.total_buku}
                            `;

                            hasilPeminjaman.style.display = 'none';
                        });

                        hasilPeminjaman.appendChild(div);
                    });

                    hasilPeminjaman.style.display = 'block';
                });
        }, 300);
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.search-box')) {
            hasilPeminjaman.style.display = 'none';
        }
    });
</script>
@endsection