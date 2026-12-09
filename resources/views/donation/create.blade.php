
@extends('layouts.app')
@section('title', 'Form Donasi')

@section('content')
<div class="page-heading">
    <span class="eyebrow">SALURKAN KEBAIKAN</span>
    <h1>Formulir donasi</h1>
    <p class="muted">Lengkapi informasi berikut dengan benar.</p>
</div>

<form class="panel form-grid"
      method="POST"
      action="{{ route('donation.store') }}"
      enctype="multipart/form-data">

    @csrf

    <label class="wide">
        Pilih bencana
        <select name="disaster_id" required>
            <option value="">-- Pilih bencana --</option>

            @foreach($disasters as $disaster)
                <option value="{{ $disaster->id }}"
                    {{ old('disaster_id', request('disaster_id')) == $disaster->id ? 'selected' : '' }}>
                    {{ $disaster->name }} — {{ $disaster->location }}
                </option>
            @endforeach
        </select>
    </label>

    <label>
        Jenis donasi
        <select name="donation_type" id="donationType" required>
            <option value="dana">Donasi dana</option>
            <option value="pakaian">Donasi pakaian</option>
        </select>
    </label>

    <div id="moneyFields">

        <label>Nominal donasi (Rp)
            <input type="number"
                   name="amount"
                   min="1000"
                   step="1000"
                   placeholder="Contoh: 50000">
        </label>

        <label>Pilih bank tujuan
            <select name="bank" id="bankSelect">
                <option value="">-- Pilih bank --</option>
                <option value="Mandiri">Bank Mandiri</option>
                <option value="BCA">BCA</option>
            </select>
        </label>

        <div id="rekeningMandiri" class="hint" hidden>
            <h4>Rekening Bank Mandiri</h4>
            <p>Nama pemilik: Ayu Dhini Pratiwi</p>
            <p>Nomor rekening: 7326137749</p>
        </div>

        <div id="rekeningBCA" class="hint" hidden>
            <h4>Rekening BCA</h4>
            <p>Nama pemilik: Ketut Alya Paramitha</p>
            <p>Nomor rekening: 4370182801</p>
        </div>

        <p class="hint">
            Silakan transfer ke rekening sesuai bank yang dipilih.
            Setelah pengajuan dikirim, unggah bukti transfer melalui riwayat donasi.
        </p>

    </div>

    <div id="clothesFields" hidden>

        <label>Jenis pakaian
            <input type="text"
                   name="clothing_type"
                   placeholder="Contoh: pakaian anak layak pakai">
        </label>

        <label>Jumlah (pcs)
            <input type="number" name="quantity" min="1">
        </label>

        <p class="hint">
            Setelah paket pakaian diserahkan kepada kurir,
            unggah foto resi melalui akun donasi kamu.
        </p>

    </div>

    <h3 class="wide">Informasi pengirim / kontak</h3>

    <label>Nama lengkap
        <input name="recipient_name" required maxlength="120">
    </label>

    <label>Nomor HP
        <input name="recipient_phone" required maxlength="30">
    </label>

    <label class="wide">Alamat lengkap
        <textarea name="recipient_address" rows="3" required></textarea>
    </label>

    <div class="wide">
        <button class="btn primary" type="submit">
            Kirim pengajuan donasi
        </button>
    </div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const donationType = document.getElementById('donationType');
    const moneyFields = document.getElementById('moneyFields');
    const clothesFields = document.getElementById('clothesFields');

    const bankSelect = document.getElementById('bankSelect');
    const rekeningMandiri = document.getElementById('rekeningMandiri');
    const rekeningBCA = document.getElementById('rekeningBCA');

    function updateDonationFields() {
        const isMoney = donationType.value === 'dana';

        moneyFields.hidden = !isMoney;
        clothesFields.hidden = isMoney;

        moneyFields.querySelectorAll('input, select').forEach(field => {
            field.disabled = !isMoney;
        });

        clothesFields.querySelectorAll('input').forEach(field => {
            field.disabled = isMoney;
        });

        updateRekening();
    }

    function updateRekening() {
        rekeningMandiri.hidden = bankSelect.value !== 'Mandiri';
        rekeningBCA.hidden = bankSelect.value !== 'BCA';
    }

    donationType.addEventListener('change', updateDonationFields);
    bankSelect.addEventListener('change', updateRekening);

    updateDonationFields();
});
</script>

@endsection
