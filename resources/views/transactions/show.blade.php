@extends('layouts.app')

@section('title', 'Detail Nota Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-receipt me-1"></i> Nota Transaksi Laundry</h5>
                <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-printer me-1"></i> Cetak Nota
                </button>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-4 pb-3 border-bottom">
                    <h3 class="fw-bold mb-0 text-primary"><i class="bi bi-water"></i> LaundryAlfi</h3>
                    <p class="text-muted small mb-0">Layanan Cuci & Setrika Cepat, Bersih, dan Wangi</p>
                    <div class="badge bg-secondary mt-1">Kode: {{ $transaction->kode_transaksi }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Tanggal Masuk:</small>
                        <div class="fw-semibold">{{ $transaction->created_at->format('d F Y, H:i') }} WIB</div>
                    </div>
                    <div class="col-6 text-end">
                        <small class="text-muted">Kasir / Petugas:</small>
                        <div class="fw-semibold">{{ $transaction->user->name ?? 'Kasir' }}</div>
                    </div>
                </div>

                <div class="card bg-light border-0 p-3 mb-4">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Nama Pelanggan:</small>
                            <h5 class="fw-bold mb-0">{{ $transaction->nama_pelanggan }}</h5>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted">No. WhatsApp / HP:</small>
                            <div class="fw-semibold">{{ $transaction->no_hp }}</div>
                        </div>
                    </div>
                </div>

                <table class="table mb-4">
                    <thead class="table-light">
                        <tr>
                            <th>Rincian Layanan</th>
                            <th class="text-center">Estimasi</th>
                            <th class="text-center">Tarif/kg</th>
                            <th class="text-center">Berat</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>{{ $transaction->service->nama_layanan ?? 'Layanan' }}</strong>
                            </td>
                            <td class="text-center">{{ $transaction->service->estimasi_waktu ?? '-' }}</td>
                            <td class="text-center">Rp {{ number_format($transaction->service->tarif_per_kg ?? 0, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $transaction->berat_kg }} kg</td>
                            <td class="text-end fw-bold">Rp {{ number_format($transaction->total_biaya, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end fs-5">Total Pembayaran:</th>
                            <th class="text-end fs-5 text-success fw-bold">Rp {{ number_format($transaction->total_biaya, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="row align-items-center mb-4">
                    <div class="col-6">
                        <span class="text-muted small">Status Pengerjaan:</span><br>
                        @if($transaction->status === 'Proses')
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2"><i class="bi bi-arrow-repeat me-1"></i> Sedang Diproses</span>
                        @else
                            <span class="badge bg-success fs-6 px-3 py-2"><i class="bi bi-check-circle me-1"></i> Selesai Dicuci</span>
                        @endif
                    </div>
                    <div class="col-6 text-end">
                        <span class="text-muted small">Status Pembayaran:</span><br>
                        <span class="badge {{ $transaction->status_pembayaran === 'Lunas' ? 'bg-primary' : 'bg-danger' }} fs-6 px-3 py-2">
                            {{ $transaction->status_pembayaran }}
                        </span>
                    </div>
                </div>

                @if($transaction->catatan)
                <div class="alert alert-secondary py-2 small mb-4">
                    <strong>Catatan:</strong> {{ $transaction->catatan }}
                </div>
                @endif

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Rekap
                    </a>

                    <!-- Update Status -->
                    @if($transaction->status === 'Proses')
                    <form action="{{ route('transactions.update-status', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="Selesai">
                        <button type="submit" class="btn btn-success fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Ubah Status Jadi Selesai
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
