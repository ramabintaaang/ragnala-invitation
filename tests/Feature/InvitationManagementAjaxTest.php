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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_owner_can_upload_replace_and_remove_couple_photos(): void
    {
        Storage::fake('public');

        $brideImg = UploadedFile::fake()->image('bride.jpg', 600, 800);
        $groomImg = UploadedFile::fake()->image('groom.png', 600, 800);

        $res = $this->actingAs($this->owner)
            ->post(route('customer.invitations.couples', $this->invitation), [
                'bride_full_name'  => 'Erina Gudono',
                'bride_call_name'  => 'Erina',
                'groom_full_name'  => 'Kaesang Pangarep',
                'groom_call_name'  => 'Kaesang',
                'bride_photo_file' => $brideImg,
                'groom_photo_file' => $groomImg,
            ], ['Accept' => 'application/json']);

        $res->assertOk()->assertJson(['success' => true]);

        $brideUrl = $res->json('bride_photo_url');
        $groomUrl = $res->json('groom_photo_url');

        $this->assertStringStartsWith("/storage/invitations/{$this->invitation->id}/couples/", $brideUrl);
        $this->assertStringStartsWith("/storage/invitations/{$this->invitation->id}/couples/", $groomUrl);

        $brideRelPath = substr($brideUrl, strlen('/storage/'));
        $groomRelPath = substr($groomUrl, strlen('/storage/'));

        Storage::disk('public')->assertExists($brideRelPath);
        Storage::disk('public')->assertExists($groomRelPath);

        // Removing bride photo deletes file from disk and clears DB field while keeping groom photo
        $removeRes = $this->actingAs($this->owner)
            ->post(route('customer.invitations.couples', $this->invitation), [
                'bride_full_name'    => 'Erina Gudono',
                'bride_call_name'    => 'Erina',
                'groom_full_name'    => 'Kaesang Pangarep',
                'groom_call_name'    => 'Kaesang',
                'remove_bride_photo' => '1',
                'groom_photo_url'    => $groomUrl,
            ], ['Accept' => 'application/json']);

        $removeRes->assertOk();
        $this->assertNull($removeRes->json('bride_photo_url'));
        $this->assertSame($groomUrl, $removeRes->json('groom_photo_url'));

        Storage::disk('public')->assertMissing($brideRelPath);
        Storage::disk('public')->assertExists($groomRelPath);

        // Reject invalid file type
        $badFile = UploadedFile::fake()->create('malware.pdf', 100, 'application/pdf');
        $this->actingAs($this->owner)
            ->post(route('customer.invitations.couples', $this->invitation), [
                'bride_full_name'  => 'Erina Gudono',
                'bride_call_name'  => 'Erina',
                'groom_full_name'  => 'Kaesang Pangarep',
                'groom_call_name'  => 'Kaesang',
                'bride_photo_file' => $badFile,
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('bride_photo_file');
    }

    public function test_empty_customer_invitation_shows_blank_instead_of_demo_kaesang_erina_across_editor_and_templates(): void
    {
        // Editor must not prefill fake names on an empty invitation
        $this->actingAs($this->owner)
            ->get(route('customer.invitations.show', $this->invitation))
            ->assertOk()
            ->assertDontSee('value="Sekar Ayu', false)
            ->assertDontSee('value="Kaesang Pangarep', false)
            ->assertDontSee('value="Putri ketiga dari"', false);

        $category = TemplateCategory::first();
        foreach (['asmaraloka', 'renjana', 'nilanjana', 'gitasmara', 'arunika'] as $slug) {
            $tpl = Template::where('slug', $slug)->first() ?? Template::create([
                'category_id'       => $category->id,
                'name'              => ucfirst($slug),
                'slug'              => $slug,
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['events', 'stories', 'galleries', 'gifts', 'rsvp', 'wishes'],
            ]);

            $emptyInv = Invitation::create([
                'user_id'      => $this->owner->id,
                'template_id'  => $tpl->id,
                'title'        => 'Undangan Kosong ' . ucfirst($slug),
                'slug'         => 'kosong-' . $slug,
                'status'       => 'published',
                'price_paid'   => 99000,
                'purchased_at' => now(),
                'expires_at'   => now()->addDays(365),
            ]);

            // Real empty invitation must NOT render Kaesang/Erina text or dummy venues/banks
            $res = $this->get(route('invitation.public', $emptyInv->slug))
                ->assertOk()
                ->assertDontSee('Pendopo Agung Royal Ambarrukmo')
                ->assertDontSee('Masjid Agung Jawa Tengah')
                ->assertDontSee('7310-9821-44')
                ->assertDontSee('124-567-999');

            // Rendered visible text (strip HTML tags/attributes) must not contain Kaesang or Erina
            $visibleText = strip_tags($res->getContent());
            $this->assertStringNotContainsString('Kaesang Pangarep', $visibleText);
            $this->assertStringNotContainsString('Erina Sofia', $visibleText);

            // Demo route MUST still show Kaesang & Erina showcase
            $this->get(route('template.demo', $slug))
                ->assertOk()
                ->assertSee('Kaesang')
                ->assertSee('Erina');
        }
    }

    public function test_owner_can_upload_render_across_templates_and_remove_cover_photo(): void
    {
        Storage::fake('public');

        $coverImg = UploadedFile::fake()->image('cover-desktop.jpg', 1200, 800);

        $res = $this->actingAs($this->owner)
            ->post(route('customer.invitations.basic', $this->invitation), [
                'title'            => $this->invitation->title,
                'slug'             => $this->invitation->slug,
                'cover_photo_file' => $coverImg,
            ], ['Accept' => 'application/json']);

        $res->assertOk()->assertJson(['success' => true]);

        $coverUrl = $res->json('cover_photo_url');
        $this->assertStringStartsWith("/storage/invitations/{$this->invitation->id}/cover/", $coverUrl);

        $relPath = substr($coverUrl, strlen('/storage/'));
        Storage::disk('public')->assertExists($relPath);

        $this->invitation->refresh();
        $this->assertSame($coverUrl, $this->invitation->cover_photo);

        // Verify all 5 templates render the uploaded cover URL
        $category = TemplateCategory::first();
        foreach (['asmaraloka', 'renjana', 'nilanjana', 'gitasmara', 'arunika'] as $slug) {
            $tpl = Template::where('slug', $slug)->first() ?? Template::create([
                'category_id'       => $category->id,
                'name'              => ucfirst($slug),
                'slug'              => $slug,
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['events', 'stories', 'galleries', 'gifts', 'rsvp', 'wishes'],
            ]);

            $this->invitation->update(['template_id' => $tpl->id]);
            $this->get(route('invitation.public', $this->invitation->slug))
                ->assertOk()
                ->assertSee($coverUrl, false);
        }

        // Remove cover deletes file and clears DB
        $removeRes = $this->actingAs($this->owner)
            ->post(route('customer.invitations.basic', $this->invitation), [
                'title'              => $this->invitation->title,
                'slug'               => $this->invitation->slug,
                'remove_cover_photo' => '1',
            ], ['Accept' => 'application/json']);

        $removeRes->assertOk();
        $this->assertNull($removeRes->json('cover_photo_url'));
        Storage::disk('public')->assertMissing($relPath);

        // Reject invalid MIME
        $badFile = UploadedFile::fake()->create('bad.exe', 50, 'application/x-msdownload');
        $this->actingAs($this->owner)
            ->post(route('customer.invitations.basic', $this->invitation), [
                'title'            => $this->invitation->title,
                'slug'             => $this->invitation->slug,
                'cover_photo_file' => $badFile,
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('cover_photo_file');
    }

    public function test_owner_can_upload_multiple_gallery_photos_render_across_all_templates_and_delete_file(): void
    {
        Storage::fake('public');

        $photo1 = UploadedFile::fake()->image('prewed-1.jpg', 800, 1000);
        $photo2 = UploadedFile::fake()->image('prewed-2.png', 1000, 800);

        $res = $this->actingAs($this->owner)
            ->post(route('customer.invitations.galleries.save', $this->invitation), [
                'media_type'  => 'photo',
                'caption'     => 'Sesi Outdoor Jogja',
                'media_files' => [$photo1, $photo2],
            ], ['Accept' => 'application/json']);

        $res->assertOk()->assertJson(['success' => true]);

        $savedGalleries = $res->json('galleries');
        $this->assertCount(2, $savedGalleries);

        $url1 = $savedGalleries[0]['media_url'];
        $url2 = $savedGalleries[1]['media_url'];

        $this->assertStringStartsWith("/storage/invitations/{$this->invitation->id}/galleries/", $url1);
        $this->assertStringStartsWith("/storage/invitations/{$this->invitation->id}/galleries/", $url2);

        $rel1 = substr($url1, strlen('/storage/'));
        $rel2 = substr($url2, strlen('/storage/'));
        Storage::disk('public')->assertExists($rel1);
        Storage::disk('public')->assertExists($rel2);

        // Editor renders image thumbnails cleanly (not video play placeholder)
        $this->actingAs($this->owner)
            ->get(route('customer.invitations.show', $this->invitation))
            ->assertOk()
            ->assertSee($url1, false)
            ->assertSee($url2, false);

        // All 5 templates render both uploaded gallery photos
        $category = TemplateCategory::first();
        foreach (['asmaraloka', 'renjana', 'nilanjana', 'gitasmara', 'arunika'] as $slug) {
            $tpl = Template::where('slug', $slug)->first() ?? Template::create([
                'category_id'       => $category->id,
                'name'              => ucfirst($slug),
                'slug'              => $slug,
                'price'             => 99000,
                'active_days'       => 365,
                'is_active'         => true,
                'supported_modules' => ['events', 'stories', 'galleries', 'gifts', 'rsvp', 'wishes'],
            ]);

            $this->invitation->update(['template_id' => $tpl->id]);
            $this->get(route('invitation.public', $this->invitation->slug))
                ->assertOk()
                ->assertSee($url1, false)
                ->assertSee($url2, false);
        }

        // Deleting gallery item also deletes local file from disk
        $galleryId = $savedGalleries[0]['id'];
        $this->actingAs($this->owner)
            ->deleteJson(route('customer.invitations.galleries.delete', [$this->invitation, $galleryId]))
            ->assertOk();

        $this->assertDatabaseMissing('galleries', ['id' => $galleryId]);
        Storage::disk('public')->assertMissing($rel1);
        Storage::disk('public')->assertExists($rel2);

        // Reject invalid file format
        $badFile = UploadedFile::fake()->create('script.txt', 20, 'text/plain');
        $this->actingAs($this->owner)
            ->post(route('customer.invitations.galleries.save', $this->invitation), [
                'media_type'  => 'photo',
                'media_files' => [$badFile],
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('media_files.0');
    }

    public function test_owner_can_customize_and_save_whatsapp_message_template_with_presets(): void
    {
        $this->actingAs($this->owner)
            ->get(route('customer.invitations.show', $this->invitation))
            ->assertOk()
            ->assertSee('Umum / Formal')
            ->assertSee('Islam')
            ->assertSee('Kristen')
            ->assertSee('Katolik')
            ->assertSee('Hindu')
            ->assertSee('Buddha');

        $customFormat = "Om Swastyastu {nama},\nKami mengundang ke *{judul}*: {link}";

        $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.wa-template', $this->invitation), [
                'wa_message_template' => $customFormat,
                'wa_template_preset'  => 'hindu',
            ])
            ->assertOk()
            ->assertJson([
                'success'            => true,
                'wa_template_preset' => 'hindu',
            ]);

        $this->invitation->refresh();
        $this->assertSame($customFormat, $this->invitation->custom_config['wa_message_template']);
        $this->assertSame('hindu', $this->invitation->custom_config['wa_template_preset']);

        $this->actingAs($this->owner)
            ->get(route('customer.invitations.show', $this->invitation))
            ->assertOk()
            ->assertSee('Om Swastyastu {nama}');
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

    public function test_owner_can_toggle_photobooth_section_visibility_for_asmaraloka(): void
    {
        $dashboard = $this->actingAs($this->owner)
            ->get(route('customer.invitations.show', $this->invitation));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('switch_sec_photobooth');
        $dashboard->assertSee('Wedding Photobooth');

        // Default: photobooth is visible on public invitation
        $publicVisible = $this->get(route('invitation.public', $this->invitation->slug));
        $publicVisible->assertStatus(200);
        $publicVisible->assertSee('id="photoboothSection"', false);
        $publicVisible->assertSee('id="pbDialog"', false);

        // Toggle OFF via AJAX
        $toggleOff = $this->actingAs($this->owner)
            ->postJson(route('customer.invitations.sections', $this->invitation), [
                'section' => 'photobooth',
                'visible' => false,
            ]);
        $toggleOff->assertStatus(200)->assertJson(['status' => 'success']);

        $this->invitation->refresh();
        $this->assertFalse($this->invitation->isSectionVisible('photobooth'));

        $publicHidden = $this->get(route('invitation.public', $this->invitation->slug));
        $publicHidden->assertStatus(200);
        $publicHidden->assertDontSee('id="photoboothSection"', false);
        $publicHidden->assertDontSee('id="pbDialog"', false);
    }
}

