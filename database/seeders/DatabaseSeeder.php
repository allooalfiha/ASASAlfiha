<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin & Kasir (Update/Create agar selalu cocok dengan info di login form)
        $admin = User::updateOrCreate(
            ['email' => 'admin@laundry.com'],
            [
                'name' => 'Administrator Laundry',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $kasir = User::updateOrCreate(
            ['email' => 'kasir@laundry.com'],
            [
                'name' => 'Kasir Laundry',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
            ]
        );

        // Buat alias juga jika sebelumnya login menggunakan admin12 / kasir12
        User::updateOrCreate(
            ['email' => 'admin12@laundry.com'],
            [
                'name' => 'Administrator Laundry',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir12@laundry.com'],
            [
                'name' => 'Kasir Laundry',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
            ]
        );

        // 2. Data Master Layanan sesuai permintaan user (Update/Create agar tidak hilang)
        $reguler = Service::updateOrCreate(
            ['nama_layanan' => 'Reguler'],
            [
                'tarif_per_kg' => 7000,
                'estimasi_waktu' => '3-4 hari',
                'deskripsi' => 'Layanan cuci lipat standar ekonomis (3-4 hari)',
            ]
        );

        $ekspres = Service::updateOrCreate(
            ['nama_layanan' => 'Ekspres'],
            [
                'tarif_per_kg' => 12000,
                'estimasi_waktu' => '1-2 hari',
                'deskripsi' => 'Layanan cepat pakaian bersih wangi (1-2 hari)',
            ]
        );

        $superkilat = Service::updateOrCreate(
            ['nama_layanan' => 'Superkilat'],
            [
                'tarif_per_kg' => 25000,
                'estimasi_waktu' => '5 jam selesai',
                'deskripsi' => 'Layanan prioritas cepat (5 jam selesai)',
            ]
        );

        // 3. Data Transaksi Awal untuk demo
        Transaction::firstOrCreate(
            ['kode_transaksi' => 'TRX-20261127-001'],
            [
                'nama_pelanggan' => 'Budi Santoso',
                'no_hp' => '081234567890',
                'service_id' => $reguler->id,
                'berat_kg' => 3.5,
                'total_biaya' => 3.5 * 7000,
                'status' => 'Proses',
                'status_pembayaran' => 'Lunas',
                'user_id' => $kasir->id,
                'catatan' => 'Baju kemeja putih tolong dipisahkan',
            ]
        );

        Transaction::firstOrCreate(
            ['kode_transaksi' => 'TRX-20261127-002'],
            [
                'nama_pelanggan' => 'Siti Aminah',
                'no_hp' => '089876543210',
                'service_id' => $ekspres->id,
                'berat_kg' => 2.0,
                'total_biaya' => 2.0 * 12000,
                'status' => 'Selesai',
                'status_pembayaran' => 'Lunas',
                'user_id' => $kasir->id,
                'catatan' => 'Pewangi lavender',
            ]
        );

        Transaction::firstOrCreate(
            ['kode_transaksi' => 'TRX-20261127-003'],
            [
                'nama_pelanggan' => 'Ahmad Fauzi',
                'no_hp' => '085211223344',
                'service_id' => $superkilat->id,
                'berat_kg' => 1.5,
                'total_biaya' => 1.5 * 25000,
                'status' => 'Proses',
                'status_pembayaran' => 'Lunas',
                'user_id' => $admin->id,
                'catatan' => 'Selesai sore jam 5',
            ]
        );
    }
}
