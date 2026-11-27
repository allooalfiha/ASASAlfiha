@extends('layouts.app')

@section('title', Auth::user()->isAdmin() ? 'Dashboard Admin' : 'Meja Kasir POS')

@section('content')
<!-- BANNER IDENTITAS ROLE -->
@if(Auth::user()->isAdmin())
    <!-- TAMPILAN ADMIN: Executive & Manajerial -->
    <div class="card bg-dark text-white p-4 mb-4 shadow border-0 rounded-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary text-uppercase px-3 py-1 mb-2 fw-semibold">
                    <i class="bi bi-shield-lock-fill me-1"></i> Mode Administrator (Owner/Manager)
                </span>
                <h2 class="fw-bold mb-1">Panel Kendali Bisnis Laundry</h2>
                <p class="text-white-50 mb-0">Kelola tarif layanan, kontrol operasional seluruh kasir, dan pantau keuangan omset laundry.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('services.create') }}" class="btn btn-outline-light">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Jenis Layanan
                </a>
                <a href="{{ route('reports.index') }}" class="btn btn-primary fw-bold shadow-sm">
                    <i class="bi bi-file-earmark-text me-1"></i> Audit Laporan Keuangan
                </a>
            </div>
        </div>
    </div>
@else
    <!-- TAMPILAN KASIR: POS Cepat & Ramah Pelanggan -->
    <div class="card p-4 mb-4 shadow border-0 rounded-4" style="background: linear-gradient(135deg, #065f46 0%, #047857 100%); color: white;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-warning text-dark text-uppercase px-3 py-1 mb-2 fw-bold">
                    <i class="bi bi-person-badge-fill me-1"></i> Mode Kasir (Front Office POS)
                </span>
                <h2 class="fw-bold mb-1">Meja Penerimaan & Pengambilan Cucian</h2>
                <p class="text-white-50 mb-0">Petugas: <strong>{{ Auth::user()->name }}</strong> &bull; Melayani transaksi masuk, timbang pakaian, dan update cucian siap ambil.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('transactions.create') }}" class="btn btn-warning text-dark btn-lg fw-bold shadow">
                    <i class="bi bi-cart-plus-fill me-1"></i> + Terima Cucian Baru
                </a>
            </div>
        </div>
    </div>
@endif

<!-- KARTU STATISTIK (Disesuaikan Prioritas Role) -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-white p-3 border-start border-warning border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-warning">Sedang Dicuci</div>
                    <div class="fs-2 fw-bold text-dark">{{ $transaksiProses }} <span class="fs-6 text-muted fw-normal">Nota</span></div>
                </div>
                <div class="bg-warning-subtle text-warning p-3 rounded-circle">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
            </div>
            <a href="{{ route('transactions.index', ['status' => 'Proses']) }}" class="text-warning small mt-2 d-inline-block text-decoration-none fw-semibold">
                Lihat cucian diproses &rarr;
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-white p-3 border-start border-success border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-success">Sudah Selesai</div>
                    <div class="fs-2 fw-bold text-dark">{{ $transaksiSelesai }} <span class="fs-6 text-muted fw-normal">Siap Ambil</span></div>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-circle">
                    <i class="bi bi-check-circle-fill fs-3"></i>
                </div>
            </div>
            <a href="{{ route('transactions.index', ['status' => 'Selesai']) }}" class="text-success small mt-2 d-inline-block text-decoration-none fw-semibold">
                Lihat cucian siap ambil &rarr;
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-white p-3 border-start border-primary border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-primary">Total Transaksi</div>
                    <div class="fs-2 fw-bold text-dark">{{ $totalTransaksi }}</div>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                    <i class="bi bi-receipt fs-3"></i>
                </div>
            </div>
            <a href="{{ route('transactions.index') }}" class="text-primary small mt-2 d-inline-block text-decoration-none fw-semibold">
                Buka rekap transaksi &rarr;
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-white p-3 border-start border-info border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-info">Total Kas Masuk</div>
                    <div class="fs-2 fw-bold text-dark">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
                <div class="bg-info-subtle text-info p-3 rounded-circle">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
            </div>
            <a href="{{ route('reports.index') }}" class="text-info small mt-2 d-inline-block text-decoration-none fw-semibold">
                Lihat rincian keuangan &rarr;
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Transaksi Terbaru -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-clock-history text-primary me-1"></i> Aktivitas Transaksi Terbaru
                </h5>
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary">Buka Semua Rekap</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode TRX</th>
                                <th>Pelanggan</th>
                                <th>Paket Layanan</th>
                                <th>Berat</th>
                                <th>Total Biaya</th>
                                <th>Status Pengerjaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $trx)
                            <tr>
                                <td>
                                    <a href="{{ route('transactions.show', $trx->id) }}" class="fw-bold text-primary text-decoration-none">
                                        {{ $trx->kode_transaksi }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $trx->nama_pelanggan }}</div>
                                    <small class="text-muted">{{ $trx->no_hp }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $trx->service->nama_layanan ?? '-' }}</span>
                                </td>
                                <td>{{ $trx->berat_kg }} kg</td>
                                <td class="fw-bold text-success">Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                                <td>
                                    @if($trx->status === 'Proses')
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> Diproses</span>
                                    @else
                                        <span class="badge bg-success"><i class="bi bi-check-lg me-1"></i> Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-outline-info">Detail Nota</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi pengerjaan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Sesuai Role -->
    <div class="col-lg-4">
        @if(Auth::user()->isAdmin())
            <!-- Admin Melihat Pengaturan Tarif & Akses CRUD -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-sliders text-primary me-1"></i> Master Paket Layanan</h5>
                    <a href="{{ route('services.index') }}" class="btn btn-sm btn-primary">Kelola</a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($layananList as $srv)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $srv->nama_layanan }}</h6>
                                <small class="text-muted"><i class="bi bi-clock"></i> {{ $srv->estimasi_waktu }}</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary fs-6">Rp {{ number_format($srv->tarif_per_kg, 0, ',', '.') }}/kg</span>
                                <div class="small text-muted">{{ $srv->transactions_count }} transaksi</div>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted py-3">Belum ada data layanan.</li>
                        @endforelse
                    </ul>
                </div>
                <div class="card-footer bg-light text-center py-2">
                    <small class="text-muted"><i class="bi bi-shield-check text-success"></i> Hanya Admin yang berhak mengubah tarif</small>
                </div>
            </div>
        @else
            <!-- Kasir Melihat Kartu Aksi Cepat & Panduan POS -->
            <div class="card shadow-sm border-0 bg-white">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Aksi Cepat Kasir</h5>
                </div>
                <div class="card-body p-3">
                    <div class="d-grid gap-2 mb-3">
                        <a href="{{ route('transactions.create') }}" class="btn btn-success fw-bold py-2 shadow-sm">
                            <i class="bi bi-cart-plus me-1"></i> Buat Nota Cucian Baru
                        </a>
                        <a href="{{ route('transactions.index', ['status' => 'Proses']) }}" class="btn btn-outline-warning text-dark fw-bold py-2">
                            <i class="bi bi-check2-circle me-1"></i> Selesaikan Cucian Siap Ambil
                        </a>
                    </div>

                    <div class="alert alert-light border small mb-0">
                        <strong class="text-dark d-block mb-1"><i class="bi bi-info-circle text-primary me-1"></i> Panduan Kasir:</strong>
                        <ol class="ps-3 mb-0 text-muted">
                            <li>Klik <strong>Order Cucian Baru</strong> untuk menerima cucian.</li>
                            <li>Pilih foto paket (Reguler, Ekspres, atau Superkilat).</li>
                            <li>Timbang pakaian dan cetak nota untuk pelanggan.</li>
                            <li>Tandai <strong>Selesai</strong> jika pakaian sudah beres dicuci.</li>
                        </ol>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
