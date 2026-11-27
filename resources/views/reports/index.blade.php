@extends('layouts.app')

@section('title', 'Laporan Keuangan & Rekap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Laporan Keuangan & Rekap</h2>
        <p class="text-muted mb-0">Rekapitulasi pendapatan dan performa layanan laundry</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="bi bi-printer me-1"></i> Cetak Laporan
    </button>
</div>

<!-- Ringkasan Filter -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-start border-primary border-4 shadow-sm">
            <div class="text-muted small fw-semibold text-uppercase">Total Transaksi</div>
            <div class="fs-3 fw-bold text-dark">{{ $jumlahTransaksi }} Nota</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-warning border-4 shadow-sm">
            <div class="text-muted small fw-semibold text-uppercase">Total Berat Dicuci</div>
            <div class="fs-3 fw-bold text-dark">{{ number_format($totalBerat, 1, ',', '.') }} Kg</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-success border-4 shadow-sm">
            <div class="text-muted small fw-semibold text-uppercase">Total Pendapatan (Lunas)</div>
            <div class="fs-3 fw-bold text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- Form Filter Rentang Waktu & Layanan -->
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Layanan</label>
                <select name="service_id" class="form-select">
                    <option value="">Semua Layanan</option>
                    @foreach($services as $srv)
                        <option value="{{ $srv->id }}" {{ request('service_id') == $srv->id ? 'selected' : '' }}>
                            {{ $srv->nama_layanan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Proses" {{ request('status') === 'Proses' ? 'selected' : '' }}>Proses</option>
                    <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter me-1"></i> Filter</button>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Laporan Rinci Sesuai Relasi -->
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0 fw-bold text-primary">Rincian Transaksi Sesuai Relasi Layanan</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode TRX</th>
                        <th>Tanggal Masuk</th>
                        <th>Pelanggan</th>
                        <th>Relasi Layanan</th>
                        <th>Tarif/kg</th>
                        <th>Berat</th>
                        <th>Total Biaya</th>
                        <th>Pengerjaan</th>
                        <th>Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $idx => $trx)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>
                            <a href="{{ route('transactions.show', $trx->id) }}" class="fw-bold text-decoration-none">
                                {{ $trx->kode_transaksi }}
                            </a>
                        </td>
                        <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>{{ $trx->nama_pelanggan }}</strong><br>
                            <small class="text-muted">{{ $trx->no_hp }}</small>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary">
                                {{ $trx->service->nama_layanan ?? '-' }}
                            </span>
                            <div class="small text-muted">{{ $trx->service->estimasi_waktu ?? '' }}</div>
                        </td>
                        <td>Rp {{ number_format($trx->service->tarif_per_kg ?? 0, 0, ',', '.') }}</td>
                        <td>{{ $trx->berat_kg }} kg</td>
                        <td class="fw-bold text-success">Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                        <td>
                            @if($trx->status === 'Proses')
                                <span class="badge bg-warning text-dark">Proses</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $trx->status_pembayaran === 'Lunas' ? 'bg-info' : 'bg-danger' }}">
                                {{ $trx->status_pembayaran }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Tidak ada data transaksi pada filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-secondary fw-bold">
                        <td colspan="6" class="text-end">TOTAL KESELURUHAN:</td>
                        <td>{{ number_format($totalBerat, 1, ',', '.') }} kg</td>
                        <td class="text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
