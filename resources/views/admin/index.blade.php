@extends('layouts.app')

@section('title', 'Transparansi Dana')

@section('content')

<style>
    .transparency-page {
        max-width: 1150px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .transparency-header {
        margin-bottom: 30px;
    }

    .transparency-header h1 {
        color: #77664f;
        margin-bottom: 8px;
    }

    .transparency-header p {
        color: #8b8275;
    }

    .fund-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 35px;
    }

    .fund-card {
        background: rgba(255,254,250,.45);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border: 1px solid rgba(255,255,255,.6);
        padding: 25px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
        border: 1px solid #eee9e0;
    }

    .fund-card span {
        color: #8b8275;
        font-size: 14px;
    }

    .fund-card h2 {
        margin-top: 12px;
        font-size: 25px;
        color: #77664f;
    }

    .fund-card.balance {
        background: #77664f;
    }

    .fund-card.balance span,
    .fund-card.balance h2 {
        color: white;
    }

    .history-card {
        background: rgba(255,254,250,.45);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border: 1px solid rgba(255,255,255,.6);
        padding: 25px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
        overflow-x: auto;
    }

    .history-card h2 {
        color: #77664f;
        margin-bottom: 20px;
    }

    .fund-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .fund-table th,
    .fund-table td {
        padding: 14px;
        border-bottom: 1px solid #eee9e0;
        text-align: left;
    }

    .fund-table th {
        background: #f8f6f1;
        color: #77664f;
    }

    .empty-history {
        text-align: center;
        padding: 35px;
        color: #8b8275;
    }

    .proof-link {
        color: #77664f;
        font-weight: 600;
        text-decoration: none;
    }

    @media(max-width: 700px) {
        .fund-summary {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="transparency-page">

    <div class="transparency-header">
        <h1>Transparansi Dana LemariKita</h1>
        <p>
            Kami menyediakan informasi penggunaan dana donasi
            agar donatur dapat mengetahui ke mana dana disalurkan.
        </p>
    </div>

    <div class="fund-summary">

        <div class="fund-card">
            <span>Total Dana Masuk</span>
            <h2>Rp {{ number_format($totalIncome, 0, ',', '.') }}</h2>
        </div>

        <div class="fund-card">
            <span>Total Dana Keluar</span>
            <h2>Rp {{ number_format($totalExpense, 0, ',', '.') }}</h2>
        </div>

        <div class="fund-card balance">
            <span>Sisa Saldo Dana</span>
            <h2>Rp {{ number_format($balance, 0, ',', '.') }}</h2>
        </div>

    </div>

    <div class="history-card">

        <h2>Riwayat Penggunaan Dana</h2>

        <table class="fund-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Penggunaan Dana</th>
                    <th>Bencana</th>
                    <th>Jumlah</th>
                    <th>Bukti</th>
                </tr>
            </thead>

            <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td>
                            {{ $expense->expense_date->format('d/m/Y') }}
                        </td>

                        <td>
                            <strong>{{ $expense->title }}</strong>
                            <br>
                            <small>{{ $expense->description }}</small>
                        </td>

                        <td>
                            {{ $expense->disaster->name ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($expense->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($expense->proof_image)
                                <a
                                    href="{{ asset('storage/' . $expense->proof_image) }}"
                                    target="_blank"
                                    class="proof-link"
                                >
                                    Lihat Bukti
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-history">
                            Belum ada catatan pengeluaran dana.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:20px;">
            {{ $expenses->links() }}
        </div>

    </div>

</div>

@endsection
