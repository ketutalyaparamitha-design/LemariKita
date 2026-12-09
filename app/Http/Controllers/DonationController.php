<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function create()
    {
        $disasters = Disaster::where('status', 'aktif')
            ->orderBy('name')
            ->get();

        return view('donation.create', compact('disasters'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'disaster_id' => ['required', 'exists:disasters,id'],
            'donation_type' => ['required', 'in:dana,pakaian'],

            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_address' => ['required', 'string', 'max:2000'],
            'recipient_phone' => ['required', 'string', 'max:30'],

            'amount' => [
                'required_if:donation_type,dana',
                'nullable',
                'numeric',
                'min:1000'
            ],

            'bank' => [
                'required_if:donation_type,dana',
                'nullable',
                'in:Mandiri,BCA'
            ],

            'clothing_type' => [
                'required_if:donation_type,pakaian',
                'nullable',
                'string',
                'max:120'
            ],

            'quantity' => [
                'required_if:donation_type,pakaian',
                'nullable',
                'integer',
                'min:1'
            ],
        ]);

        // Simpan nama bank untuk donasi dana
        if ($request->donation_type === 'dana') {
            $data['bank_name'] = $request->bank;
        }

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'menunggu';

        Donation::create($data);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Pengajuan donasi berhasil dikirim. Silakan unggah bukti transfer melalui riwayat donasi.');
    }

    // Upload bukti resi donasi pakaian
    public function uploadReceipt(Request $request, Donation $donation)
    {
        abort_unless($donation->user_id === $request->user()->id, 403);
        abort_unless($donation->donation_type === 'pakaian', 403);

        $request->validate([
            'receipt_image' => ['required', 'image', 'max:2048'],
        ]);

        $path = $request->file('receipt_image')
            ->store('receipt-proofs', 'public');

        $donation->update([
            'receipt_image' => $path,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Foto resi berhasil diunggah.');
    }

    // Upload bukti transfer donasi dana
    public function uploadTransferProof(Request $request, Donation $donation)
    {
        abort_unless($donation->user_id === $request->user()->id, 403);
        abort_unless($donation->donation_type === 'dana', 403);

        $request->validate([
            'transfer_proof' => ['required', 'image', 'max:2048'],
        ]);

        $path = $request->file('transfer_proof')
            ->store('transfer-proofs', 'public');

        $donation->update([
            'transfer_proof' => $path,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Bukti transfer berhasil diunggah.');
    }
}
