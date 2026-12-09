@extends('layouts.app')

@section('title', 'Transparansi Dana')

@section('content')
<style>
    .fund-transparency-page {
        max-width: 1160px;
        margin: 38px auto 70px;
        color: #39352f;
    }

    .fund-hero {
        padding: 42px;
        margin-bottom: 28px;
        background: #eee9df;
        border-radius: 22px;
    }

    .fund-kicker {
        color: #8b7964;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .fund-hero h1 {
        margin: 16px 0 12px;
        color: #302c27;
        font-family: Georgia, serif;
        font-size: clamp(34px, 5vw, 49px);
        font-weight: 400;
    }

    .fund-hero p {
        max-width: 650px;
        margin: 0;
        color: #777064;
        font-size: 14px;
        line-height: 1.8;
    }

    .fund-back {
        display: inline-block;
        margin-top: 23px;
        padding: 11px 19px;
        color: #fff;
        background: #39352f;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .fund-back:hover {
        background: #81715e;
    }

    .fund-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 30px;
    }

    .fund-summary-card {
        padding: 25px;
        background: rgba(255,254,250,.45);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border: 1px solid #e9e3d9;
        border-radius: 18px;
    }

    .fund-summary-card p {
        margin: 0 0 13px;
        color: #898174;
        font-size: 12px;
    }

    .fund-summary-card h2 {
        margin: 0;
        color: #39352f;
        font-family: Georgia, serif;
        font-size: clamp(20px, 2.5vw, 27px);
        font-weight: 400;
        overflow-wrap: anywhere;
    }

    .fund-summary-card.balance {
        background: #f5f1e9;
        border-color: #e8e1d5;
    }

    .fund-expenses-panel {
        padding: 29px;
        background: rgba(255,254,250,.45);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border: 1px solid #e9e3d9;
        border-radius: 19px;
    }

    .fund-section-heading {
        margin-bottom: 22px;
    }

    .fund-section-heading h2 {
        margin: 0 0 8px;
        color: #39342d;
        font-family: Georgia, serif;
        font-size: 27px;
        font-weight: 400;
    }

    .fund-section-heading p {
        margin: 0;
        color: #898174;
        font-size: 13px;
        line-height: 1.7;
    }

    .fund-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .fund-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .fund-table th {
        padding: 15px 12px;
        color: #918778;
        border-bottom: 1px solid #e9e3d9;
        text-align: left;
        font-size: 10px;
        letter-spacing: 1px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .fund-table td {
        padding: 17px 12px;
        color: #514b42;
        border-bottom: 1px solid #f0ece5;
        font-size: 12px;
        line-height: 1.7;
        vertical-align: middle;
    }

    .fund-table tr:last-child td {
        border-bottom: 0;
    }

    .fund-expense-amount {
        color: #8b604a;
        font-weight: 700;
        white-space: nowrap;
    }

    .fund-proof-link {
        color: #75634d;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 3px;
        white-space: nowrap;
    }

    .fund-empty {
        padding: 28px !important;
        color: #999083 !important;
        text-align: center;
    }

    .fund-pagination {
        margin-top: 22px;
    }

    @media(max-width: 750px) {
        .fund-hero {
            padding: 30px 23px;
        }

        .fund-summary-grid {
            grid-template-columns: 1fr;
        }

        .fund-expenses-panel {
            padding: 20px;
        }
    }
</style>

<div class="fund-transparency-page">

    <header class="fund-hero">
        <span class="fund-kicker">Laporan Terbuka</span>

        <h1>Transparansi Dana Bantuan</h1>

        <p>
            Setiap donasi memiliki arti. Melalui halaman ini,
            kamu dapat melihat dana yang terkumpul, dana yang
            digunakan, serta sisa saldo bantuan secara terbuka.
        </p>

        <a href="{{ route('dashboard') }}" class="fund-back">
            Kembali ke Dashboard
        </a>
    </header>

    <section class="fund-summary-grid">
        <div class="fund-summary-card">
            <p>Total Dana Masuk</p>
            <h2>Rp {{ number_format($totalIncome, 0, ',', '.') }}</h2>
        </div>

        <div class="fund-summary-card">
            <p>Total Dana Keluar</p>
            <h2>Rp {{ number_format($totalExpense, 0, ',', '.') }}</h2>
        </div>

        <div class="fund-summary-card balance">
            <p>Sisa Saldo Dana</p>
            <h2>Rp {{ number_format($balance, 0, ',', '.') }}</h2>
        </div>
    </section>

    <section class="fund-expenses-panel">
        <div class="fund-section-heading">
            <span class="fund-kicker">Penggunaan Dana</span>
            <h2>Rincian Pengeluaran</h2>
            <p>
                Berikut catatan penggunaan dana bantuan yang telah dimasukkan oleh admin.
            </p>
        </div>

        <div class="fund-table-wrapper">
            <table class="fund-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Bencana</th>
                        <th>Pengeluaran</th>
                        <th>Deskripsi</th>
                        <th>Nominal</th>
                        <th>Bukti</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expenses as $expense)
                    <tr>
                        <td>
                            {{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}
                        </td>

                        <td>{{ $expense->disaster->name ?? '-' }}</td>

                        <td>{{ $expense->title }}</td>

                        <td>{{ $expense->description ?: '-' }}</td>

                        <td class="fund-expense-amount">
                            Rp {{ number_format($expense->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($expense->proof_image)
                                <a class="fund-proof-link"
                                   href="{{ asset('storage/' . $expense->proof_image) }}"
                                   target="_blank">
                                    Lihat bukti
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="fund-empty">
                            Belum ada catatan pengeluaran dana.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="fund-pagination">
            {{ $expenses->links() }}
        </div>
    </section>
</div>
@endsection
