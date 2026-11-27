<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['service', 'user']);

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();
        $services = Service::all();

        $totalPendapatan = $transactions->where('status_pembayaran', 'Lunas')->sum('total_biaya');
        $totalBerat = $transactions->sum('berat_kg');
        $jumlahTransaksi = $transactions->count();

        return view('reports.index', compact(
            'transactions',
            'services',
            'totalPendapatan',
            'totalBerat',
            'jumlahTransaksi'
        ));
    }
}
