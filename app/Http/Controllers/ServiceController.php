<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount('transactions')->latest()->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'tarif_per_kg' => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        Service::create($validated);

        return redirect()->route('services.index')->with('success', 'Layanan laundry baru berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'tarif_per_kg' => 'required|numeric|min:0',
            'estimasi_waktu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')->with('success', 'Data layanan laundry berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $nama = $service->nama_layanan;
        $service->delete();

        return redirect()->route('services.index')->with('success', "Layanan '{$nama}' berhasil dihapus.");
    }
}
