<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIPUS SMKN 1 Langgam')</title>

    <link rel="stylesheet" href="{{ asset('css/sipus.css') }}">

    @stack('styles')
</head>
<body class="@yield('body_class')">
    <nav class="navbar no-print">
        <div>
            <span class="brand">SIPUS SMKN 1 Langgam</span>
        </div>

        <div>
            <a href="{{ route('opac.index') }}">OPAC</a>

            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('buku.index') }}">Buku</a>
                <a href="{{ route('anggota.index') }}">Anggota</a>
                <a href="{{ route('peminjaman.index') }}">Peminjaman</a>
                <a href="{{ route('pengembalian.index') }}">Pengembalian</a>
                <a href="{{ route('laporan.index') }}">Laporan</a>

                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button class="btn secondary" type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login Petugas</a>
            @endauth
        </div>
    </nav>

    <main class="container @yield('main_class')">
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer no-print">
        Sistem Informasi Perpustakaan Berbasis Web - SMKN 1 Langgam
    </footer>

    @stack('scripts')
</body>
</html>