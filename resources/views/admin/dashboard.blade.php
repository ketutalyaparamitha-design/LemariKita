@extends('layouts.app')

@section('title', 'Pengelolaan Admin')

@section('content')
<style>
.admin-page {
    max-width: 1380px;
    margin: 42px auto 90px;
    padding: 0 28px;
    color: #38362f;
}
.admin-hero {
    position: relative;
    overflow: hidden;
    padding: 65px 60px;
    margin-bottom: 30px;
    color: #f8f5ef;
    background: #38362f;
    border-radius: 4px 70px 4px 70px;
}
.admin-hero:after {
    content: "";
    position: absolute;
    width: 350px;
    height: 350px;
    right: -90px;
    top: -160px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 50%;
    box-shadow: 0 0 0 35px rgba(255,255,255,.035),
                0 0 0 75px rgba(255,255,255,.025);
}
.admin-eyebrow {
    color: #c7b69e;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 4px;
    text-transform: uppercase;
}
.admin-hero h1 {
    position: relative;
    z-index: 1;
    max-width: 650px;
    margin: 20px 0 14px;
    color: #fffaf2;
    font-family: Georgia,serif;
    font-size: clamp(38px,5vw,58px);
    font-weight: 400;
    line-height: 1.12;
}
.admin-hero p {
    position: relative;
    z-index: 1;
    max-width: 550px;
    margin: 0;
    color: #c9c2b6;
    font-size: 14px;
    line-height: 1.9;
}
.admin-shortcuts {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin: 28px 0 48px;
}
.admin-shortcuts a {
    padding: 13px 20px;
    color: #51483d;
    background: #eee8dd;
    border: 1px solid #e0d7c9;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s;
}
.admin-shortcuts a:hover {
    color: white;
    background: #39352f;
    transform: translateY(-2px);
}
.admin-section-label {
    margin: 45px 0 18px;
    color: #a18b6e;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
}
.admin-section-title {
    margin: 0 0 25px;
    color: #39342d;
    font-family: Georgia,serif;
    font-size: 34px;
    font-weight: 400;
}
.admin-stats {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 14px;
    margin-bottom: 40px;
}
.admin-stat {
    padding: 25px 23px;
    background: #f1ede5;
    border-bottom: 2px solid #b49d7d;
}
.admin-stat span {
    display: block;
    margin-bottom: 13px;
    color: #817666;
    font-size: 11px;
}
.admin-stat strong {
    color: #39352f;
    font-family: Georgia,serif;
    font-size: 27px;
    font-weight: 400;
}
.admin-panel {
    padding: 34px;
    margin-bottom: 30px;
    background: #fffefa;
    border: 1px solid #e9e2d7;
    border-radius: 4px 34px 4px 34px;
    box-shadow: 0 9px 28px rgba(57,48,35,.045);
}
.admin-panel-heading {
    padding-bottom: 20px;
    margin-bottom: 25px;
    border-bottom: 1px solid #eee9e0;
}
.admin-panel-heading h2 {
    margin: 0 0 8px;
    color: #39342d;
    font-family: Georgia,serif;
    font-size: 29px;
    font-weight: 400;
}
.admin-panel-heading p {
    margin: 0;
    color: #8b8275;
    font-size: 13px;
    line-height: 1.8;
}
.admin-form-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 20px;
}
.admin-form-grid label {
    display: flex;
    flex-direction: column;
    gap: 9px;
    color: #5f574c;
    font-size: 12px;
    font-weight: 700;
}
.admin-form-grid input,
.admin-form-grid textarea,
.admin-form-grid select,
.admin-status-form select {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 14px;
    color: #39352f;
    background: #f8f6f1;
    border: 1px solid #e7dfd3;
    border-radius: 10px;
    font-family: inherit;
    font-size: 13px;
}
.admin-form-grid textarea {
    min-height: 110px;
    resize: vertical;
}
.admin-form-wide {
    grid-column: 1/-1;
}
.admin-button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 13px 22px;
    color: white;
    background: #39352f;
    border: 0;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}
.admin-button:hover {
    color: white;
    background: #77664f;
    transform: translateY(-2px);
}
.admin-button-light {
    color: #51483d;
    background: #eee8dd;
    border: 1px solid #ded4c5;
}
.admin-button-light:hover {
    color: white;
    background: #77664f;
}
.admin-table-wrap {
    width: 100%;
    overflow-x: auto;
}
.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}
.admin-table th {
    padding: 15px 13px;
    color: #8a7c69;
    background: #f5f1e9;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-align: left;
    text-transform: uppercase;
}
.admin-table td {
    padding: 17px 13px;
    color: #5d574e;
    border-bottom: 1px solid #eee9e0;
    font-size: 12px;
    vertical-align: middle;
}
.admin-table tr:last-child td {
    border-bottom: 0;
}
.admin-muted {
    color: #968d80;
    font-size: 11px;
}
.admin-status-form {
    display: flex;
    align-items: center;
    gap: 7px;
    min-width: 220px;
}
.admin-status-form select {
    min-width: 130px;
    padding: 9px;
}
.admin-status-form button {
    padding: 10px 13px;
    color: white;
    background: #39352f;
    border: 0;
    border-radius: 20px;
    font-size: 10px;
    cursor: pointer;
}
.admin-link {
    color: #806b50;
    font-weight: 700;
    text-decoration: underline;
    text-underline-offset: 3px;
}
.admin-disaster-list {
    display: grid;
    gap: 12px;
}
.admin-disaster-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
    padding: 19px 20px;
    background: #f8f6f1;
    border-left: 3px solid #b49d7d;
}
.admin-disaster-item h3 {
    margin: 0 0 6px;
    color: #39352f;
    font-family: Georgia,serif;
    font-size: 20px;
    font-weight: 400;
}
.admin-disaster-item p {
    margin: 0;
    color: #8b8275;
    font-size: 12px;
}
.admin-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}
.admin-empty {
    padding: 30px;
    color: #999083;
    text-align: center;
    font-size: 13px;
}
.admin-flash {
    padding: 14px 18px;
    margin-bottom: 20px;
    color: #466047;
    background: #edf3e9;
    border-left: 3px solid #78916f;
    font-size: 13px;
}
.admin-error {
    padding: 14px 18px;
    margin-bottom: 20px;
    color: #8b3e35;
    background: #f8e9e5;
    font-size: 13px;
}
@media(max-width:850px) {
    .admin-stats {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}
@media(max-width:600px) {
    .admin-page {
        padding: 0 15px;
        margin-top: 25px;
    }
    .admin-hero {
        padding: 42px 26px;
        border-radius: 4px 38px 4px 38px;
    }
    .admin-panel {
        padding: 23px 17px;
    }
    .admin-form-grid {
        grid-template-columns: 1fr;
    }
    .admin-form-wide {
        grid-column: auto;
    }
    .admin-stats {
        gap: 9px;
    }
    .admin-stat {
        padding: 18px 13px;
    }
    .admin-stat strong {
        font-size: 21px;
    }
    .admin-section-title {
        font-size: 28px;
    }
}
</style>

<div class="admin-page">

    @if(session('success'))
        <div class="admin-flash">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="admin-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="admin-hero">
        <span class="admin-eyebrow">LEMARI KITA · ADMINISTRATION</span>
        <h1>Ruang Pengelolaan Donasi.</h1>
        <p>Kelola bantuan, pantau pengajuan donasi, dan pastikan setiap bantuan tersalurkan dengan baik kepada masyarakat yang membutuhkan.</p>
    </section>

    <nav class="admin-shortcuts">
        <a href="#ringkasan">Ringkasan</a>
        <a href="#bencana">Kelola Bencana</a>
        <a href="#donasi-dana">Donasi Dana</a>
        <a href="#donasi-pakaian">Donasi Pakaian</a>
        <a href="{{ route('fund-transparency.index') }}">Transparansi Dana ↗</a>
        <a href="{{ route('admin.fund-expenses.create') }}">Catat Pengeluaran ↗</a>
    </nav>

    <div id="ringkasan">
        <div class="admin-section-label">01 / Overview</div>
        <h2 class="admin-section-title">Ringkasan Aktivitas</h2>

        <div class="admin-stats">
            <div class="admin-stat">
                <span>Total dana terverifikasi</span>
                <strong>Rp {{ number_format((float) $stats['total_amount'], 0, ',', '.') }}</strong>
            </div>
            <div class="admin-stat">
                <span>Donasi dana terverifikasi</span>
                <strong>{{ $stats['money_count'] }}</strong>
            </div>
            <div class="admin-stat">
                <span>Donasi pakaian terverifikasi</span>
                <strong>{{ $stats['clothing_count'] }}</strong>
            </div>
            <div class="admin-stat">
                <span>Menunggu pemeriksaan</span>
                <strong>{{ $stats['pending'] }}</strong>
            </div>
        </div>

        <div class="admin-stats">
            <div class="admin-stat">
                <span>Donasi selesai</span>
                <strong>{{ $stats['completed'] }}</strong>
            </div>
            <div class="admin-stat">
                <span>Total pengajuan</span>
                <strong>{{ $stats['total'] }}</strong>
            </div>
            <div class="admin-stat">
                <span>Jumlah data bencana</span>
                <strong>{{ $disasters->count() }}</strong>
            </div>
        </div>
    </div>

    <div id="bencana">
        <div class="admin-section-label">02 / Disaster Management</div>
        <h2 class="admin-section-title">Pengelolaan Bencana</h2>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <h2>Tambahkan Bencana</h2>
                <p>Masukkan informasi bencana baru agar dapat ditampilkan pada halaman beranda.</p>
            </div>

            <form action="{{ route('admin.disasters.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="admin-form-grid">
                    <label>
                        Nama bencana
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </label>
                    <label>
                        Lokasi
                        <input type="text" name="location" value="{{ old('location') }}" required>
                    </label>
                    <label class="admin-form-wide">
                        Deskripsi
                        <textarea name="description">{{ old('description') }}</textarea>
                    </label>
                    <label class="admin-form-wide">
                        Foto bencana
                        <input type="file" name="image" accept="image/*">
                    </label>
                    <div class="admin-form-wide">
                        <button class="admin-button" type="submit">Simpan Data Bencana</button>
                    </div>
                </div>
            </form>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <h2>Daftar Bencana</h2>
                <p>Arsipkan bencana yang telah selesai atau aktifkan kembali jika diperlukan.</p>
            </div>

            @if($disasters->isEmpty())
                <div class="admin-empty">Belum ada data bencana.</div>
            @else
                <div class="admin-disaster-list">
                    @foreach($disasters as $disaster)
                        <div class="admin-disaster-item">
                            <div>
                                <h3>{{ $disaster->name }}</h3>
                                <p>{{ $disaster->location }}</p>
                                <p>Status: <strong>{{ $disaster->status ?? 'aktif' }}</strong></p>
                            </div>
                            <div class="admin-actions">
                                @if($disaster->status === 'diarsipkan')
                                    <form action="{{ route('admin.disasters.restore', $disaster) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="admin-button" type="submit">Aktifkan Kembali</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.disasters.archive', $disaster) }}" method="POST" onsubmit="return confirm('Arsipkan bencana ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="admin-button admin-button-light" type="submit">Arsipkan</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <div id="donasi-dana">
        <div class="admin-section-label">03 / Financial Donations</div>
        <h2 class="admin-section-title">Pengajuan Donasi Dana</h2>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <h2>Daftar Donasi Dana</h2>
                <p>Periksa informasi donatur dan bukti transfer, kemudian perbarui status pengajuan.</p>
            </div>

            @if($moneyDonations->isEmpty())
                <div class="admin-empty">Belum ada pengajuan donasi dana.</div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Donatur</th>
                                <th>Bencana</th>
                                <th>Jumlah</th>
                                <th>Bank</th>
                                <th>Bukti Transfer</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($moneyDonations as $donation)
                                <tr>
                                    <td>
                                        <strong>{{ $donation->user->name ?? 'Pengguna' }}</strong>
                                        <div class="admin-muted">{{ $donation->created_at?->format('d/m/Y') }}</div>
                                    </td>
                                    <td>{{ $donation->disaster->name ?? '-' }}</td>
                                    <td>Rp {{ number_format((float) $donation->amount, 0, ',', '.') }}</td>
                                    <td>{{ $donation->bank_name ?? '-' }}</td>
                                    <td>
                                        @if($donation->transfer_proof)
                                            <a class="admin-link" href="{{ asset('storage/' . $donation->transfer_proof) }}" target="_blank" rel="noopener">Lihat bukti ↗</a>
                                        @else
                                            <span class="admin-muted">Belum diunggah</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form class="admin-status-form" action="{{ route('admin.donations.update', $donation) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status">
                                                @foreach(['menunggu','diverifikasi','diproses','selesai','ditolak'] as $status)
                                                    <option value="{{ $status }}" @selected($donation->status === $status)>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top:20px">{{ $moneyDonations->links() }}</div>
            @endif
        </section>
    </div>

    <div id="donasi-pakaian">
        <div class="admin-section-label">04 / Clothing Donations</div>
        <h2 class="admin-section-title">Pengajuan Donasi Pakaian</h2>

        <section class="admin-panel">
            <div class="admin-panel-heading">
                <h2>Daftar Donasi Pakaian</h2>
                <p>Periksa detail pakaian dan bukti pengiriman dari donatur.</p>
            </div>

            @if($clothingDonations->isEmpty())
                <div class="admin-empty">Belum ada pengajuan donasi pakaian.</div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Donatur</th>
                                <th>Bencana</th>
                                <th>Jenis pakaian</th>
                                <th>Jumlah</th>
                                <th>Penerima</th>
                                <th>Bukti resi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($clothingDonations as $donation)
                                <tr>
                                    <td>
                                        <strong>{{ $donation->user->name ?? 'Pengguna' }}</strong>
                                        <div class="admin-muted">{{ $donation->created_at?->format('d/m/Y') }}</div>
                                    </td>
                                    <td>{{ $donation->disaster->name ?? '-' }}</td>
                                    <td>{{ $donation->clothing_type ?? '-' }}</td>
                                    <td>{{ $donation->quantity ?? '-' }}</td>
                                    <td>{{ $donation->recipient_name ?? '-' }}</td>
                                    <td>
                                        @if($donation->receipt_image)
                                            <a class="admin-link" href="{{ asset('storage/' . $donation->receipt_image) }}" target="_blank" rel="noopener">Lihat resi ↗</a>
                                        @else
                                            <span class="admin-muted">Belum diunggah</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form class="admin-status-form" action="{{ route('admin.donations.update', $donation) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status">
                                                @foreach(['menunggu','diverifikasi','diproses','selesai','ditolak'] as $status)
                                                    <option value="{{ $status }}" @selected($donation->status === $status)>{{ ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top:20px">{{ $clothingDonations->links() }}</div>
            @endif
        </section>
    </div>

    <div style="padding:25px 0 5px;color:#8b8275;font-size:11px;letter-spacing:1px">
        LEMARIKITA · PANEL ADMINISTRATOR
    </div>
</div>
@endsection
