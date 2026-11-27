@extends('layouts.app')

@section('title', 'Data Layanan Laundry')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Master Data Layanan</h2>
        <p class="text-muted mb-0">Kelola tarif, jenis pengerjaan, dan estimasi waktu selesai cuci</p>
    </div>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('services.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Layanan Baru
    </a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0 fw-bold text-primary">Daftar Paket Layanan Laundry</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Layanan</th>
                        <th>Tarif per Kg</th>
                        <th>Estimasi Waktu</th>
                        <th>Deskripsi</th>
                        <th>Total Transaksi</th>
                        @if(Auth::user()->isAdmin())
                        <th class="text-center" style="width: 160px;">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $index => $srv)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong class="text-dark fs-6">{{ $srv->nama_layanan }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success border border-success fs-6 fw-bold">
                                Rp {{ number_format($srv->tarif_per_kg, 0, ',', '.') }} / kg
                            </span>
                        </td>
                        <td>
                            <i class="bi bi-clock-history text-secondary me-1"></i> {{ $srv->estimasi_waktu }}
                        </td>
                        <td class="text-muted small">
                            {{ $srv->deskripsi ?: '-' }}
                        </td>
                        <td>
                            <span class="badge bg-secondary rounded-pill">{{ $srv->transactions_count }} transaksi</span>
                        </td>
                        @if(Auth::user()->isAdmin())
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('services.edit', $srv->id) }}" class="btn btn-sm btn-outline-warning" title="Ubah Layanan">
                                    <i class="bi bi-pencil-square"></i> Ubah
                                </a>
                                <form action="{{ route('services.destroy', $srv->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan {{ $srv->nama_layanan }}? Transaksi terkait juga akan ikut terhapus!');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Layanan">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada jenis layanan laundry yang didaftarkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
