<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\FundExpense;
use App\Models\Disaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FundExpenseController extends Controller
{
    // Menampilkan formulir pengeluaran dana untuk admin
    public function create()
    {
        $disasters = Disaster::latest()->get();

        return view('admin.fund-expenses.create', compact('disasters'));
    }

    // Menampilkan transparansi dana untuk publik
    public function index()
    {
        $approvedStatuses = ['diverifikasi', 'selesai'];

        // Total dana masuk dari donasi yang sudah diverifikasi
        $totalIncome = Donation::where('donation_type', 'dana')
            ->whereIn('status', $approvedStatuses)
            ->sum('amount');

        // Total seluruh pengeluaran
        $totalExpense = FundExpense::sum('amount');

        // Sisa saldo
        $balance = $totalIncome - $totalExpense;

        // Riwayat pengeluaran dana
        $expenses = FundExpense::with(['admin', 'disaster'])
            ->latest('expense_date')
            ->paginate(10);

        return view('fund-transparency.index', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'expenses'
        ));
    }

    // Menyimpan pengeluaran dana oleh admin
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'disaster_id' => ['nullable', 'exists:disasters,id'],
            'proof_image' => ['nullable', 'image', 'max:2048'],
        ]);

        // Menghitung dana yang tersedia
        $totalIncome = Donation::where('donation_type', 'dana')
            ->whereIn('status', ['diverifikasi', 'selesai'])
            ->sum('amount');

        $totalExpense = FundExpense::sum('amount');

        // Mencegah pengeluaran melebihi dana tersedia
        if (($totalExpense + $data['amount']) > $totalIncome) {
            return back()->withInput()->withErrors([
                'amount' => 'Pengeluaran melebihi total dana yang tersedia.'
            ]);
        }

        // Menyimpan bukti pengeluaran
        if ($request->hasFile('proof_image')) {
            $data['proof_image'] = $request->file('proof_image')
                ->store('fund-expenses', 'public');
        }

        // Mencatat admin yang melakukan transaksi
        $data['admin_id'] = auth()->id();

        FundExpense::create($data);

        return redirect()
            ->route('admin.fund-expenses.create')
            ->with('success', 'Pengeluaran dana berhasil dicatat.');
    }

    // Menghapus catatan pengeluaran
    public function destroy(FundExpense $fundExpense)
    {
        if ($fundExpense->proof_image) {
            Storage::disk('public')->delete($fundExpense->proof_image);
        }

        $fundExpense->delete();

        return back()->with(
            'success',
            'Catatan pengeluaran berhasil dihapus.'
        );
    }
}
