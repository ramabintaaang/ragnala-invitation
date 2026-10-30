<?php

namespace Tests\Feature;

use App\Models\TopupRequest;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTopupTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Wallet $wallet;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        $this->customer = User::create([
            'name'     => 'Customer Test',
            'email'    => 'customer@test.com',
            'password' => bcrypt('password'),
            'role'     => 'customer',
        ]);

        $this->wallet = Wallet::create([
            'user_id' => $this->customer->id,
            'balance' => 0,
        ]);
    }

    public function test_customer_cannot_access_admin_topup_panel(): void
    {
        $response = $this->actingAs($this->customer)->get('/admin/topups');

        // Middleware EnsureRole otomatis me-redirect customer ke dashboard customer
        $response->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_approve_topup_request_atomically(): void
    {
        $topup = TopupRequest::create([
            'user_id'     => $this->customer->id,
            'amount'      => 100000,
            'proof_image' => 'private/topups/dummy.jpg',
            'status'      => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.topups.approve', $topup));

        $response->assertRedirect(route('admin.topups.index'));

        // Status berubah menjadi approved
        $this->assertDatabaseHas('topup_requests', [
            'id'     => $topup->id,
            'status' => 'approved',
        ]);

        // Saldo dompet bertambah
        $this->assertDatabaseHas('wallets', [
            'user_id' => $this->customer->id,
            'balance' => 100000,
        ]);

        // Mutasi saldo tercatat
        $this->assertDatabaseHas('wallet_transactions', [
            'wallet_id'      => $this->wallet->id,
            'type'           => 'topup',
            'amount'         => 100000,
            'balance_before' => 0,
            'balance_after'  => 100000,
        ]);
    }

    public function test_admin_can_reject_topup_request(): void
    {
        $topup = TopupRequest::create([
            'user_id'     => $this->customer->id,
            'amount'      => 50000,
            'proof_image' => 'private/topups/dummy.jpg',
            'status'      => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.topups.reject', $topup), [
                'admin_notes' => 'Bukti transfer buram dan tidak terbaca.',
            ]);

        $response->assertRedirect(route('admin.topups.index'));

        // Status rejected
        $this->assertDatabaseHas('topup_requests', [
            'id'          => $topup->id,
            'status'      => 'rejected',
            'admin_notes' => 'Bukti transfer buram dan tidak terbaca.',
        ]);

        // Saldo dompet tidak bertambah
        $this->assertDatabaseHas('wallets', [
            'user_id' => $this->customer->id,
            'balance' => 0,
        ]);
    }
}
