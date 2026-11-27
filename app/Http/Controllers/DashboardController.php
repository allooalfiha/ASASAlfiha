<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLayanan = Service::count();
        $totalTransaksi = Transaction::count();
        $transaksiProses = Transaction::where('status', 'Proses')->count();
        $transaksiSelesai = Transaction::where('status', 'Selesai')->count();
        $totalPendapatan = Transaction::where('status_pembayaran', 'Lunas')->sum('total_biaya');

        $transaksiTerbaru = Transaction::with('service')
            ->latest()
            ->take(5)
            ->get();

        $layananList = Service::withCount('transactions')->get();

        return view('dashboard', compact(
            'totalLayanan',
            'totalTransaksi',
            'transaksiProses',
            'transaksiSelesai',
            'totalPendapatan',
            'transaksiTerbaru',
            'layananList'
        ));
    }
}
