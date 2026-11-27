@extends('layouts.app')

@section('title', Auth::user()->isAdmin() ? 'Input Transaksi (Admin)' : 'Kasir POS - Order Cucian Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header Visual Berbeda Kasir vs Admin -->
        @if(Auth::user()->isAdmin())
            <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-dark text-white rounded-3 shadow-sm">
                <div>
                    <h4 class="mb-0 fw-bold"><i class="bi bi-shield-shaded text-primary me-2"></i> Mode Administrator: Pencatatan Transaksi</h4>
                    <p class="mb-0 small text-white-50">Entri data operasional laundry tingkat manajerial</p>
                </div>
                <span class="badge bg-primary fs-6 px-3 py-2">Role: Admin</span>
            </div>
        @else
            <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-success text-white rounded-3 shadow-sm">
                <div>
                    <h4 class="mb-0 fw-bold"><i class="bi bi-cart-check-fill text-warning me-2"></i> POS Kasir: Penerimaan Cucian Baru</h4>
                    <p class="mb-0 small text-white-50">Layanan kasir cepat - pilih paket layanan bergambar di bawah</p>
                </div>
                <span class="badge bg-warning text-dark fs-6 px-3 py-2 fw-bold">Kasir Stanby</span>
            </div>
        @endif

        <div class="card shadow border-0">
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

                <form action="{{ route('transactions.store') }}" method="POST" id="formTransaksi">
                    @csrf

                    <!-- BAGIAN 1: PILIHAN PAKET LAYANAN DENGAN FOTO / KARTU TERPISAH -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold fs-5 mb-0 text-dark">
                                <i class="bi bi-grid-fill text-primary me-1"></i> Langkah 1: Pilih Paket Layanan Laundry
                            </label>
                            <span class="text-muted small">Klik salah satu kartu di bawah</span>
                        </div>

                        <!-- Grid Kartu Bergambar Dipisahkan: Reguler, Ekspres, Superkilat -->
                        <div class="row g-3">
                            @foreach($services as $srv)
                                @php
                                    $namaLower = strtolower($srv->nama_layanan);
                                    if(str_contains($namaLower, 'super')) {
                                        $gambar = asset('images/superkilat.svg');
                                        $borderClass = 'border-danger';
                                        $badgeBg = 'bg-danger';
                                        $badgeText = '5 JAM SELESAI';
                                    } elseif(str_contains($namaLower, 'ekspres') || str_contains($namaLower, 'express')) {
                                        $gambar = asset('images/ekspres.svg');
                                        $borderClass = 'border-warning';
                                        $badgeBg = 'bg-warning text-dark';
                                        $badgeText = '1-2 HARI';
                                    } else {
                                        $gambar = asset('images/reguler.svg');
                                        $borderClass = 'border-primary';
                                        $badgeBg = 'bg-primary';
                                        $badgeText = '3-4 HARI';
                                    }
                                    $isSelected = old('service_id') == $srv->id;
                                @endphp
                                <div class="col-md-4">
                                    <div class="card h-100 service-card shadow-sm {{ $isSelected ? (Auth::user()->isAdmin() ? 'selected' : 'selected-kasir') : '' }}" 
                                         id="card-service-{{ $srv->id }}"
                                         onclick="pilihLayanan('{{ $srv->id }}', '{{ $srv->tarif_per_kg }}', '{{ $srv->nama_layanan }}')">
                                        <div class="position-relative overflow-hidden rounded-top" style="height: 140px; background-color: #0f172a;">
                                            <img src="{{ $gambar }}" alt="{{ $srv->nama_layanan }}" class="w-100 h-100" style="object-fit: cover;">
                                            <span class="position-absolute top-0 end-0 m-2 badge {{ $badgeBg }} shadow">
                                                <i class="bi bi-lightning-charge-fill me-1"></i>{{ $badgeText }}
                                            </span>
                                        </div>
                                        <div class="card-body text-center p-3">
                                            <h5 class="fw-bold mb-1 text-dark">{{ $srv->nama_layanan }}</h5>
                                            <p class="text-muted small mb-2"><i class="bi bi-clock me-1"></i> {{ $srv->estimasi_waktu }}</p>
                                            <div class="fw-bold fs-5 text-success">
                                                Rp {{ number_format($srv->tarif_per_kg, 0, ',', '.') }} <span class="small text-muted fs-6">/kg</span>
                                            </div>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm {{ $isSelected ? 'btn-success' : 'btn-outline-primary' }} w-100 rounded-pill btn-pilih-indicator" id="btn-indicator-{{ $srv->id }}">
                                                    {{ $isSelected ? '✓ Terpilih' : 'Pilih Layanan Ini' }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Dropdown Hidden Input yang terikat dengan Form -->
                        <div class="mt-3">
                            <label for="service_id" class="form-label small fw-semibold text-muted">Layanan Terpilih:</label>
                            <select class="form-select @error('service_id') is-invalid @enderror" id="service_id" name="service_id" required>
                                <option value="" data-tarif="0">-- Klik Salah Satu Kartu di Atas --</option>
                                @foreach($services as $srv)
                                    <option value="{{ $srv->id }}" data-tarif="{{ $srv->tarif_per_kg }}" {{ old('service_id') == $srv->id ? 'selected' : '' }}>
                                        {{ $srv->nama_layanan }} (Rp {{ number_format($srv->tarif_per_kg, 0, ',', '.') }}/kg)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- BAGIAN 2: DATA PELANGGAN & BERAT CUCIAN -->
                    <div class="mb-4">
                        <label class="form-label fw-bold fs-5 mb-3 text-dark">
                            <i class="bi bi-person-lines-fill text-primary me-1"></i> Langkah 2: Data Pelanggan & Timbangan
                        </label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_pelanggan" class="form-label fw-semibold">Nama Pelanggan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control @error('nama_pelanggan') is-invalid @enderror" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Nama lengkap pelanggan" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label fw-semibold">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="berat_kg" class="form-label fw-semibold">Berat Pakaian (Kg) <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <input type="number" step="0.1" min="0.1" class="form-control text-center fw-bold @error('berat_kg') is-invalid @enderror" id="berat_kg" name="berat_kg" value="{{ old('berat_kg', 1.0) }}" placeholder="1.0" required>
                                    <span class="input-group-text fw-bold">Kg</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="status_pembayaran" class="form-label fw-semibold">Status Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg @error('status_pembayaran') is-invalid @enderror" id="status_pembayaran" name="status_pembayaran" required>
                                    <option value="Lunas" {{ old('status_pembayaran') === 'Lunas' ? 'selected' : '' }}>Lunas (Dibayar di Depan)</option>
                                    <option value="Belum Lunas" {{ old('status_pembayaran') === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas (Bayar Saat Ambil)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="kode_transaksi" class="form-label fw-semibold">No. Nota / Kode TRX</label>
                                <input type="text" class="form-control form-control-lg bg-light text-muted fw-bold" id="kode_transaksi" name="kode_transaksi" value="{{ old('kode_transaksi', $autoCode) }}" readonly>
                            </div>
                            <div class="col-12">
                                <label for="catatan" class="form-label fw-semibold">Catatan Khusus Cucian</label>
                                <input type="text" class="form-control" id="catatan" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Baju putih dipisahkan, pewangi mawar, jangan disetrika kancing">
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: TOTAL RINCIAN REALTIME & SUBMIT -->
                    <div class="card bg-light border-0 p-4 rounded-3 text-center my-4">
                        <div class="row align-items-center">
                            <div class="col-md-6 text-md-start mb-3 mb-md-0">
                                <div class="text-muted small text-uppercase fw-semibold">Paket Terpilih</div>
                                <h4 class="fw-bold text-dark mb-0" id="displayNamaLayanan">Belum Memilih Layanan</h4>
                                <small class="text-muted" id="displayTarifInfo">-</small>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <div class="text-muted small text-uppercase fw-semibold">Total Biaya Cucian</div>
                                <h1 class="fw-bold text-success mb-0" id="displayTotal">Rp 0</h1>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
                        </a>
                        <button type="submit" class="btn {{ Auth::user()->isAdmin() ? 'btn-primary' : 'btn-success' }} btn-lg fw-bold px-5 shadow">
                            <i class="bi bi-printer me-1"></i> Cetak & Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const serviceSelect = document.getElementById('service_id');
    const beratInput = document.getElementById('berat_kg');
    const displayTotal = document.getElementById('displayTotal');
    const displayNamaLayanan = document.getElementById('displayNamaLayanan');
    const displayTarifInfo = document.getElementById('displayTarifInfo');
    const isKasir = {{ Auth::user()->isKasir() ? 'true' : 'false' }};

    function pilihLayanan(id, tarif, nama) {
        serviceSelect.value = id;
        
        // Update styling kartu aktif
        document.querySelectorAll('.service-card').forEach(c => {
            c.classList.remove('selected', 'selected-kasir');
        });
        document.querySelectorAll('.btn-pilih-indicator').forEach(b => {
            b.classList.remove('btn-success');
            b.classList.add('btn-outline-primary');
            b.innerText = 'Pilih Layanan Ini';
        });

        const activeCard = document.getElementById('card-service-' + id);
        const activeBtn = document.getElementById('btn-indicator-' + id);
        if (activeCard) {
            activeCard.classList.add(isKasir ? 'selected-kasir' : 'selected');
        }
        if (activeBtn) {
            activeBtn.classList.remove('btn-outline-primary');
            activeBtn.classList.add('btn-success');
            activeBtn.innerText = '✓ Terpilih';
        }

        hitungTotal();
    }

    function hitungTotal() {
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const tarif = parseFloat(selectedOption?.getAttribute('data-tarif')) || 0;
        const berat = parseFloat(beratInput.value) || 0;
        const total = Math.round(tarif * berat);

        if (selectedOption && selectedOption.value !== "") {
            displayNamaLayanan.innerText = selectedOption.text.split('(')[0].trim();
            displayTarifInfo.innerText = 'Tarif: Rp ' + tarif.toLocaleString('id-ID') + '/kg × ' + berat + ' kg';
        } else {
            displayNamaLayanan.innerText = 'Belum Memilih Layanan';
            displayTarifInfo.innerText = 'Silakan klik salah satu kartu paket di atas';
        }

        displayTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    serviceSelect.addEventListener('change', function() {
        const opt = serviceSelect.options[serviceSelect.selectedIndex];
        if (opt && opt.value) {
            pilihLayanan(opt.value, opt.getAttribute('data-tarif'), opt.text);
        } else {
            hitungTotal();
        }
    });

    beratInput.addEventListener('input', hitungTotal);

    // Inisialisasi awal saat load
    if (serviceSelect.value) {
        const opt = serviceSelect.options[serviceSelect.selectedIndex];
        pilihLayanan(serviceSelect.value, opt.getAttribute('data-tarif'), opt.text);
    } else {
        // Otomatis pilih yang pertama jika belum ada pilihan
        if (serviceSelect.options.length > 1) {
            const firstOpt = serviceSelect.options[1];
            pilihLayanan(firstOpt.value, firstOpt.getAttribute('data-tarif'), firstOpt.text);
        }
    }
</script>
@endsection
