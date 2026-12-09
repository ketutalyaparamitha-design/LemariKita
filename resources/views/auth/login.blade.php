@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="lk-auth-page">
    <section class="lk-auth-visual">
        <span class="lk-auth-kicker">LEMARIKITA / BERBAGI KEBAIKAN</span>

        <div class="lk-auth-art">
            <div class="lk-auth-orbit orbit-one"></div>
            <div class="lk-auth-orbit orbit-two"></div>
            <div class="lk-auth-art-center">
                <span>LK</span>
            </div>
            <span class="lk-auth-art-caption">A LITTLE HELP<br>MAKES A BIG DIFFERENCE</span>
        </div>

        <div class="lk-auth-visual-copy">
            <span>SELAMAT DATANG KEMBALI</span>
            <h2>Kebaikanmu<br>berarti bagi <em>sesama.</em></h2>
            <p>Masuk kembali dan lanjutkan langkah kecil yang membawa harapan.</p>
        </div>

        <span class="lk-auth-visual-bottom">BERBAGI · PEDULI · MENGUATKAN</span>
    </section>

    <section class="lk-auth-content">
        <div class="lk-auth-form-wrap">
            <div class="lk-auth-form-heading">
                <span class="lk-auth-number">01 / AKUN DONATUR</span>
                <h1>Senang melihatmu<br><em>kembali.</em></h1>
                <p>Masukkan detail akun untuk melanjutkan.</p>
            </div>

            <form class="lk-auth-form" method="POST" action="{{ route('login.store') }}">
                @csrf

                <label>
                    <span>Alamat email</span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </label>

                <label>
                    <span>Password</span>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </label>

                <label class="lk-auth-remember">
                    <input type="checkbox" name="remember">
                    <span>Ingat saya</span>
                </label>

                <button class="lk-auth-submit" type="submit">
                    <span>Masuk ke akun</span>
                    <span>↗</span>
                </button>

                <p class="lk-auth-switch">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar sekarang ↗</a>
                </p>
            </form>
        </div>
    </section>
</div>
@endsection
