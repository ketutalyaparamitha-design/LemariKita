@extends('layouts.app')
@section('title', 'Dashboard Donatur')

@section('content')
<style>
    .donor-page {
        max-width: 1180px;
        margin: 38px auto 70px;
        color: #37342f;
    }
    .donor-heading {
        padding: 42px 46px;
        margin-bottom: 30px;
        background: #eee9df;
        border-radius: 22px;
    }
    .donor-kicker {
        color: #8b7964;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
    }
    .donor-heading h1 {
        margin: 17px 0 10px;
        color: #302c27;
        font-family: Georgia, serif;
        font-size: clamp(34px, 5vw, 54px);
        font-weight: 400;
        letter-spacing: -1.5px;
    }
    .donor-heading p {
        color: #777064;
        margin: 0 0 24px;
        line-height: 1.8;
    }
    .donor-page .btn.primary {
        display: inline-flex;
        align-items: center;
        padding: 13px 22px;
        border: 0;
        border-radius: 30px;
        background: #39352f;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }
    .donor-page .btn.primary:hover {
        background: #81715e;
        transform: translateY(-2px);
    }
    .donor-transparency {
        padding: 30px;
        margin-bottom: 38px;
        background: #f7f4ee;
        border: 1px solid #e8e1d5;
        border-radius: 20px;
    }
    .donor-transparency h2,
    .donor-history h2 {
        margin: 0 0 9px;
        color: #39342d;
        font-family: Georgia, serif;
        font-size: 27px;
        font-weight: 400;
    }
    .donor-description {
        color: #827b70;
        font-size: 14px;
        line-height: 1.7;
    }
    .donor-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin: 24px 0;
    }
    .donor-stat {
        padding: 22px;
        background: rgba(255,254,250,.45);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border: 1px solid #eee9df;
        border-radius: 15px;
    }
    .donor-stat p {
        margin: 0 0 12px;
        color: #898174;
        font-size: 12px;
    }
    .donor-stat h3 {
        margin: 0;
        color: #39352f;
        font-family: Georgia, serif;
        font-size: 23px;
        font-weight: 400;
        overflow-wrap: anywhere;
    }
    .donor-transparency-link {
        display: inline-block;
        padding: 12px 19px;
        border-radius: 30px;
        background: #39352f;
        color: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }
    .donor-transparency-link:hover {
        background: #81715e;
    }
    .donor-history {
        margin-top: 38px;
    }
    .donor-history-heading {
        margin-bottom: 18px;
    }
    .donor-table-wrap {
        overflow-x: auto;
        padding: 8px 22px;
        background: rgba(255,254,250,.45);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border: 1px solid #e9e3d9;
        border-radius: 18px;
    }
    .donor-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
    }
    .donor-table th {
        padding: 17px 13px;
        color: #918778;
        border-bottom: 1px solid #e9e3d9;
        text-align: left;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .donor-table td {
        padding: 18px 13px;
        color: #514b42;
        border-bottom: 1px solid #f0ece5;
        font-size: 13px;
        vertical-align: middle;
    }
    .donor-table tr:last-child td {
        border-bottom: 0;
    }
    .donor-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #eee9df;
        color: #71634f;
        font-size: 11px;
        font-weight: 600;
    }
    .donor-table a:not(.btn) {
        color: #75634d;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 3px;
    }
    .donor-table .hint {
        color: #999083;
        font-size: 11px;
    }
    .donor-table input[type="file"] {
        max-width: 190px;
        margin-bottom: 9px;
        color: #777064;
        font-size: 11px;
    }
    .donor-table .btn.primary {
        padding: 9px 13px;
        font-size: 11px;
    }
    @media(max-width:700px) {
        .donor-heading { padding: 30px 23px; }
        .donor-transparency { padding: 22px; }
        .donor-stats { grid-template-columns: 1fr; }
    }
</style>

<div class="donor-page">
    <section class="donor-heading">
        <span class="donor-kicker">Area Donatur</span>
        <h1>Halo, {{ auth()->user()->name }} 👋</h1>
        <p>Terima kasih sudah menjadi bagian dari kebaikan.</p>
        <a class="btn primary" href="{{ route('donation.create') }}">+ Buat donasi</a>
    </section>

    <section class="donor-transparency">
        <h2>Transparansi Dana Bantuan</h2>
        <p class="donor-description">
            Pantau pemasukan dan penggunaan dana donasi secara terbuka.
        </p>

        <div class="donor-stats">
            <div class="donor-stat">
                <p>Total Dana Masuk</p>
                <h3>Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
            </div>
            <div class="donor-stat">
                <p>Total Dana Keluar</p>
                <h3>Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
            </div>
            <div class="donor-stat">
                <p>Sisa Saldo Dana</p>
                <h3>Rp {{ number_format($balance, 0, ',', '.') }}</h3>
            </div>
        </div>

        <a href="{{ route('fund-transparency.index') }}" class="donor-transparency-link">
            Lihat Rincian Transparansi Dana
        </a>
    </section>

    <section class="donor-history">
        <div class="donor-history-heading">
            <span class="donor-kicker">Aktivitas</span>
            <h2>Riwayat Donasi</h2>
            <p class="donor-description">Lihat pengajuan dan kelengkapan bukti donasimu.</p>
        </div>

        <div class="donor-table-wrap">
            <table class="donor-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Bencana</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Bukti donasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations as $donation)
                    <tr>
                        <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                        <td>{{ $donation->disaster->name ?? '-' }}</td>
                        <td>{{ ucfirst($donation->donation_type) }}</td>
                        <td><span class="donor-status">{{ ucfirst($donation->status) }}</span></td>
                        <td>
                            @if($donation->donation_type === 'dana')
                                @if($donation->transfer_proof)
                                    <a href="{{ asset('storage/' . $donation->transfer_proof) }}" target="_blank">Lihat bukti transfer</a>
                                    <p class="hint">Bukti transfer sudah diunggah.</p>
                                @else
                                    <form method="POST" action="{{ route('donation.transfer-proof', $donation->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="file" name="transfer_proof" accept="image/*" required>
                                        <button class="btn primary" type="submit">Unggah bukti transfer</button>
                                    </form>
                                @endif
                            @elseif($donation->donation_type === 'pakaian')
                                @if($donation->receipt_image)
                                    <a href="{{ asset('storage/' . $donation->receipt_image) }}" target="_blank">Lihat foto resi</a>
                                    <p class="hint">Resi sudah diunggah.</p>
                                @else
                                    <form method="POST" action="{{ route('donation.receipt', $donation->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="file" name="receipt_image" accept="image/*" required>
                                        <button class="btn primary" type="submit">Unggah resi</button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">Kamu belum memiliki donasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
