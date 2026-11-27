@extends('layouts.app')

@section('title', 'Tambah Layanan Laundry')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0 fw-bold text-primary"><i class="bi bi-plus-circle me-1"></i> Tambah Layanan Laundry Baru</h4>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 small ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('services.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama_layanan" class="form-label fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_layanan') is-invalid @enderror" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}" placeholder="Contoh: Reguler, Ekspres, Superkilat" required>
                    </div>

                    <div class="mb-3">
                        <label for="tarif_per_kg" class="form-label fw-semibold">Tarif per Kilogram (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" step="100" class="form-control @error('tarif_per_kg') is-invalid @enderror" id="tarif_per_kg" name="tarif_per_kg" value="{{ old('tarif_per_kg') }}" placeholder="Contoh: 7000" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="estimasi_waktu" class="form-label fw-semibold">Estimasi Waktu Pengerjaan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('estimasi_waktu') is-invalid @enderror" id="estimasi_waktu" name="estimasi_waktu" value="{{ old('estimasi_waktu') }}" placeholder="Contoh: 3-4 hari, 1-2 hari, atau 5 jam selesai" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Keterangan Layanan</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" placeholder="Contoh: Cuci, kering, setrika rapi, dan pewangi">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
                        </a>
                        <button type="submit" class="btn btn-primary fw-bold px-4">
                            <i class="bi bi-save me-1"></i> Simpan Layanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
