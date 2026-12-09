@extends('layouts.app')

@section('title', 'Catat Pengeluaran Dana')

@section('content')

<style>
    .expense-page { max-width: 850px; margin: 30px auto; }
    .expense-heading { margin-bottom: 25px; }
    .expense-heading h2 {
        color: #39342d; font-family: Georgia, serif; font-size: 32px;
        font-weight: 400; margin: 0 0 8px;
    }
    .expense-heading p { color: #6f675b; margin: 0; font-size: 14px; }

    .expense-card {
        background: rgba(255, 254, 250, .45);
        backdrop-filter: blur(20px) saturate(150%);
        -webkit-backdrop-filter: blur(20px) saturate(150%);
        border: 1px solid rgba(255, 255, 255, .65);
        border-radius: 4px 34px 4px 34px;
        padding: 34px;
        box-shadow: 0 12px 36px rgba(57, 48, 35, .10);
    }
    .expense-form-group { margin-bottom: 20px; }
    .expense-form-group label {
        display: block; font-size: 12px; font-weight: 700;
        color: #5f574c; margin-bottom: 8px;
    }
    .expense-form-group input,
    .expense-form-group select,
    .expense-form-group textarea {
        width: 100%; padding: 13px 14px; box-sizing: border-box;
        color: #39352f; font-family: inherit; font-size: 13px;
        background: rgba(255, 254, 250, .55);
        border: 1px solid rgba(180, 157, 125, .35);
        border-radius: 10px; transition: .2s;
    }
    .expense-form-group input::placeholder,
    .expense-form-group textarea::placeholder { color: #9a9082; }
    .expense-form-group input[type="file"] { padding: 10px 12px; color: #6f675b; }
    .expense-form-group input[type="file"]::file-selector-button {
        margin-right: 12px; padding: 7px 14px; color: #51483d;
        background: #eee8dd; border: 1px solid #ded4c5; border-radius: 20px;
        font-family: inherit; font-size: 11px; font-weight: 700; cursor: pointer;
    }
    .expense-form-group textarea { min-height: 110px; resize: vertical; }
    .expense-form-group input:focus,
    .expense-form-group select:focus,
    .expense-form-group textarea:focus {
        outline: none; border-color: #b49d7d; background: rgba(255, 254, 250, .8);
        box-shadow: 0 0 0 3px rgba(180, 157, 125, .20);
    }
    .expense-error { color: #8b3e35; font-size: 12px; margin-top: 5px; }
    .expense-alert {
        padding: 14px 18px; margin-bottom: 20px; font-size: 13px;
        border-radius: 10px; backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
    }
    .expense-alert.success {
        background: rgba(237, 243, 233, .7); color: #466047;
        border-left: 3px solid #78916f;
    }
    .expense-alert.error {
        background: rgba(248, 233, 229, .7); color: #8b3e35;
        border-left: 3px solid #c58a7e;
    }
    .expense-actions { display: flex; gap: 10px; margin-top: 28px; flex-wrap: wrap; }
    .expense-btn {
        display: inline-flex; justify-content: center; align-items: center;
        padding: 13px 24px; border-radius: 30px; border: 0;
        text-decoration: none; font-family: inherit; font-size: 11px;
        font-weight: 700; cursor: pointer; transition: .2s;
    }
    .expense-btn-submit { background: #39352f; color: #fff; }
    .expense-btn-submit:hover { background: #77664f; color: #fff; transform: translateY(-2px); }
    .expense-btn-back {
        background: rgba(238, 232, 221, .8); color: #51483d;
        border: 1px solid #ded4c5;
    }
    .expense-btn-back:hover { background: #77664f; color: #fff; transform: translateY(-2px); }
    .expense-note { color: #8b8275; font-size: 11px; margin-top: 6px; }
</style>

<div class="expense-page">

    <div class="expense-heading">
        <h2>Catat Pengeluaran Dana</h2>
        <p>Masukkan informasi penggunaan dana donasi secara transparan.</p>
    </div>

    <div class="expense-card">

        @if(session('success'))
            <div class="expense-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="expense-alert error">
                Terdapat kesalahan pada pengisian formulir. Silakan periksa kembali.
            </div>
        @endif

        <form action="{{ route('admin.fund-expenses.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="expense-form-group">
                <label for="title">Nama Pengeluaran</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Pembelian bahan makanan"
                    required
                >
                @error('title')
                    <div class="expense-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="expense-form-group">
                <label for="amount">Jumlah Pengeluaran (Rp)</label>
                <input
                    type="number"
                    id="amount"
                    name="amount"
                    value="{{ old('amount') }}"
                    placeholder="Contoh: 500000"
                    min="1"
                    step="0.01"
                    required
                >
                @error('amount')
                    <div class="expense-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="expense-form-group">
                <label for="expense_date">Tanggal Pengeluaran</label>
                <input
                    type="date"
                    id="expense_date"
                    name="expense_date"
                    value="{{ old('expense_date', date('Y-m-d')) }}"
                    required
                >
                @error('expense_date')
                    <div class="expense-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="expense-form-group">
                <label for="disaster_id">Bencana Terkait</label>
                <select id="disaster_id" name="disaster_id">
                    <option value="">Pengeluaran umum / tidak terkait bencana tertentu</option>

                    @foreach($disasters as $disaster)
                        <option
                            value="{{ $disaster->id }}"
                            {{ old('disaster_id') == $disaster->id ? 'selected' : '' }}
                        >
                            {{ $disaster->name }}
                        </option>
                    @endforeach
                </select>

                @error('disaster_id')
                    <div class="expense-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="expense-form-group">
                <label for="description">Keterangan Pengeluaran</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Jelaskan dana digunakan untuk apa..."
                    required
                >{{ old('description') }}</textarea>

                @error('description')
                    <div class="expense-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="expense-form-group">
                <label for="proof_image">Bukti Pengeluaran (Opsional)</label>
                <input
                    type="file"
                    id="proof_image"
                    name="proof_image"
                    accept="image/jpeg,image/png,image/jpg"
                >
                <div class="expense-note">
                    Format gambar JPG, JPEG, PNG. Maksimal ukuran 2 MB.
                </div>

                @error('proof_image')
                    <div class="expense-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="expense-actions">
                <button type="submit" class="expense-btn expense-btn-submit">
                    Simpan Pengeluaran
                </button>

                <a href="{{ url('/admin/dashboard') }}"
                   class="expense-btn expense-btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
