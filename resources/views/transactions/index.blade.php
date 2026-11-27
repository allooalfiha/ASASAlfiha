@extends('layouts.app')

@section('title', 'Rekap Transaksi Laundry')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Rekap Transaksi Laundry</h2>
        <p class="text-muted mb-0">Kelola dan pantau seluruh transaksi laundry yang masuk, sedang diproses, dan selesai.</p>
    </div>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary px-3 shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Catat Transaksi Baru
    </a>
</div>

<!-- Navigasi Tab Status: Semua, Sedang Diproses, Sudah Selesai -->
<div class="card mb-3 border-0 shadow-sm">
    <div class="card-body p-2 bg-white rounded">
        <ul class="nav nav-pills nav-fill gap-2">
            <li class="nav-item">
                <a class="nav-link {{ !request('status') ? 'active bg-primary text-white fw-bold shadow-sm' : 'text-secondary' }} py-2" 
                   href="{{ route('transactions.index', array_merge(request()->except('status', 'page'))) }}">
                    <i class="bi bi-collection me-1"></i> Semua Transaksi
                    <span class="badge {{ !request('status') ? 'bg-light text-primary' : 'bg-secondary' }} ms-1">{{ $countSemua }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') === 'Proses' ? 'active bg-warning text-dark fw-bold shadow-sm' : 'text-secondary' }} py-2" 
                   href="{{ route('transactions.index', array_merge(request()->except('page'), ['status' => 'Proses'])) }}">
                    <i class="bi bi-hourglass-split me-1 text-warning"></i> Sedang Diproses
                    <span class="badge {{ request('status') === 'Proses' ? 'bg-dark text-warning' : 'bg-warning text-dark' }} ms-1">{{ $countProses }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') === 'Selesai' ? 'active bg-success text-white fw-bold shadow-sm' : 'text-secondary' }} py-2" 
                   href="{{ route('transactions.index', array_merge(request()->except('page'), ['status' => 'Selesai'])) }}">
                    <i class="bi bi-check-circle-fill me-1 text-success"></i> Sudah Selesai
                    <span class="badge {{ request('status') === 'Selesai' ? 'bg-light text-success' : 'bg-success text-white' }} ms-1">{{ $countSelesai }}</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Filter dan Pencarian Tambahan -->
<div class="card mb-4 shadow-sm border-0">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('transactions.index') }}" id="filterForm" class="row g-2 align-items-center">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari Kode TRX / Nama Pelanggan / No HP...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="service_id" id="filterService" class="form-select @if(request('service_id')) border-primary fw-semibold text-primary @endif" onchange="document.getElementById('filterForm').submit()">
                    <option value="">-- Filter Semua Jenis Layanan --</option>
                    @foreach($services as $srv)
                        <option value="{{ $srv->id }}" {{ (string)request('service_id') === (string)$srv->id ? 'selected' : '' }}>
                            {{ $srv->nama_layanan }} (Rp {{ number_format($srv->tarif_per_kg, 0, ',', '.') }}/kg)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-filter me-1"></i> Terapkan
                </button>
                @if(request('service_id') || request('search') || request('status'))
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-danger" title="Hapus semua filter">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        @if(request('service_id') || request('search') || request('status'))
        <div class="d-flex align-items-center gap-2 mt-2 pt-2 border-top small text-muted">
            <span><i class="bi bi-funnel-fill text-primary"></i> Filter aktif:</span>
            @if(request('status'))
                <span class="badge bg-secondary">Status: {{ request('status') }}</span>
            @endif
            @if(request('service_id'))
                @php
                    $activeService = $services->firstWhere('id', request('service_id'));
                @endphp
                @if($activeService)
                    <span class="badge bg-primary">Layanan: {{ $activeService->nama_layanan }}</span>
                @endif
            @endif
            @if(request('search'))
                <span class="badge bg-info text-dark">Kata Kunci: "{{ request('search') }}"</span>
            @endif
            <a href="{{ route('transactions.index') }}" class="text-danger ms-auto text-decoration-none">
                <i class="bi bi-trash"></i> Hapus Filter
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Tabel Daftar Transaksi -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-bold text-primary">
            <i class="bi bi-table me-1"></i> 
            @if(request('status') === 'Proses')
                Daftar Cucian yang Sedang Diproses
            @elseif(request('status') === 'Selesai')
                Daftar Cucian yang Sudah Selesai
            @else
                Seluruh Rekap Transaksi Laundry
            @endif
        </h5>
        <span class="text-muted small">Menampilkan {{ $transactions->total() }} data transaksi</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode TRX</th>
                        <th>Tanggal Masuk</th>
                        <th>Pelanggan</th>
                        <th>Jenis Layanan</th>
                        <th>Berat</th>
                        <th>Total Biaya</th>
                        <th class="text-center">Status Pengerjaan</th>
                        <th class="text-center" style="width: 220px;">Ubah Status & Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td>
                            <a href="{{ route('transactions.show', $trx->id) }}" class="fw-bold text-primary text-decoration-none">
                                {{ $trx->kode_transaksi }}
                            </a>
                        </td>
                        <td>
                            <div>{{ $trx->created_at->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ $trx->created_at->format('H:i') }} WIB</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $trx->nama_pelanggan }}</div>
                            <small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i>{{ $trx->no_hp }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border fw-bold">
                                {{ $trx->service->nama_layanan ?? 'Dihapus' }}
                            </span>
                            <div class="small text-muted">{{ $trx->service->estimasi_waktu ?? '' }}</div>
                        </td>
                        <td><span class="fw-semibold">{{ $trx->berat_kg }}</span> kg</td>
                        <td class="fw-bold text-success">Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($trx->status === 'Proses')
                                <span class="badge bg-warning text-dark px-3 py-2 fs-6 shadow-sm d-inline-flex align-items-center gap-1">
                                    <span class="spinner-border spinner-border-sm" role="status"></span>
                                    Sedang Diproses
                                </span>
                            @else
                                <span class="badge bg-success text-white px-3 py-2 fs-6 shadow-sm d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Sudah Selesai
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <!-- Tombol Ubah Status 1-Klik -->
                                @if($trx->status === 'Proses')
                                <form action="{{ route('transactions.update-status', $trx->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Selesai">
                                    <button type="submit" class="btn btn-sm btn-success fw-bold shadow-sm" title="Tandai Cucian Sudah Selesai" onclick="return confirm('Tandai transaksi {{ $trx->kode_transaksi }} sudah SELESAI?')">
                                        <i class="bi bi-check-lg me-1"></i> Selesaikan
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('transactions.update-status', $trx->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Proses">
                                    <button type="submit" class="btn btn-sm btn-outline-warning text-dark" title="Kembalikan Status ke Sedang Diproses" onclick="return confirm('Kembalikan transaksi {{ $trx->kode_transaksi }} ke PROSES?')">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Ke Proses
                                    </button>
                                </form>
                                @endif

                                <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-outline-info" title="Lihat Rincian / Cetak Nota">
                                    <i class="bi bi-receipt"></i>
                                </a>

                                @if(Auth::user()->isAdmin())
                                <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi {{ $trx->kode_transaksi }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Transaksi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                            Tidak ada data transaksi 
                            @if(request('status') === 'Proses')
                                yang sedang diproses saat ini.
                            @elseif(request('status') === 'Selesai')
                                yang sudah selesai.
                            @else
                                yang ditemukan.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
