@extends('layouts.app')

@section('title', 'Dashboard')
@section('body_class', 'dashboard-body')
@section('main_class', 'dashboard-full')

@section('content')
<style>
    .dashboard-full {
        max-width: none !important;
        width: 100% !important;
    }

    .dashboard-body {
        background: #0f172a;
    }

    .dashboard-page {
        position: relative;
        left: 50%;
        right: 50%;
        width: 100vw;
        min-height: calc(100vh - 105px);
        margin-left: -50vw;
        margin-right: -50vw;
        margin-top: -24px;
        margin-bottom: -24px;
        padding: 32px 40px;
        box-sizing: border-box;
        background:
            linear-gradient(rgba(15, 23, 42, 0.72), rgba(15, 23, 42, 0.86)),
            url("{{ asset('images/bg-perpus.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        color: #ffffff;
    }

    .dashboard-wrapper {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
    }

    .dashboard-header {
        margin-bottom: 24px;
        padding: 26px 30px;
        border-radius: 20px;
        background: rgba(15, 23, 42, 0.50);
        border: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.20);
    }

    .dashboard-header h1 {
        margin: 0;
        font-size: 34px;
        font-weight: 800;
        color: #ffffff;
    }

    .dashboard-header p {
        margin: 10px 0 0;
        color: #e5e7eb;
        font-size: 15px;
    }

    .dashboard-card {
        background: rgba(255, 255, 255, 0.94);
        color: #0f172a;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.22);
        border: 1px solid rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(8px);
    }

    .dashboard-card .small {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .dashboard-card .metric {
        font-size: 40px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1;
    }

    .dashboard-card h3 {
        margin-top: 0;
        margin-bottom: 16px;
        font-size: 20px;
        color: #0f172a;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .dashboard-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .dashboard-card.table-card {
        min-height: 360px;
    }

    .table-wrapper {
        max-height: 285px;
        overflow-y: auto;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        background: #ffffff;
    }

    .dashboard-table th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #0f172a;
        color: #ffffff;
        text-align: left;
        padding: 13px 14px;
        font-size: 14px;
    }

    .dashboard-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #e5e7eb;
        color: #334155;
        font-size: 14px;
    }

    .dashboard-table tr:last-child td {
        border-bottom: none;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 999px;
        background: #dbeafe;
        color: #1e40af;
        font-size: 12px;
        font-weight: 700;
    }

    @media (max-width: 1023px) {
        .dashboard-page {
            margin-top: -18px;
            margin-bottom: -18px;
            padding: 24px;
            min-height: 100vh;
        }

        .dashboard-header h1 {
            font-size: 28px;
        }

        .dashboard-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-content {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .dashboard-page {
            padding: 18px;
        }

        .dashboard-header {
            padding: 22px;
        }

        .dashboard-header h1 {
            font-size: 25px;
        }

        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .dashboard-card {
            padding: 18px;
        }

        .dashboard-card .metric {
            font-size: 34px;
        }

        .table-wrapper {
            overflow-x: auto;
        }
    }
</style>

<div class="dashboard-page">
    <div class="dashboard-wrapper">
        <div class="dashboard-header">
            <h1>Dashboard Admin Panel</h1>
            <p>Sistem Informasi Perpustakaan Berbasis Web SMKN 1 Langgam</p>
        </div>

        <div class="dashboard-stats">
            <div class="dashboard-card">
                <div class="small">Total Judul Buku</div>
                <div class="metric">{{ $totalBuku }}</div>
            </div>

            <div class="dashboard-card">
                <div class="small">Total Stok Buku</div>
                <div class="metric">{{ $totalStok }}</div>
            </div>

            <div class="dashboard-card">
                <div class="small">Total Anggota</div>
                <div class="metric">{{ $totalAnggota }}</div>
            </div>

            <div class="dashboard-card">
                <div class="small">Transaksi Aktif</div>
                <div class="metric">{{ $dipinjam }}</div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="dashboard-card table-card">
                <h3>Peminjaman Terbaru</h3>

                <div class="table-wrapper">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Anggota</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($peminjamanTerbaru as $p)
                                <tr>
                                    <td>{{ $p->kode_pinjam }}</td>
                                    <td>{{ optional($p->anggota)->nama ?? '-' }}</td>
                                    <td>
                                        <span class="badge">{{ $p->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dashboard-card table-card">
                <h3>Buku Terbaru</h3>

                <div class="table-wrapper">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Tersedia</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($bukuTerbaru as $b)
                                <tr>
                                    <td>{{ $b->judul }}</td>
                                    <td>{{ optional($b->kategori)->nama_kategori ?? '-' }}</td>
                                    <td>{{ $b->stok_tersedia }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">Belum ada buku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection