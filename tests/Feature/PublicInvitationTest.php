<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicInvitationTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $invitation;
    private Guest $guest;

    protected function setUp(): void
    {
        parent::setUp();

        $customer = User::create([
            'name'     => 'Customer Test',
            'email'    => 'cust@test.com',
            'password' => bcrypt('password'),
            'role'     => 'customer',
        ]);

        $category = TemplateCategory::create([
            'name' => 'Pernikahan',
            'slug' => 'wedding',
        ]);

        $template = Template::create([
            'category_id'       => $category->id,
            'name'              => 'Asmaraloka',
            'slug'              => 'asmaraloka',
            'price'             => 75000,
            'active_days'       => 365,
            'is_active'         => true,
            'supported_modules' => ['events', 'rsvp', 'wishes'],
        ]);

        $this->invitation = Invitation::create([
            'user_id'      => $customer->id,
            'template_id'  => $template->id,
            'title'        => 'The Wedding of Kaesang & Erina',
            'slug'         => 'kaesang-erina-test',
            'status'       => 'published',
            'price_paid'   => 75000,
            'purchased_at' => now(),
            'expires_at'   => now()->addYear(),
        ]);

        $this->guest = Guest::create([
            'invitation_id' => $this->invitation->id,
            'code'          => 'GUEST-001',
            'name'          => 'Bpk. Ahmad Subarjo',
            'max_seats'     => 2,
        ]);
    }

    public function test_published_invitation_is_publicly_accessible(): void
    {
        $response = $this->get('/u/' . $this->invitation->slug . '?code=' . $this->guest->code);

        $response->assertStatus(200);
        $response->assertSee('Bpk. Ahmad Subarjo');
    }

    public function test_draft_invitation_is_not_publicly_accessible(): void
    {
        $this->invitation->update(['status' => 'draft']);

        $response = $this->get('/u/' . $this->invitation->slug);

        $response->assertStatus(404);
    }

    public function test_expired_invitation_is_not_publicly_accessible(): void
    {
        $this->invitation->update([
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->get('/u/' . $this->invitation->slug);

        $response->assertStatus(403);
    }

    public function test_guest_can_submit_rsvp_via_api(): void
    {
        $response = $this->postJson('/u/' . $this->invitation->slug . '/rsvp', [
            'sender_name'       => 'Bpk. Ahmad Subarjo',
            'attendance_status' => 'attending',
            'total_guests'      => 2,
            'notes'             => 'Semoga berbahagia',
            'guest_code'        => $this->guest->code,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('rsvps', [
            'invitation_id'     => $this->invitation->id,
            'guest_id'          => $this->guest->id,
            'sender_name'       => 'Bpk. Ahmad Subarjo',
            'attendance_status' => 'attending',
            'total_guests'      => 2,
        ]);
    }

    public function test_public_can_submit_wish_sanitized_against_xss(): void
    {
        $xssPayload = '<script>alert("hacked")</script>Semoga Samawa!';

        $response = $this->postJson('/u/' . $this->invitation->slug . '/wish', [
            'sender_name' => 'Fulan',
            'message'     => $xssPayload,
            'guest_code'  => $this->guest->code,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        // Cek bahwa payload disanitasi dan script tag tidak disimpan mentah
        $this->assertDatabaseMissing('wishes', [
            'message' => $xssPayload,
        ]);

        $this->assertDatabaseHas('wishes', [
            'sender_name' => 'Fulan',
            'message'     => e($xssPayload),
        ]);
    }

    public function test_flagship_asmaraloka_template_is_publicly_accessible(): void
    {
        $luxuryCat = TemplateCategory::firstOrCreate(
            ['slug' => 'luxury'],
            ['name' => 'Luxury', 'description' => 'Seri Luxury']
        );

        $asmaralokaTpl = Template::firstOrCreate(
            ['slug' => 'asmaraloka'],
            [
                'category_id'       => $luxuryCat->id,
                'name'              => 'Asmaraloka',
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['events', 'rsvp', 'wishes', 'video'],
            ]
        );

        $asmaralokaInv = Invitation::create([
            'user_id'      => $this->invitation->user_id,
            'template_id'  => $asmaralokaTpl->id,
            'title'        => 'The Wedding of Rama & Shinta',
            'slug'         => 'asmaraloka-test',
            'status'       => 'published',
            'price_paid'   => 99000,
            'purchased_at' => now(),
            'expires_at'   => now()->addYear(),
        ]);

        $response = $this->get('/u/' . $asmaralokaInv->slug);

        $response->assertStatus(200);
        $response->assertSee('The Wedding of Rama & Shinta');
    }

    public function test_public_can_view_template_demo_preview_without_account(): void
    {
        $response = $this->get('/demo/asmaraloka?to=Bpk.+Budi+Santoso');

        $response->assertStatus(200);
        $response->assertSee('The Wedding of Kaesang & Erina');
        $response->assertSee('Bpk. Budi Santoso');
        $response->assertSee('Demo:');
        $response->assertSee('Gunakan Template Ini');
    }

    public function test_public_can_submit_simulated_rsvp_and_wish_on_demo_preview(): void
    {
        $rsvpRes = $this->postJson('/demo/asmaraloka/rsvp', [
            'sender_name'       => 'Tamu Tester',
            'attendance_status' => 'attending',
            'total_guests'      => 2,
        ]);

        $rsvpRes->assertStatus(200);
        $rsvpRes->assertJson(['status' => 'success']);

        $wishRes = $this->postJson('/demo/asmaraloka/wish', [
            'sender_name' => 'Tamu Tester',
            'message'     => 'Selamat menempuh hidup baru!',
        ]);

        $wishRes->assertStatus(200);
        $wishRes->assertJson(['status' => 'success']);
    }

    public function test_public_can_view_renjana_template_demo_preview(): void
    {
        $category = TemplateCategory::firstOrCreate(['slug' => 'wedding'], ['name' => 'Pernikahan']);
        Template::create([
            'category_id'       => $category->id,
            'name'              => 'Renjana',
            'slug'              => 'renjana',
            'price'             => 149000,
            'active_days'       => 365,
            'is_active'         => true,
            'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'rsvp', 'wishes', 'music', 'video'],
        ]);

        $response = $this->get('/demo/renjana?to=Sahabat+Kaesang+Erina');

        $response->assertStatus(200);
        $response->assertSee('The Wedding of Kaesang & Erina');
        $response->assertSee('Sahabat Kaesang Erina');
        $response->assertSee('Buka Undangan');
    }

    public function test_non_existent_template_demo_returns_404(): void
    {
        $response = $this->get('/demo/sekar-aby');

        $response->assertStatus(404);
    }

    public function test_public_invitation_respects_section_visibility(): void
    {
        $this->invitation->update([
            'custom_config' => [
                'sections' => [
                    'gallery' => false,
                    'gift'    => false,
                ],
            ],
        ]);

        $response = $this->get('/u/' . $this->invitation->slug . '?code=' . $this->guest->code);

        $response->assertStatus(200);
        $response->assertDontSee('Galeri Momen');
        $response->assertDontSee('Tanda Kasih');
    }

    public function test_public_can_view_nilanjana_template_demo_preview(): void
    {
        $category = TemplateCategory::firstOrCreate(['slug' => 'wedding'], ['name' => 'Pernikahan']);
        Template::firstOrCreate(
            ['slug' => 'nilanjana'],
            [
                'category_id'       => $category->id,
                'name'              => 'Nilanjana',
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'rsvp', 'wishes', 'music', 'video'],
            ]
        );

        $response = $this->get('/demo/nilanjana?to=Bpk.+Pratikno+dan+Ibu');

        $response->assertStatus(200);
        $response->assertSee('The Wedding of Kaesang & Erina');
        $response->assertSee('Bpk. Pratikno dan Ibu');
        $response->assertSee('Buka Undangan');
        $response->assertSee('Nilanjana');
        $response->assertSee('motion.mp4');
        $response->assertSee('nilMotionVideo');
    }

    public function test_public_can_view_published_invitation_with_nilanjana_template(): void
    {
        $category = TemplateCategory::firstOrCreate(['slug' => 'wedding'], ['name' => 'Pernikahan']);
        $template = Template::firstOrCreate(
            ['slug' => 'nilanjana'],
            [
                'category_id'       => $category->id,
                'name'              => 'Nilanjana',
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'rsvp', 'wishes', 'music', 'video'],
            ]
        );

        $invitation = Invitation::create([
            'user_id'      => $this->invitation->user_id,
            'template_id'  => $template->id,
            'title'        => 'The Wedding of Kaesang & Erina',
            'slug'         => 'nilanjana-wedding-test',
            'status'       => 'published',
            'price_paid'   => 99000,
            'purchased_at' => now(),
            'expires_at'   => now()->addYear(),
        ]);

        $response = $this->get('/u/' . $invitation->slug);

        $response->assertStatus(200);
        $response->assertSee('The Wedding of Kaesang & Erina');
        $response->assertSee('Buka Undangan');
        $response->assertSee('Akad Nikah');
    }

    public function test_public_can_view_arunika_template_demo_preview(): void
    {
        $category = TemplateCategory::firstOrCreate(['slug' => 'wedding'], ['name' => 'Pernikahan']);
        Template::firstOrCreate(
            ['slug' => 'arunika'],
            [
                'category_id'       => $category->id,
                'name'              => 'Arunika',
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'rsvp', 'wishes', 'music', 'video'],
            ]
        );

        $response = $this->get('/demo/arunika?to=Bpk.+Prabowo+Subianto');

        $response->assertStatus(200);
        $response->assertSee('The Wedding of Kaesang & Erina');
        $response->assertSee('Bpk. Prabowo Subianto');
        $response->assertSee('Buka Undangan');
        $response->assertSee('Kepada Yth. Bapak/Ibu/Saudara/i:');
        $response->assertSee('guestSection');
        $response->assertSee('desktop-split-layout');
    }

    public function test_public_can_view_gitasmara_template_demo_preview(): void
    {
        $category = TemplateCategory::firstOrCreate(['slug' => 'wedding'], ['name' => 'Pernikahan']);
        Template::firstOrCreate(
            ['slug' => 'gitasmara'],
            [
                'category_id'       => $category->id,
                'name'              => 'Gitasmara',
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'rsvp', 'wishes', 'music', 'video'],
            ]
        );

        $response = $this->get('/demo/gitasmara?to=Bpk.+Prabowo+Subianto');

        $response->assertStatus(200);
        $response->assertSee('The Wedding of Kaesang & Erina');
        $response->assertSee('Gitasmara');
        $response->assertSee('Bpk. Prabowo Subianto');
        $response->assertSee('Buka Undangan');
        $response->assertSee('Kepada Yth. Bapak/Ibu/Saudara/i:');
        $response->assertSee('guestSection');
        $response->assertSee('welcomingMotion');
        $response->assertSee('introVideo');
        $response->assertSee('Studio Kreasi');
        $response->assertSee('The Loving Couple');
        $response->assertSee('Our Symphony');
        $response->assertSee('Captured Memories');
    }

    public function test_public_can_view_purchased_gitasmara_invitation(): void
    {
        $category = TemplateCategory::firstOrCreate(['slug' => 'wedding'], ['name' => 'Pernikahan']);
        $template = Template::firstOrCreate(
            ['slug' => 'gitasmara'],
            [
                'category_id'       => $category->id,
                'name'              => 'Gitasmara',
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'rsvp', 'wishes', 'music', 'video'],
            ]
        );

        $invitation = Invitation::create([
            'user_id'      => $this->invitation->user_id,
            'template_id'  => $template->id,
            'title'        => 'The Wedding of Kaesang & Erina',
            'slug'         => 'gitasmara-wedding-test',
            'status'       => 'published',
            'price_paid'   => 99000,
            'purchased_at' => now(),
            'expires_at'   => now()->addYear(),
        ]);

        $response = $this->get('/u/' . $invitation->slug);

        $response->assertStatus(200);
        $response->assertSee('The Wedding of Kaesang & Erina');
        $response->assertSee('Buka Undangan');
        $response->assertSee('Akad Nikah');
        $response->assertSee('Studio Kreasi');
    }
}


