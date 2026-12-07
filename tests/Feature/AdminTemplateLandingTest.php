<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTemplateLandingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private TemplateCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->admin = User::create([
            'name'              => 'Admin Ragnala',
            'email'             => 'admin@ragnala.test',
            'password'          => bcrypt('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->customer = User::create([
            'name'              => 'Customer Biasa',
            'email'             => 'customer@ragnala.test',
            'password'          => bcrypt('password'),
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);

        $this->category = TemplateCategory::create([
            'name'       => 'Adat & Budaya',
            'slug'       => 'adat-budaya',
            'sort_order' => 1,
        ]);
    }

    public function test_non_admin_cannot_access_admin_templates_panel(): void
    {
        $this->actingAs($this->customer)
            ->get(route('admin.templates.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_create_update_and_toggle_template_synced_to_landing(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.templates.index'))
            ->assertStatus(200)
            ->assertSee('Katalog Template &amp; Landing Page', false);

        // Create template
        $createRes = $this->actingAs($this->admin)
            ->post(route('admin.templates.store'), [
                'category_id'      => $this->category->id,
                'name'             => 'Sekar Wangi',
                'slug'             => 'sekar-wangi',
                'price'            => 129000,
                'active_days'      => 365,
                'landing_category' => 'adat',
                'tag'              => 'Jawa Klasik',
                'series'           => 'Royal Heritage',
                'description'      => 'Tema pernikahan adat Jawa elegan.',
                'features_text'    => 'Split-Screen Desktop, Wedding Photobooth',
                'is_active'        => '1',
                'is_premium'       => '1',
            ]);
        $createRes->assertRedirect();

        $template = Template::where('slug', 'sekar-wangi')->firstOrFail();
        $this->assertEquals(129000, (int) $template->price);
        $this->assertTrue($template->is_active);

        // Landing page bootstrap payload includes the active template
        $landingRes = $this->get('/');
        $landingRes->assertStatus(200);
        $landingRes->assertSee('Sekar Wangi', false);
        $landingRes->assertSee('Rp 129.000', false);

        // Update template price
        $this->actingAs($this->admin)
            ->put(route('admin.templates.update', $template), [
                'category_id'      => $this->category->id,
                'name'             => 'Sekar Wangi Gold',
                'slug'             => 'sekar-wangi',
                'price'            => 159000,
                'active_days'      => 365,
                'landing_category' => 'adat',
                'is_active'        => '1',
            ])
            ->assertRedirect();

        $template->refresh();
        $this->assertEquals('Sekar Wangi Gold', $template->name);
        $this->assertEquals(159000, (int) $template->price);

        // Toggle inactive -> excluded from landing bootstrap
        $this->actingAs($this->admin)
            ->post(route('admin.templates.toggle', $template))
            ->assertRedirect();

        $template->refresh();
        $this->assertFalse($template->is_active);

        $landingHidden = $this->get('/');
        $landingHidden->assertStatus(200);
        $landingHidden->assertDontSee('Sekar Wangi Gold', false);
    }

    public function test_admin_can_update_landing_settings_for_concierge_whatsapp(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.landing-settings.update'), [
                'whatsapp_number'    => '0819-9988-7766',
                'concierge_price'    => 175000,
                'concierge_title'    => 'Paket Terima Jadi VIP',
                'concierge_subtitle' => 'Semua diurus admin sampai siap sebar.',
                'diy_title'          => 'Paket Mandiri DIY',
                'diy_subtitle'       => 'Kelola mandiri lewat dashboard.',
                'hero_kicker'        => 'Undangan Pernikahan Eksklusif',
            ])
            ->assertRedirect();

        $landing = $this->get('/');
        $landing->assertStatus(200);
        $landing->assertSee('6281999887766', false);
        $landing->assertSee('175000', false);
        $landing->assertSee('Paket Terima Jadi VIP', false);
    }
}
