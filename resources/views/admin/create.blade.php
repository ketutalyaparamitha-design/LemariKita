@extends('layouts.app')

@section('title', 'Catat Pengeluaran Dana')

@section('content')

<style>
    .expense-container {
        max-width: 850px;
        margin: 30px auto;
    }

    .expense-card {
        background: rgba(255,254,250,.45);
        backdrop-filter: blur(18px) saturate(150%);
        -webkit-backdrop-filter: blur(18px) saturate(150%);
        border: 1px solid rgba(255,255,255,.6);
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0,0,0,.06);
    }

    .expense-card h2 {
        color: #77664f;
        margin-bottom: 8px;
    }

    .expense-description {
        color: #8b8275;
        margin-bottom: 25px;
    }

    .expense-form label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .expense-form input,
    .expense-form textarea,
    .expense-form select {
        width: 100%;
        padding: 12px;
        border: 1px solid #e7dfd3;
        border-radius: 8px;
        margin-bottom: 18px;
        box-sizing: border-box;
    }

    .expense-form textarea {
        min-height: 110px;
        resize: vertical;
    }

    .expense-submit {
        background: #77664f;
        color: white;
        border: none;
        padding: 13px 22px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .expense-submit:hover {
        background: #39352f;
    }

    .expense-error {
        color: #8b3e35;
        font-size: 13px;
        margin-top: -12px;
        margin-bottom: 15px;
    }
</style>

<div class="expense-container">
    <div class="expense-card">

        <h2>Catat Pengeluaran Dana</h2>

        <p class="expense-description">
            Masukkan informasi penggunaan dana donasi agar dapat dilihat oleh donatur.
        </p>

        @if(session('success'))
            <div style="background:#edf3e9;color:#466047;padding:12px;border-radius:8px;margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#f8e9e5;color:#8b3e35;padding:12px;border-radius:8px;margin-bottom:20px;">
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form
            action="{{ route('admin.fund-expenses.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="expense-form"
        >
            @csrf

            <label>Nama Pengeluaran</label>
            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                placeholder="Contoh: Pembelian bahan makanan"
                required
            >
            @error('title')
                <div class="expense-error">{{ $message }}</div>
            @enderror

            <label>Jumlah Pengeluaran (Rp)</label>
            <input
                type="number"
                name="amount"
                value="{{ old('amount') }}"
                min="1"
                placeholder="Contoh: 500000"
                required
            >
            @error('amount')
                <div class="expense-error">{{ $message }}</div>
            @enderror

            <label>Tanggal Pengeluaran</label>
            <input
                type="date"
                name="expense_date"
                value="{{ old('expense_date') }}"
                required
            >
            @error('expense_date')
                <div class="expense-error">{{ $message }}</div>
            @enderror

            <label>Bencana Terkait</label>
            <select name="disaster_id">
                <option value="">Tidak terkait bencana tertentu</option>
                @foreach($disasters as $disaster)
                    <option
                        value="{{ $disaster->id }}"
                        {{ old('disaster_id') == $disaster->id ? 'selected' : '' }}
                    >
                        {{ $disaster->name }}
                    </option>
                @endforeach
            </select>

            <label>Keterangan Penggunaan Dana</label>
            <textarea
                name="description"
                placeholder="Jelaskan dana digunakan untuk apa..."
                required
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="expense-error">{{ $message }}</div>
            @enderror

            <label>Bukti Pengeluaran (Opsional)</label>
            <input
                type="file"
                name="proof_image"
                accept="image/*"
            >
            @error('proof_image')
                <div class="expense-error">{{ $message }}</div>
            @enderror

            <button type="submit" class="expense-submit">
                Simpan Pengeluaran
            </button>

        </form>
    </div>
</div>

@endsection
