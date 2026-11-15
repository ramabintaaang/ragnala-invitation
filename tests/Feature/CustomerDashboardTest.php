<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_customer_can_visit_dashboard(): void
    {
        $user = User::factory()->create([
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);

        Wallet::create([
            'user_id' => $user->id,
            'balance' => 500000,
        ]);

        $category = TemplateCategory::create([
            'name' => 'Luxury',
            'slug' => 'luxury',
        ]);

        Template::create([
            'category_id'       => $category->id,
            'name'              => 'Asmaraloka',
            'slug'              => 'asmaraloka',
            'price'             => 99000,
            'active_days'       => 365,
            'is_active'         => true,
            'is_premium'        => true,
            'supported_modules' => ['events', 'rsvp'],
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Saldo Dompet');
        $response->assertSee('500.000');
        $response->assertSee('Asmaraloka');
    }

    public function test_guest_cannot_visit_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_can_visit_create_invitation_page(): void
    {
        $user = User::factory()->create([
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);

        $category = TemplateCategory::create([
            'name' => 'Royal',
            'slug' => 'royal',
        ]);

        Template::create([
            'category_id'       => $category->id,
            'name'              => 'Asmaraloka',
            'slug'              => 'asmaraloka',
            'price'             => 99000,
            'active_days'       => 365,
            'is_active'         => true,
            'is_premium'        => true,
            'supported_modules' => ['events', 'rsvp', 'wishes'],
        ]);

        $response = $this->actingAs($user)->get(route('customer.invitations.create'));

        $response->assertStatus(200);
        $response->assertSee('Pilih Template');
        $response->assertSee('Asmaraloka');
    }

    public function test_customer_dashboard_displays_realtime_data_for_multiple_invitations_and_no_recent_activity(): void
    {
        $user = User::factory()->create([
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);

        Wallet::create([
            'user_id' => $user->id,
            'balance' => 250000,
        ]);

        $category = TemplateCategory::create([
            'name' => 'Royal',
            'slug' => 'royal-test',
        ]);

        $template = Template::create([
            'category_id'       => $category->id,
            'name'              => 'Asmaraloka',
            'slug'              => 'asmaraloka-test',
            'price'             => 99000,
            'active_days'       => 365,
            'is_active'         => true,
            'is_premium'        => true,
            'supported_modules' => ['events', 'rsvp', 'wishes'],
        ]);

        // Create 2 invitations for this 1 customer account
        $invitation1 = \App\Models\Invitation::create([
            'user_id'      => $user->id,
            'template_id'  => $template->id,
            'title'        => 'Pernikahan Kaesang & Erina',
            'slug'         => 'kaesang-erina-2026',
            'status'       => 'published',
            'price_paid'   => 99000,
            'purchased_at' => now(),
            'expires_at'   => now()->addYear(),
        ]);

        $invitation2 = \App\Models\Invitation::create([
            'user_id'      => $user->id,
            'template_id'  => $template->id,
            'title'        => 'Syukuran Keluarga Kaesang',
            'slug'         => 'syukuran-keluarga-2026',
            'status'       => 'draft',
            'price_paid'   => 99000,
            'purchased_at' => now(),
            'expires_at'   => now()->addYear(),
        ]);

        // Add guests, RSVPs, and wishes
        \App\Models\Guest::create([
            'invitation_id' => $invitation1->id,
            'code'          => 'GUEST-01',
            'name'          => 'Bapak Joko',
        ]);
        \App\Models\Guest::create([
            'invitation_id' => $invitation1->id,
            'code'          => 'GUEST-02',
            'name'          => 'Ibu Iriana',
        ]);

        \App\Models\Rsvp::create([
            'invitation_id'     => $invitation1->id,
            'sender_name'       => 'Bapak Joko',
            'attendance_status' => 'attending',
            'total_guests'      => 2,
        ]);

        \App\Models\Wish::create([
            'invitation_id' => $invitation1->id,
            'sender_name'   => 'Sahabat Sejati',
            'message'       => 'Selamat berbahagia selalu!',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        // Realtime counts
        $response->assertSee('Pernikahan Kaesang & Erina');
        $response->assertSee('Syukuran Keluarga Kaesang');
        $response->assertSee('/u/kaesang-erina-2026');
        $response->assertSee('/u/syukuran-keluarga-2026');

        // Recent activity must NOT be present
        $response->assertDontSee('Aktivitas Terbaru');
    }

    public function test_sidebar_active_classes_match_current_url(): void
    {
        $user = User::factory()->create([
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);

        Wallet::create([
            'user_id' => $user->id,
            'balance' => 100000,
        ]);

        // 1. Visit Dashboard
        $dashRes = $this->actingAs($user)->get(route('dashboard'));
        $dashRes->assertStatus(200);
        $this->assertStringContainsString('class="nav-item active"', $dashRes->getContent());

        // 2. Visit Beli Template (/dashboard/invitations/create)
        $createRes = $this->actingAs($user)->get(route('customer.invitations.create'));
        $createRes->assertStatus(200);
        // Beli Template must be active, Undangan Saya must NOT be active
        $this->assertMatchesRegularExpression('/href="[^"]*dashboard\/invitations\/create"[^>]*class="nav-item active"/i', $createRes->getContent());

        // 3. Visit Wallet (/dashboard/wallet)
        $walletRes = $this->actingAs($user)->get(route('customer.wallet.index'));
        $walletRes->assertStatus(200);
        $this->assertMatchesRegularExpression('/href="[^"]*dashboard\/wallet"[^>]*class="nav-item active"/i', $walletRes->getContent());
    }
}
