@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .summary-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .summary-heading {
        margin-bottom: 35px;
    }

    .summary-heading .eyebrow {
        color: #77664f;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .summary-heading h1 {
        font-size: 42px;
        color: #39342d;
        margin: 15px 0;
    }

    .summary-heading p {
        color: #8b8275;
        font-size: 17px;
    }

    .section-title {
        font-size: 27px;
        color: #39342d;
        margin: 30px 0 22px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .summary-card {
        background: #f1ede5;
        border-radius: 18px;
        padding: 25px 23px;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .summary-card p {
        color: #8b7964;
        font-size: 16px;
        margin: 0 0 10px;
    }

    .summary-card h2 {
        color: #77664f;
        font-size: 34px;
        font-weight: 750;
        margin: 0;
    }

    .summary-note {
        margin-top: 18px;
        color: #8b8275;
        font-size: 13px;
    }

    .history-section {
        background: rgba(255,254,250,.45);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border: 1px solid #e9e2d7;
        border-radius: 18px;
        padding: 24px;
        margin-top: 25px;
        margin-bottom: 25px;
    }

    .history-section h3 {
        color: #39342d;
        font-size: 20px;
        margin: 0 0 8px;
    }

    .history-description {
        color: #8b8275;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 500px;
    }

    .history-table th {
        color: #6f675b;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        padding: 13px 12px;
        border-bottom: 1px solid #e9e2d7;
        white-space: nowrap;
    }

    .history-table td {
        color: #51483d;
        font-size: 14px;
        padding: 15px 12px;
        border-bottom: 1px solid #f1ede5;
    }

    .history-table tr:last-child td {
        border-bottom: none;
    }

    .status-label {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #f1ede5;
        color: #8b7964;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .empty-row {
        text-align: center;
        color: #8b8275 !important;
        padding: 25px !important;
    }

    .history-pagination {
        margin-top: 18px;
    }

    .history-divider {
        border: none;
        border-top: 1px solid #e9e2d7;
        margin: 28px 0;
    }

    @media (max-width: 768px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .summary-heading h1 {
            font-size: 32px;
        }
    }

    @media (max-width: 480px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }

        .history-section {
            padding: 15px;
        }
    }
</style>

<div class="summary-page">

    {{-- JUDUL DASHBOARD --}}
    <div class="summary-heading">
        <span class="eyebrow">PANEL ADMINISTRATOR</span>
        <h1>Dashboard</h1>
        <p>Pantau ringkasan seluruh donasi LemariKita.</p>
    </div>

    {{-- RINGKASAN DONASI --}}
    <h2 class="section-title">Ringkasan Donasi</h2>

    <div class="summary-grid">

        <div class="summary-card">
            <p>Total uang terkumpul</p>
            <h2>Rp {{ number_format($stats['total_amount'], 0, ',', '.') }}</h2>
        </div>

        <div class="summary-card">
            <p>Donasi dana terverifikasi</p>
            <h2>{{ $stats['money_count'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Donasi pakaian terverifikasi</p>
            <h2>{{ $stats['clothing_count'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Menunggu verifikasi</p>
            <h2>{{ $stats['pending'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Donasi selesai</p>
            <h2>{{ $stats['completed'] }}</h2>
        </div>

        <div class="summary-card">
            <p>Total seluruh pengajuan</p>
            <h2>{{ $stats['total'] }}</h2>
        </div>

    </div>

    <p class="summary-note">
        Total uang terkumpul hanya menghitung donasi dana
        dengan status diverifikasi atau selesai.
    </p>

    {{-- RIWAYAT DONASI --}}
    <h2 class="section-title">Riwayat Donasi</h2>

    <div class="history-section">

        {{-- TABEL DONASI DANA --}}
        <h3>Donasi Dana</h3>
        <p class="history-description">
            Daftar seluruh pengajuan donasi uang.
        </p>

        <div class="table-wrapper">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Donatur</th>
                        <th>Nominal</th>
                        <th>Bank</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($moneyDonations as $donation)
                        <tr>
                            <td>{{ $donation->user->name ?? '-' }}</td>

                            <td>
                                Rp {{ number_format($donation->amount ?? 0, 0, ',', '.') }}
                            </td>

                            <td>{{ $donation->bank_name ?? '-' }}</td>

                            <td>
                                <span class="status-label">
                                    {{ ucfirst($donation->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-row">
                                Belum ada pengajuan donasi dana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="history-pagination">
            {{ $moneyDonations->links() }}
        </div>

        <hr class="history-divider">

        {{-- TABEL DONASI PAKAIAN --}}
        <h3>Donasi Pakaian</h3>
        <p class="history-description">
            Daftar seluruh pengajuan donasi pakaian.
        </p>

        <div class="table-wrapper">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Donatur</th>
                        <th>Jenis Pakaian</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($clothingDonations as $donation)
                        <tr>
                            <td>{{ $donation->user->name ?? '-' }}</td>

                            <td>{{ $donation->clothing_type ?? '-' }}</td>

                            <td>{{ $donation->quantity ?? 0 }} pcs</td>

                            <td>
                                <span class="status-label">
                                    {{ ucfirst($donation->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-row">
                                Belum ada pengajuan donasi pakaian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="history-pagination">
            {{ $clothingDonations->links() }}
        </div>

    </div>

</div>

@endsection
