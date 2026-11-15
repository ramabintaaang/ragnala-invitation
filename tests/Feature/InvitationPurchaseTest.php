<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Invitation;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationPurchaseTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;
    private Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $category = TemplateCategory::create([
            'name' => 'Pernikahan',
            'slug' => 'wedding',
        ]);

        $this->template = Template::create([
            'category_id'       => $category->id,
            'name'              => 'Asmaraloka',
            'slug'              => 'asmaraloka',
            'price'             => 75000,
            'active_days'       => 365,
            'is_active'         => true,
            'supported_modules' => ['events', 'rsvp'],
        ]);

        $this->customer = User::create([
            'name'     => 'Customer Test',
            'email'    => 'customer@test.com',
            'password' => bcrypt('password'),
            'role'     => 'customer',
        ]);
    }

    public function test_customer_with_sufficient_balance_can_purchase_invitation(): void
    {
        Wallet::create([
            'user_id' => $this->customer->id,
            'balance' => 100000,
        ]);

        $response = $this->actingAs($this->customer)
            ->post(route('customer.invitations.store'), [
                'template_id' => $this->template->id,
                'title'       => 'Pernikahan Budi & Ani',
            ]);

        $response->assertRedirect(route('customer.invitations.index'));

        // Cek saldo berkurang
        $this->assertDatabaseHas('wallets', [
            'user_id' => $this->customer->id,
            'balance' => 25000,
        ]);

        // Cek undangan terbuat dengan harga beli tersimpan dan masa aktif 365 hari
        $invitation = Invitation::where('user_id', $this->customer->id)->first();
        $this->assertNotNull($invitation);
        $this->assertEquals(75000, $invitation->price_paid);
        $this->assertEquals('draft', $invitation->status);
        $this->assertNotNull($invitation->purchased_at);
        $this->assertNotNull($invitation->expires_at);

        // Cek mutasi saldo dicatat
        $this->assertDatabaseHas('wallet_transactions', [
            'wallet_id'      => $this->customer->wallet->id,
            'type'           => 'purchase',
            'amount'         => 75000,
            'balance_before' => 100000,
            'balance_after'  => 25000,
        ]);
    }

    public function test_customer_with_insufficient_balance_cannot_purchase_invitation(): void
    {
        Wallet::create([
            'user_id' => $this->customer->id,
            'balance' => 50000, // Kurang dari 75000
        ]);

        $response = $this->actingAs($this->customer)
            ->post(route('customer.invitations.store'), [
                'template_id' => $this->template->id,
                'title'       => 'Pernikahan Budi & Ani',
            ]);

        $response->assertSessionHasErrors('purchase');

        // Saldo tidak berkurang
        $this->assertDatabaseHas('wallets', [
            'user_id' => $this->customer->id,
            'balance' => 50000,
        ]);

        // Undangan tidak terbuat
        $this->assertDatabaseCount('invitations', 0);
    }
}
