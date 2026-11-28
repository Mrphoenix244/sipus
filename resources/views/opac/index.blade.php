@extends('layouts.app')

@section('title', 'OPAC Katalog Online')
@section('body_class', 'opac-body')
@section('main_class', 'opac-main-full')

@section('content')
<style>
    /* Hilangkan batas lebar container bawaan */
    .opac-main-full {
        max-width: none !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Background full satu halaman */
    .opac-page {
        min-height: calc(100vh - 110px);
        width: 100%;
        background:
            linear-gradient(rgba(15, 23, 42, 0.68), rgba(15, 23, 42, 0.82)),
            url("{{ asset('images/bg-perpus.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        padding: 32px 40px;
        box-sizing: border-box;
    }

    /* Konten di tengah tapi background tetap full */
    .opac-wrapper {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .opac-hero {
        color: #ffffff;
        margin-bottom: 24px;
        padding: 28px 30px;
        border-radius: 20px;
        background: rgba(15, 23, 42, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.20);
        backdrop-filter: blur(8px);
    }

    .opac-hero h1 {
        margin: 0;
        font-size: 34px;
        font-weight: 800;
    }

    .opac-hero p {
        margin: 10px 0 0;
        color: #e5e7eb;
        font-size: 15px;
    }

    .opac-search-card,
    .opac-book-card,
    .opac-empty,
    .opac-pagination {
        background: rgba(255, 255, 255, 0.94);
        border-radius: 18px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.35);
    }

    .opac-search-card {
        padding: 22px;
        margin-bottom: 24px;
    }

    .opac-form-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 16px;
        align-items: end;
    }

    .form-row label {
        display: block;
        margin-bottom: 7px;
        color: #0f172a;
        font-weight: 700;
        font-size: 14px;
    }

    .form-row input,
    .form-row select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 14px;
        box-sizing: border-box;
        background: #ffffff;
    }

    .opac-action {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .opac-book-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .opac-book-card {
        padding: 22px;
    }

    .opac-book-card h3 {
        margin: 0 0 12px;
        color: #0f172a;
        font-size: 19px;
        line-height: 1.35;
    }

    .opac-book-card .small {
        color: #475569;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .book-footer {
        margin-top: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge.green {
        background: #dcfce7;
        color: #166534;
    }

    .badge.red {
        background: #fee2e2;
        color: #991b1b;
    }

    .opac-empty {
        grid-column: 1 / -1;
        padding: 22px;
        color: #334155;
    }

    .opac-pagination {
        margin-top: 24px;
        padding: 14px 18px;
    }

    @media (max-width: 992px) {
        .opac-page {
            padding: 24px;
        }

        .opac-form-grid {
            grid-template-columns: 1fr 1fr;
        }

        .opac-book-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .opac-page {
            padding: 18px;
        }

        .opac-hero h1 {
            font-size: 26px;
        }

        .opac-form-grid,
        .opac-book-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="opac-page">
    <div class="opac-wrapper">
        <div class="opac-hero">
            <h1>OPAC / Katalog Online</h1>
            <p>Siswa dan guru dapat mencari buku berdasarkan judul, pengarang, kategori, atau rak.</p>
        </div>

        <div class="opac-search-card">
            <form method="GET" action="{{ route('opac.search') }}" class="opac-form-grid">
                <div class="form-row">
                    <label>Kata Kunci</label>
                    <input name="q" value="{{ request('q') }}" placeholder="Judul, pengarang, ISBN">
                </div>

                <div class="form-row">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="">Semua kategori</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <label>Rak</label>
                    <select name="rak">
                        <option value="">Semua rak</option>
                        @foreach($rak as $r)
                            <option value="{{ $r->id }}" @selected(request('rak') == $r->id)>
                                {{ $r->kode_rak }} - {{ $r->nama_rak }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="opac-action">
                        <button class="btn" type="submit">Cari Buku</button>
                        <a class="btn light" href="{{ route('opac.index') }}">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="opac-book-grid">
            @forelse($buku as $b)
                <div class="opac-book-card">
                    <h3>{{ $b->judul }}</h3>
                    <div class="small">Pengarang: {{ $b->pengarang }}</div>
                    <div class="small">Kategori: {{ $b->kategori->nama_kategori ?? '-' }}</div>
                    <div class="small">Rak: {{ $b->rak->kode_rak ?? '-' }}</div>

                    <div class="book-footer">
                        <span class="badge {{ $b->stok_tersedia > 0 ? 'green' : 'red' }}">
                            Tersedia: {{ $b->stok_tersedia }}
                        </span>
                        <a class="btn light" href="{{ route('opac.show', $b) }}">Detail</a>
                    </div>
                </div>
            @empty
                <div class="opac-empty">
                    Data buku tidak ditemukan.
                </div>
            @endforelse
        </div>

        <div class="opac-pagination no-print">
            {{ $buku->links() }}
        </div>
    </div>
</div>
@endsection