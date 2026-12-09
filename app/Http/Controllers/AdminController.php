<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use App\Models\Donation;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Status donasi yang sudah diakui sebagai terkumpul
        $approvedStatuses = ['diverifikasi', 'selesai'];

        // Semua pengajuan donasi dana
        $moneyDonations = Donation::with(['user', 'disaster'])
            ->where('donation_type', 'dana')
            ->latest()
            ->paginate(10, ['*'], 'dana_page');

        // Semua pengajuan donasi pakaian
        $clothingDonations = Donation::with(['user', 'disaster'])
            ->where('donation_type', 'pakaian')
            ->latest()
            ->paginate(10, ['*'], 'pakaian_page');

        // Ringkasan donasi
        $stats = [
            'total_amount' => Donation::where('donation_type', 'dana')
                ->whereIn('status', $approvedStatuses)
                ->sum('amount'),

            'money_count' => Donation::where('donation_type', 'dana')
                ->whereIn('status', $approvedStatuses)
                ->count(),

            'clothing_count' => Donation::where('donation_type', 'pakaian')
                ->whereIn('status', $approvedStatuses)
                ->count(),

            'pending' => Donation::where('status', 'menunggu')
                ->count(),

            'completed' => Donation::where('status', 'selesai')
                ->count(),

            'total' => Donation::count(),
        ];

        // Data bencana aktif dan diarsipkan
        $disasters = Disaster::latest()->get();

        return view('admin.dashboard', compact(
            'moneyDonations',
            'clothingDonations',
            'stats',
            'disasters'
        ));
    }

    // Menambahkan bencana baru
    public function storeDisaster(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('disasters', 'public');
        }

        Disaster::create($data);

        return back()->with(
            'success',
            'Data bencana berhasil ditambahkan.'
        );
    }

    // Memperbarui status donasi
    public function updateDonation(Request $request, Donation $donation)
    {
        $data = $request->validate([
            'status' => [
                'required',
                'in:menunggu,diverifikasi,diproses,selesai,ditolak'
            ],
        ]);

        $donation->update([
            'status' => $data['status'],
        ]);

        return back()->with(
            'success',
            'Status donasi berhasil diperbarui.'
        );
    }

    // Mengarsipkan bencana
    public function archiveDisaster(Disaster $disaster)
    {
        $disaster->update([
            'status' => 'diarsipkan',
        ]);

        return back()->with(
            'success',
            'Bencana berhasil diarsipkan dan disembunyikan dari beranda.'
        );
    }

    // Mengaktifkan kembali bencana
    public function restoreDisaster(Disaster $disaster)
    {
        $disaster->update([
            'status' => 'aktif',
        ]);

        return back()->with(
            'success',
            'Bencana berhasil diaktifkan kembali.'
        );
    }
}
