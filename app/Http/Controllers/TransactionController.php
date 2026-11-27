<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['service', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(10)->withQueryString();
        $services = Service::all();

        // Hitungan per status untuk tab navigasi
        $countSemua = Transaction::count();
        $countProses = Transaction::where('status', 'Proses')->count();
        $countSelesai = Transaction::where('status', 'Selesai')->count();

        return view('transactions.index', compact(
            'transactions',
            'services',
            'countSemua',
            'countProses',
            'countSelesai'
        ));
    }

    public function create()
    {
        $services = Service::all();
        // Generate kode transaksi otomatis
        $prefix = 'TRX-' . date('Ymd') . '-';
        $countToday = Transaction::whereDate('created_at', today())->count() + 1;
        $autoCode = $prefix . str_pad($countToday, 3, '0', STR_PAD_LEFT);

        return view('transactions.create', compact('services', 'autoCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_transaksi' => 'required|unique:transactions,kode_transaksi',
            'nama_pelanggan' => 'required|string|max:150',
            'no_hp' => 'required|string|max:20',
            'service_id' => 'required|exists:services,id',
            'berat_kg' => 'required|numeric|min:0.1',
            'status_pembayaran' => 'required|in:Lunas,Belum Lunas',
            'catatan' => 'nullable|string|max:500',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $totalBiaya = $validated['berat_kg'] * $service->tarif_per_kg;

        Transaction::create([
            'kode_transaksi' => $validated['kode_transaksi'],
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'no_hp' => $validated['no_hp'],
            'service_id' => $service->id,
            'berat_kg' => $validated['berat_kg'],
            'total_biaya' => $totalBiaya,
            'status' => 'Proses', // Default pengerjaan
            'status_pembayaran' => $validated['status_pembayaran'],
            'user_id' => Auth::id(),
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi baru berhasil dicatat!');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['service', 'user']);
        return view('transactions.show', compact('transaction'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => 'required|in:Proses,Selesai',
        ]);

        $transaction->update([
            'status' => $validated['status'],
        ]);

        $statusLabel = $validated['status'] === 'Selesai' ? 'SELESAI DICUCI' : 'SEDANG DIPROSES';
        return back()->with('success', "Status transaksi {$transaction->kode_transaksi} berhasil diubah menjadi: {$statusLabel}");
    }

    public function destroy(Transaction $transaction)
    {
        $kode = $transaction->kode_transaksi;
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', "Data transaksi {$kode} berhasil dihapus.");
    }
}
