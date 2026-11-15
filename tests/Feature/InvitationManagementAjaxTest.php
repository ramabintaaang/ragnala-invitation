<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Gift;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationManagementAjaxTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $otherUser;
    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();

        $category = TemplateCategory::create([
            'name' => 'Luxury',
            'slug' => 'luxury',
        ]);

        $template = Template::create([
            'category_id'       => $category->id,
            'name'              => 'Asmaraloka',
            'slug'              => 'asmaraloka',
            'price'             => 99000,
            'active_days'       => 365,
            'is_active'         => true,
            'supported_modules' => ['events', 'stories', 'galleries', 'gifts', 'rsvp', 'wishes'],
        ]);

        $this->owner = User::create([
            'name'              => 'Pemilik Undangan',
            'email'             => 'owner@test.com',
            'password'          => bcrypt('password'),
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);

        Wallet::create([
            'user_id' => $this->owner->id,
            'balance' => 200000,
        ]);

        $this->otherUser = User::create([
            'name'              => 'Pengguna Lain',
            'email'             => 'other@test.com',
            'password'          => bcrypt('password'),
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);

        Wallet::create([
            'user_id' => $this->otherUser->id,
            'balance' => 100000,
        ]);

        $this->invitation = Invitation::create([
            'user_id'      => $this->owner->id,
            'template_id'  => $template->id,
            'title'        => 'Pernikahan Rama & Bintang',
            'slug'         => 'rama-bintang',
            'status'       => 'published',
            'price_paid'   => 99000,
            'purchased_at' => now(),
            'expires_at'   => now()->addDays(365),
            'quote_text'   => 'Dan di antara tanda-tanda kebesaran-Nya...',
        ]);
    }

    public function test_owner_can_view_invitation_management_page(): void
    {
        $response = $this->actingAs($this->owner)
            ->get(route('customer.invitations.show', $this->invitation));

        $response->assertStatus(200);
        $response->assertSee('Kelola Undangan');
        $response->assertSee('Pernikahan Rama & Bintang');
        $response->assertSee('Informasi Dasar');
        $response->assertSee('Mempelai');
        $response->assertSee('Jadwal Acara');
        $response->assertSee('Daftar Tamu');
    }

    public function test_other_user_cannot_view_or_manage_owners_invitation(): void
    {
        $response = $this->actingAs($this->otherUser)
            ->get(route('customer.invitations.show', $this->invitation));

        $response->assertStatus(403);
    }

    public function test_owner_can_update_basic_info_via_ajax(): void
    {
        $payload = [
            'title'          => 'Pernikahan Rama & Bintang Baru',
            'slug'           => 'rama-bintang-baru',
            'status'         => 'published',
            'quote_title'    => 'Kutipan Suci',
            'quote_text'     => 'Dan Kami jadikan kamu berpasang-pasangan.',
            'quote_source'   => 'QS. An-Naba: 8',
            'youtube_url'    => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'background_music_url' => 'https://example.com/audio.mp3',
        ];

        $response = $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.basic', $this->invitation), $payload);

        $response->assertStatus(200)
            ->assertJson([
                'status'  => 'success',
                'message' => 'Informasi dasar berhasil disimpan!',
            ]);

        $this->assertDatabaseHas('invitations', [
            'id'    => $this->invitation->id,
            'title' => 'Pernikahan Rama & Bintang Baru',
            'slug'  => 'rama-bintang-baru',
        ]);
    }

    public function test_owner_can_update_couples_via_ajax(): void
    {
        $payload = [
            'groom_name'          => 'Rama Pratama',
            'groom_nickname'      => 'Rama',
            'groom_father'        => 'Bpk. Hendra',
            'groom_mother'        => 'Ibu Siti',
            'groom_instagram'     => 'ramapratama',
            'groom_bio'           => 'Putra pertama keluarga besar Hendra',
            'bride_name'          => 'Bintang Permata',
            'bride_nickname'      => 'Bintang',
            'bride_father'        => 'Bpk. Joko',
            'bride_mother'        => 'Ibu Nurul',
            'bride_instagram'     => 'bintangpermata',
            'bride_bio'           => 'Putri kedua keluarga besar Joko',
        ];

        $response = $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.couples', $this->invitation), $payload);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseHas('bride_grooms', [
            'invitation_id' => $this->invitation->id,
            'gender'        => 'male',
            'full_name'     => 'Rama Pratama',
            'call_name'     => 'Rama',
        ]);

        $this->assertDatabaseHas('bride_grooms', [
            'invitation_id' => $this->invitation->id,
            'gender'        => 'female',
            'full_name'     => 'Bintang Permata',
            'call_name'     => 'Bintang',
        ]);
    }

    public function test_owner_can_create_and_delete_event_via_ajax(): void
    {
        $payload = [
            'name'        => 'Akad Nikah Suci',
            'date'        => '2026-12-25',
            'start_time'  => '08:00',
            'end_time'    => '10:00',
            'timezone'    => 'WIB',
            'venue_name'  => 'Masjid Agung Al-Azhar',
            'venue_address' => 'Jl. Sisingamangaraja No. 1, Jakarta Selatan',
            'map_url'     => 'https://maps.google.com/?q=jakarta',
        ];

        $createResponse = $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.events.save', $this->invitation), $payload);

        $createResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $event = Event::where('invitation_id', $this->invitation->id)->first();
        $this->assertNotNull($event);
        $this->assertEquals('Akad Nikah Suci', $event->title);

        // Delete via AJAX
        $deleteResponse = $this->actingAs($this->owner)
            ->deleteJson(route('customer.invitations.events.delete', [$this->invitation, $event]));

        $deleteResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_owner_can_create_and_delete_gift_via_ajax(): void
    {
        $payload = [
            'type'           => 'bank',
            'bank_name'      => 'BCA',
            'account_number' => '1234567890',
            'account_name'   => 'Rama Pratama',
        ];

        $createResponse = $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.gifts.save', $this->invitation), $payload);

        $createResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $gift = Gift::where('invitation_id', $this->invitation->id)->first();
        $this->assertNotNull($gift);
        $this->assertEquals('1234567890', $gift->account_number);

        // Delete via AJAX
        $deleteResponse = $this->actingAs($this->owner)
            ->deleteJson(route('customer.invitations.gifts.delete', [$this->invitation, $gift]));

        $deleteResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseMissing('gifts', ['id' => $gift->id]);
    }

    public function test_owner_can_create_and_delete_guest_via_ajax(): void
    {
        $payload = [
            'name'      => 'Bapak Dr. Hendrawan',
            'category'  => 'VIP',
            'phone'     => '08123456789',
            'max_seats' => 2,
        ];

        $createResponse = $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.guests.save', $this->invitation), $payload);

        $createResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $guest = Guest::where('invitation_id', $this->invitation->id)->first();
        $this->assertNotNull($guest);
        $this->assertEquals('Bapak Dr. Hendrawan', $guest->name);
        $this->assertNotNull($guest->code);

        // Delete via AJAX
        $deleteResponse = $this->actingAs($this->owner)
            ->deleteJson(route('customer.invitations.guests.delete', [$this->invitation, $guest]));

        $deleteResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseMissing('guests', ['id' => $guest->id]);
    }

    public function test_owner_can_toggle_single_section_visibility_via_ajax(): void
    {
        $response = $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.sections', $this->invitation), [
                'section' => 'gallery',
                'visible' => false,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status'  => 'success',
                'message' => 'Pengaturan visibilitas section berhasil diperbarui!',
            ]);

        $this->invitation->refresh();
        $this->assertFalse($this->invitation->isSectionVisible('gallery'));
        $this->assertTrue($this->invitation->isSectionVisible('rsvp'));
    }

    public function test_owner_can_bulk_update_section_visibilities_via_ajax(): void
    {
        $response = $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.sections', $this->invitation), [
                'sections' => [
                    'love_story' => false,
                    'gift'       => false,
                    'countdown'  => true,
                ],
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status'  => 'success',
                'message' => 'Pengaturan visibilitas section berhasil diperbarui!',
            ]);

        $this->invitation->refresh();
        $this->assertFalse($this->invitation->isSectionVisible('love_story'));
        $this->assertFalse($this->invitation->isSectionVisible('gift'));
        $this->assertTrue($this->invitation->isSectionVisible('countdown'));
    }
}

