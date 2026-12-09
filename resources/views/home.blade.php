@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

<div class="lk-home-new">

    {{-- HERO --}}
    <section class="editorial-hero">
        <div class="editorial-copy">
            <span class="editorial-kicker">
                <span class="kicker-line"></span>
                BERBAGI KEBAIKAN, MULAI DARI KITA
            </span>

            <h1>
                Setiap kepedulian
                <em>membawa harapan.</em>
            </h1>

            <p class="editorial-description">
                Di tengah bencana, uluran tangan kita bisa menjadi awal
                bagi mereka untuk bangkit kembali. Salurkan bantuan dana
                maupun pakaian melalui LemariKita.
            </p>

            <div class="editorial-actions">
                @auth
                    <a href="{{ route('donation.create') }}" class="editorial-button dark">
                        Mulai berdonasi <span>↗</span>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="editorial-button dark">
                        Gabung dan berdonasi <span>↗</span>
                    </a>
                @endauth

                <a href="#bencana" class="editorial-button light">
                    Jelajahi bantuan
                </a>
            </div>

            <div class="editorial-note">
                <span>✳</span>
                Kebaikan kecil dapat berarti besar bagi sesama.
            </div>
        </div>

        <div class="editorial-visual">
            <div class="editorial-image-frame">
                <img
                    src="{{ asset('images/hero-donation.jpg') }}"
                    alt="Ilustrasi kepedulian dan bantuan kemanusiaan"
                    onerror="this.style.display='none'; this.parentElement.classList.add('editorial-image-fallback')"
                >
                <div class="editorial-emblem" aria-hidden="true">
                    <div class="orbit three"></div>
                    <div class="orbit one"></div>
                    <div class="orbit two"></div>
                    <div class="core"><span>LK</span></div>
                    <span class="caption">A LITTLE HELP<br>MAKES A BIG DIFFERENCE</span>
                </div>
                <div class="editorial-image-overlay">
                    <span>LEMARIKITA · BERBAGI HARAPAN</span>
                    <p>Hadir untuk mereka,<br>di saat paling membutuhkan.</p>
                </div>
            </div>

            <div class="editorial-floating">
                <span class="floating-symbol">✳</span>
                <div>
                    <strong>Berbagi kebaikan</strong>
                    <small>Dimulai dari satu langkah</small>
                </div>
            </div>
        </div>
    </section>

    {{-- DISASTER SECTION --}}
    <section id="bencana" class="editorial-disasters">

        <div class="editorial-section-head">
            <div>
                <span class="editorial-kicker">
                    <span class="kicker-line"></span>
                    SALURKAN BANTUAN
                </span>
                <h2>Mereka membutuhkan <em>uluran tangan kita.</em></h2>
                <p>Pilih bencana yang ingin kamu bantu dan jadilah bagian dari harapan mereka.</p>
            </div>
            <span class="editorial-index">01 — KEPEDULIAN</span>
        </div>

        <div class="editorial-disaster-grid">
            @forelse($disasters as $disaster)
                <a href="{{ route('donation.create', ['disaster_id' => $disaster->id]) }}"
                   class="editorial-disaster-card">

                    <div class="editorial-disaster-photo">
                        @if($disaster->image)
                            <img
                                src="{{ asset('storage/'.$disaster->image) }}"
                                alt="{{ $disaster->name }}"
                            >
                        @else
                            <div class="editorial-no-image">LemariKita</div>
                        @endif

                        <span class="editorial-disaster-label">
                            Sedang membutuhkan
                        </span>
                    </div>

                    <div class="editorial-disaster-info">
                        <div class="editorial-disaster-top">
                            <h3>{{ $disaster->name }}</h3>
                            <span>↗</span>
                        </div>

                        <p class="editorial-location">
                            ◇ {{ $disaster->location }}
                        </p>

                        <p class="editorial-disaster-description">
                            {{ $disaster->description }}
                        </p>

                        <span class="editorial-donate-link">
                            Berikan bantuan <span>↗</span>
                        </span>
                    </div>
                </a>
            @empty
                <div class="editorial-empty">
                    <span>✳</span>
                    <h3>Belum ada bencana aktif</h3>
                    <p>
                        Saat ini belum ada data bencana yang membutuhkan bantuan.
                        Silakan kunjungi kembali nanti.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- CLOSING --}}
    <section class="editorial-closing">
        <span>SEBUAH AJAKAN KEBAIKAN</span>
        <h2>
            Kepedulian kita hari ini,<br>
            <em>menjadi harapan mereka esok hari.</em>
        </h2>
        <p>Terima kasih telah menjadi bagian dari kebaikan.</p>
        <div class="closing-decoration">✳</div>
    </section>

</div>

@endsection
