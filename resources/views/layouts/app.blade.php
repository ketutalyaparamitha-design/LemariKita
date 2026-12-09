<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#eee8df">

    <title>@yield('title', 'LemariKita') &middot; LemariKita</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/lemarikita.css') }}">
    <script defer src="{{ asset('js/lemarikita.js') }}"></script>
</head>

<body class="lk-body">

<header class="topbar lk-header">
    <a class="brand lk-brand" href="{{ route('home') }}">
        <span class="brand-mark lk-brand-mark">L</span>
        <span class="lk-brand-name">LemariKita</span>
    </a>

    <nav class="lk-nav">
        <a href="{{ route('home') }}">Beranda</a>

        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="inline-form">
                @csrf
                <button class="link-button" type="submit">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a class="nav-cta" href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
</header>

<main class="container lk-main">

    @if(session('success'))
        <div class="alert success" role="status">
            <span class="alert-symbol">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert error" role="alert">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

<footer class="footer lk-footer">
    <a href="{{ route('home') }}" class="lk-footer-brand">LemariKita<span>.</span></a>
    <span class="lk-footer-message">Berbagi kebaikan, menguatkan sesama.</span>
    <span class="lk-footer-copy">&copy; {{ date('Y') }} LemariKita</span>
</footer>

</body>
</html>
