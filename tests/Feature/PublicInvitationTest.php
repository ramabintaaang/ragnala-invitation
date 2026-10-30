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
            'name'              => 'Sekar & Aby',
            'slug'              => 'sekar-aby',
            'price'             => 75000,
            'active_days'       => 365,
            'is_active'         => true,
            'supported_modules' => ['events', 'rsvp', 'wishes'],
        ]);

        $this->invitation = Invitation::create([
            'user_id'      => $customer->id,
            'template_id'  => $template->id,
            'title'        => 'The Wedding of Sekar & Aby',
            'slug'         => 'sekar-aby-test',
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
}
