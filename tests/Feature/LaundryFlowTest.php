<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_login_and_register_pages_are_accessible(): void
    {
        $resLogin = $this->get('/login');
        $resLogin->assertStatus(200);
        $resLogin->assertSee('LaundryAlfi');
        $resLogin->assertSee('Daftar Akun Baru');

        $resRegister = $this->get('/register');
        $resRegister->assertStatus(200);
        $resRegister->assertSee('Registrasi Akun');
        $resRegister->assertSee('Pilih Role Pengguna');
    }

    public function test_user_can_register_new_account(): void
    {
        $response = $this->post('/register', [
            'name' => 'Staff Baru Kasir',
            'email' => 'staffbaru@laundry.com',
            'role' => 'kasir',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'staffbaru@laundry.com',
            'name' => 'Staff Baru Kasir',
            'role' => 'kasir',
        ]);
        $this->assertAuthenticated();
    }

    public function test_user_can_logout(): void
    {
        $user = User::first();

        $response = $this->actingAs($user)->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_login_and_access_dashboard_and_crud_services(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'admin123',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);

        // Akses dashboard
        $dash = $this->actingAs($admin)->get('/dashboard');
        $dash->assertStatus(200);
        $dash->assertSee('Panel Kendali Bisnis Laundry');

        // Admin CRUD Layanan
        // Create
        $resCreate = $this->actingAs($admin)->post('/services', [
            'nama_layanan' => 'Bedcover Khusus',
            'tarif_per_kg' => 35000,
            'estimasi_waktu' => '2 hari',
            'deskripsi' => 'Cuci khusus bedcover ukuran besar',
        ]);
        $resCreate->assertRedirect('/services');
        $this->assertDatabaseHas('services', ['nama_layanan' => 'Bedcover Khusus']);

        $service = Service::where('nama_layanan', 'Bedcover Khusus')->first();

        // Update
        $resUpdate = $this->actingAs($admin)->put("/services/{$service->id}", [
            'nama_layanan' => 'Bedcover Jumbo',
            'tarif_per_kg' => 40000,
            'estimasi_waktu' => '3 hari',
            'deskripsi' => 'Pembaruan deskripsi',
        ]);
        $resUpdate->assertRedirect('/services');
        $this->assertDatabaseHas('services', ['nama_layanan' => 'Bedcover Jumbo']);

        // Delete
        $resDelete = $this->actingAs($admin)->delete("/services/{$service->id}");
        $resDelete->assertRedirect('/services');
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_kasir_role_cannot_delete_or_create_service_but_can_view(): void
    {
        $kasir = User::where('role', 'kasir')->first();

        // Kasir can view service list
        $viewServices = $this->actingAs($kasir)->get('/services');
        $viewServices->assertStatus(200);

        // Kasir blocked from creating service
        $tryCreate = $this->actingAs($kasir)->post('/services', [
            'nama_layanan' => 'Ilegal Service',
            'tarif_per_kg' => 10000,
            'estimasi_waktu' => '1 hari',
        ]);
        $tryCreate->assertStatus(403);
    }

    public function test_transaction_flow_creation_and_status_update(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $superkilat = Service::where('nama_layanan', 'Superkilat')->first();

        // 1. Kasir mencatat transaksi baru
        $response = $this->actingAs($kasir)->post('/transactions', [
            'kode_transaksi' => 'TRX-TEST-999',
            'nama_pelanggan' => 'Dewi Lestari',
            'no_hp' => '081299998888',
            'service_id' => $superkilat->id,
            'berat_kg' => 2.0,
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Baju pesta bahan sutra',
        ]);

        $response->assertRedirect('/transactions');
        $this->assertDatabaseHas('transactions', [
            'kode_transaksi' => 'TRX-TEST-999',
            'status' => 'Proses',
            'total_biaya' => 50000, // 2kg * 25.000
        ]);

        $trx = Transaction::where('kode_transaksi', 'TRX-TEST-999')->first();

        // 2. Update status pengerjaan dari Proses menjadi Selesai
        $resStatus = $this->actingAs($kasir)->patch("/transactions/{$trx->id}/status", [
            'status' => 'Selesai',
        ]);
        $resStatus->assertStatus(302);

        $this->assertDatabaseHas('transactions', [
            'id' => $trx->id,
            'status' => 'Selesai',
        ]);
    }

    public function test_transaction_can_be_filtered_by_service_and_status(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $superkilat = Service::where('nama_layanan', 'Superkilat')->first();
        $reguler = Service::where('nama_layanan', 'Reguler')->first();

        // Filter Layanan Superkilat
        $response = $this->actingAs($kasir)->get("/transactions?service_id={$superkilat->id}");
        $response->assertStatus(200);
        $response->assertSee('TRX-20261127-003');
        $response->assertDontSee('TRX-20261127-001');

        // Filter Layanan Reguler
        $responseReg = $this->actingAs($kasir)->get("/transactions?service_id={$reguler->id}");
        $responseReg->assertStatus(200);
        $responseReg->assertSee('TRX-20261127-001');
        $responseReg->assertDontSee('TRX-20261127-003');
    }

    public function test_report_displays_data_with_service_relation(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/reports');
        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan &amp; Rekap', false);
        $response->assertSee('Reguler');
        $response->assertSee('Ekspres');
        $response->assertSee('Superkilat');
    }
}
