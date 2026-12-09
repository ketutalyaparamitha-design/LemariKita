<?php

namespace App\Http\Controllers;

use App\Models\Disaster;
use App\Models\Donation;
use App\Models\FundExpense;

class HomeController extends Controller
{
    public function index()
    {
        $disasters = Disaster::where('status', 'aktif')
            ->latest()
            ->get();

        return view('home', compact('disasters'));
    }

    public function dashboard()
    {
        $user = auth()->user();

        // DASHBOARD ADMIN
        if ($user->role === 'admin') {

            $approvedStatuses = ['diverifikasi', 'selesai'];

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

            // Riwayat donasi dana
            $moneyDonations = Donation::with(['user', 'disaster'])
                ->where('donation_type', 'dana')
                ->latest()
                ->paginate(10, ['*'], 'dana_page');

            // Riwayat donasi pakaian
            $clothingDonations = Donation::with(['user', 'disaster'])
                ->where('donation_type', 'pakaian')
                ->latest()
                ->paginate(10, ['*'], 'pakaian_page');

            return view('admin.summary', compact(
                'stats',
                'moneyDonations',
                'clothingDonations'
            ));
        }

        // DASHBOARD DONATUR
        $donations = $user->donations()
            ->with('disaster')
            ->latest()
            ->take(5)
            ->get();

        // Menghitung total dana masuk
        $totalIncome = Donation::where('donation_type', 'dana')
            ->whereIn('status', ['diverifikasi', 'selesai'])
            ->sum('amount');

        // Menghitung total dana keluar
        $totalExpense = FundExpense::sum('amount');

        // Menghitung saldo dana
        $balance = $totalIncome - $totalExpense;

        return view('dashboard', compact(
            'donations',
            'totalIncome',
            'totalExpense',
            'balance'
        ));
    }
}
