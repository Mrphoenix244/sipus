@extends('layouts.app')
@section('title', 'Login Petugas')
@section('content')
<div class="card" style="max-width:460px;margin:40px auto;">
    <h2>Login Admin/Petugas</h2>
    <p class="small">Masukkan username dan password untuk mengelola data perpustakaan.</p>
    <form method="POST" action="{{ route('login.process') }}">
        @csrf
        <div class="form-row">
            <label>Username</label>
            <input name="username" value="{{ old('username') }}" autofocus required>
        </div>
        <div class="form-row">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-row">
            <label><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label>
        </div>
        <button class="btn" type="submit">Login</button>
    </form>
    <p class="small">Akun awal: admin / password</p>
</div>
@endsection
