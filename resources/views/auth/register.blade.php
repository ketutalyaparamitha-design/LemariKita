@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="lk-auth-page">
    <section class="lk-auth-visual">
        <span class="lk-auth-kicker">LEMARIKITA / MULAI BERBAGI</span>

        <div class="lk-auth-art">
            <div class="lk-auth-orbit orbit-one"></div>
            <div class="lk-auth-orbit orbit-two"></div>
            <div class="lk-auth-art-center">
                <span>LK</span>
            </div>
            <span class="lk-auth-art-caption">TOGETHER WE<br>CAN MAKE IT BETTER</span>
        </div>

        <div class="lk-auth-visual-copy">
            <span>SETIAP BANTUAN BERARTI</span>
            <h2>Mulai langkah<br>kecil, hadirkan <em>harapan.</em></h2>
            <p>Bergabunglah bersama LemariKita untuk membantu sesama saat bencana.</p>
        </div>

        <span class="lk-auth-visual-bottom">BERBAGI · PEDULI · MENGUATKAN</span>
    </section>

    <section class="lk-auth-content">
        <div class="lk-auth-form-wrap">
            <div class="lk-auth-form-heading">
                <span class="lk-auth-number">01 / BUAT AKUN</span>
                <h1>Jadi bagian dari<br><em>kebaikan.</em></h1>
                <p>Lengkapi informasi berikut untuk membuat akun donatur.</p>
            </div>

            <form class="lk-auth-form" method="POST" action="{{ route('register.store') }}">
                @csrf

                <label>
                    <span>Nama lengkap</span>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap kamu" required>
                </label>

                <label>
                    <span>Alamat email</span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                </label>

                <label>
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required minlength="8">
                </label>

                <label>
                    <span>Konfirmasi password</span>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" required minlength="8">
                </label>

                <button class="lk-auth-submit" type="submit">
                    <span>Buat akun donatur</span>
                    <span>↗</span>
                </button>

                <p class="lk-auth-switch">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk di sini ↗</a>
                </p>
            </form>
        </div>
    </section>
</div>
@endsection
