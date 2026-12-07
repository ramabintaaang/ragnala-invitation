<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Wish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminConciergeAndClientPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $category = TemplateCategory::create([
            'name' => 'Luxury',
            'slug' => 'luxury',
        ]);

        $this->template = Template::create([
            'category_id'       => $category->id,
            'name'              => 'Asmaraloka',
            'slug'              => 'asmaraloka',
            'price'             => 99000,
            'active_days'       => 365,
            'is_active'         => true,
            'supported_modules' => ['events', 'stories', 'galleries', 'gifts', 'rsvp', 'wishes'],
        ]);

        $this->admin = User::create([
            'name'              => 'Admin Ragnala',
            'email'             => 'admin@ragnala.test',
            'password'          => bcrypt('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->customer = User::create([
            'name'              => 'Pengantin Baru',
            'email'             => 'pengantin@ragnala.test',
            'password'          => bcrypt('password'),
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);

        Wallet::create([
            'user_id' => $this->customer->id,
            'balance' => 0,
        ]);
    }

    public function test_non_admin_cannot_access_admin_invitations_routes(): void
    {
        $invitation = Invitation::create([
            'user_id'      => $this->admin->id,
            'template_id'  => $this->template->id,
            'title'        => 'Raka & Nia',
            'slug'         => 'raka-nia',
            'status'       => 'published',
            'price_paid'   => 149000,
            'purchased_at' => now(),
            'expires_at'   => now()->addDays(365),
        ]);

        $this->actingAs($this->customer)
            ->get(route('admin.invitations.index'))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($this->customer)
            ->post(route('admin.invitations.store'), [])
            ->assertRedirect(route('dashboard'));

        $this->actingAs($this->customer)
            ->post(route('admin.invitations.pin', $invitation), [])
            ->assertRedirect(route('dashboard'));

        $this->actingAs($this->customer)
            ->post(route('admin.invitations.transfer', $invitation), [])
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_create_concierge_invitation_and_edit_via_shared_editor(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.invitations.store'), [
                'template_id'     => $this->template->id,
                'title'           => 'The Wedding of Raka & Nia',
                'slug'            => 'raka-dan-nia',
                'price_paid'      => 149000,
                'status'          => 'published',
                'client_name'     => 'Raka & Nia',
                'client_whatsapp' => '081234567890',
                'client_pin'      => '246810',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('created_portal_info');

        $flashInfo = session('created_portal_info');
        $this->assertSame('246810', $flashInfo['pin']);
        $this->assertStringContainsString('/portal/raka-dan-nia', $flashInfo['portal_url']);
        $this->assertStringContainsString('246810', $flashInfo['wa_text']);

        $invitation = Invitation::where('slug', 'raka-dan-nia')->firstOrFail();
        $this->assertTrue($invitation->custom_config['is_concierge']);
        $this->assertTrue($invitation->custom_config['client_pin_enabled']);
        $this->assertFalse($invitation->custom_config['client_can_edit']);
        $this->assertTrue(Hash::check('246810', $invitation->custom_config['client_pin_hash']));
        $this->assertSame(365, (int) round($invitation->purchased_at->diffInDays($invitation->expires_at)));

        // Admin can open the shared customer invitation editor and update content
        $this->actingAs($this->admin)
            ->get(route('customer.invitations.show', $invitation))
            ->assertOk()
            ->assertSee('Kembali ke Admin Undangan');

        $this->actingAs($this->admin)
            ->postJson(route('customer.invitations.basic', $invitation), [
                'title'         => 'Pernikahan Raka & Nia',
                'slug'          => $invitation->slug,
                'quote_title'   => 'QS. Ar-Rum: 21',
                'quote_content' => 'Semoga sakinah mawaddah warahmah.',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('invitations', [
            'id'    => $invitation->id,
            'title' => 'Pernikahan Raka & Nia',
        ]);

        // All Admin pages render cleanly with unified dashboard layout
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.topups.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.templates.index'))->assertOk();
        $this->actingAs($this->admin)
            ->get(route('admin.invitations.index'))
            ->assertOk()
            ->assertSee('Pernikahan Raka &amp; Nia', false)
            ->assertSee('/portal/raka-dan-nia');
    }

    public function test_admin_can_transfer_concierge_invitation_to_registered_customer_keeping_all_data(): void
    {
        $invitation = Invitation::create([
            'user_id'       => $this->admin->id,
            'template_id'   => $this->template->id,
            'title'         => 'Bima & Maya',
            'slug'          => 'bima-maya',
            'status'        => 'published',
            'price_paid'    => 149000,
            'purchased_at'  => now()->subDays(5),
            'expires_at'    => now()->addDays(360),
            'custom_config' => [
                'is_concierge'       => true,
                'client_pin_hash'    => Hash::make('112233'),
                'client_pin_enabled' => true,
                'client_pin_version' => 'ver1',
            ],
        ]);

        $guest = Guest::create([
            'invitation_id' => $invitation->id,
            'name'          => 'Tamu VIP',
            'code'          => 'VIP001',
            'max_seats'     => 2,
            'status'        => 'pending',
        ]);

        $wish = Wish::create([
            'invitation_id' => $invitation->id,
            'sender_name'   => 'Sahabat',
            'message'       => 'Selamat menempuh hidup baru!',
            'is_approved'   => true,
        ]);

        // Transferring to an admin must be rejected
        $this->actingAs($this->admin)
            ->post(route('admin.invitations.transfer', $invitation), [
                'customer_email' => $this->admin->email,
            ])
            ->assertSessionHasErrors('customer_email');

        // Transfer to customer succeeds and retains everything
        $this->actingAs($this->admin)
            ->post(route('admin.invitations.transfer', $invitation), [
                'customer_email' => $this->customer->email,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $invitation->refresh();
        $this->assertSame($this->customer->id, $invitation->user_id);
        $this->assertSame('bima-maya', $invitation->slug);
        $this->assertDatabaseHas('guests', ['id' => $guest->id, 'invitation_id' => $invitation->id]);
        $this->assertDatabaseHas('wishes', ['id' => $wish->id, 'invitation_id' => $invitation->id]);

        // Customer now sees and can manage the invitation in their dashboard
        $this->actingAs($this->customer)
            ->get(route('customer.invitations.index'))
            ->assertOk()
            ->assertSee('Bima & Maya');

        $this->actingAs($this->customer)
            ->get(route('customer.invitations.show', $invitation))
            ->assertOk();
    }

    public function test_client_pin_portal_authentication_rate_limit_crud_and_session_invalidation(): void
    {
        $invitation = Invitation::create([
            'user_id'       => $this->admin->id,
            'template_id'   => $this->template->id,
            'title'         => 'Dimas & Sari',
            'slug'          => 'dimas-sari',
            'status'        => 'published',
            'price_paid'    => 149000,
            'purchased_at'  => now(),
            'expires_at'    => now()->addDays(365),
            'custom_config' => [
                'is_concierge'       => true,
                'client_pin_hash'    => Hash::make('654321'),
                'client_pin_enabled' => true,
                'client_pin_version' => 'v1',
                'client_can_edit'    => false,
            ],
        ]);

        $otherInvitation = Invitation::create([
            'user_id'      => $this->admin->id,
            'template_id'  => $this->template->id,
            'title'        => 'Other Couple',
            'slug'         => 'other-couple',
            'status'       => 'published',
            'price_paid'   => 99000,
            'purchased_at' => now(),
            'expires_at'   => now()->addDays(365),
        ]);

        $otherGuest = Guest::create([
            'invitation_id' => $otherInvitation->id,
            'name'          => 'Tamu Orang Lain',
            'code'          => 'OTH123',
            'max_seats'     => 2,
            'status'        => 'pending',
        ]);

        $wish = Wish::create([
            'invitation_id' => $invitation->id,
            'sender_name'   => 'Budi',
            'message'       => 'Samawa selalu!',
            'is_approved'   => true,
            'is_pinned'     => false,
        ]);

        // Locked initially
        $this->get(route('portal.show', $invitation->slug))
            ->assertOk()
            ->assertSee('Portal Terlindungi PIN');

        // Locked portal blocks guest creation
        $this->postJson(route('portal.guests.save', $invitation->slug), [
            'name' => 'Unauthorized',
        ])->assertForbidden();

        // 5 wrong attempts trigger rate limit on 6th
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('portal.unlock', $invitation->slug), ['pin' => '000000'])
                ->assertSessionHasErrors('pin');
        }
        $this->post(route('portal.unlock', $invitation->slug), ['pin' => '654321'])
            ->assertSessionHasErrors('pin');

        // Clear rate limit from another IP and unlock with correct PIN
        $this->withServerVariables(['REMOTE_ADDR' => '10.10.10.2'])
            ->post(route('portal.unlock', $invitation->slug), ['pin' => '654321'])
            ->assertRedirect(route('portal.show', $invitation->slug));

        $this->get(route('portal.show', $invitation->slug))
            ->assertOk()
            ->assertSee('Kirim WA & Buku Tamu')
            ->assertDontSee('Edit Teks Undangan');

        // Add & delete guest scoped to this invitation
        $addRes = $this->postJson(route('portal.guests.save', $invitation->slug), [
            'name'      => 'Pak RT',
            'phone'     => '081299988877',
            'category'  => 'VIP',
            'max_seats' => 2,
        ])->assertOk()->assertJson(['success' => true]);

        $guestId = $addRes->json('guest.id');
        $this->assertDatabaseHas('guests', [
            'id'            => $guestId,
            'invitation_id' => $invitation->id,
            'phone_number'  => '081299988877',
        ]);

        // Custom WhatsApp template in Client Portal
        $this->postJson(route('portal.wa-template', $invitation->slug), [
            'wa_message_template' => "Assalamu'alaikum {nama}, silakan buka {link}",
            'wa_template_preset'  => 'islam',
        ])->assertOk()->assertJson([
            'success'            => true,
            'wa_template_preset' => 'islam',
        ]);

        $this->get(route('portal.show', $invitation->slug))
            ->assertOk()
            ->assertSee("Assalamu'alaikum {nama}")
            ->assertSee('Belum Dibuka');

        // Guest opens invitation via ?to=CODE -> status flips to opened and shows "Sudah Dibuka" in Portal
        $guestCode = $addRes->json('guest.code');
        $this->get(route('invitation.public', $invitation->slug) . '?to=' . $guestCode)
            ->assertOk();

        $this->assertDatabaseHas('guests', [
            'id'     => $guestId,
            'status' => 'opened',
        ]);

        $this->get(route('portal.show', $invitation->slug))
            ->assertOk()
            ->assertSee('Sudah Dibuka');

        // Cross-invitation delete must fail
        $this->deleteJson(route('portal.guests.delete', [$invitation->slug, $otherGuest->id]))
            ->assertForbidden();

        $this->deleteJson(route('portal.guests.delete', [$invitation->slug, $guestId]))
            ->assertOk();
        $this->assertDatabaseMissing('guests', ['id' => $guestId]);

        // Pin & delete wish
        $this->postJson(route('portal.wishes.pin', [$invitation->slug, $wish->id]))
            ->assertOk()
            ->assertJson(['is_pinned' => true]);

        $this->deleteJson(route('portal.wishes.delete', [$invitation->slug, $wish->id]))
            ->assertOk();
        $this->assertDatabaseMissing('wishes', ['id' => $wish->id]);

        // Basic edit blocked while client_can_edit is false
        $this->postJson(route('portal.basic', $invitation->slug), [
            'title' => 'Attempt Edit',
        ])->assertForbidden();

        // Admin enables client_can_edit without changing PIN
        $this->actingAs($this->admin)
            ->post(route('admin.invitations.pin', $invitation), [
                'client_pin_enabled' => '1',
                'client_can_edit'    => '1',
            ])
            ->assertRedirect();

        $this->postJson(route('portal.basic', $invitation->slug), [
            'title'         => 'Dimas & Sari Official',
            'quote_title'   => 'Doa Pengantin',
            'quote_content' => 'Bahagia selamanya.',
        ])->assertOk();
        $this->assertDatabaseHas('invitations', ['id' => $invitation->id, 'title' => 'Dimas & Sari Official']);

        // Admin resets PIN -> old unlocked session must immediately be invalidated
        $this->actingAs($this->admin)
            ->post(route('admin.invitations.pin', $invitation), [
                'client_pin_enabled' => '1',
                'client_pin'         => '778899',
            ])
            ->assertRedirect();

        $this->get(route('portal.show', $invitation->slug))
            ->assertOk()
            ->assertSee('Portal Terlindungi PIN');

        // Re-unlock with new PIN and logout cleanly
        $this->withServerVariables(['REMOTE_ADDR' => '10.10.10.3'])
            ->post(route('portal.unlock', $invitation->slug), ['pin' => '778899'])
            ->assertRedirect(route('portal.show', $invitation->slug));

        $this->post(route('portal.logout', $invitation->slug))
            ->assertRedirect(route('portal.show', $invitation->slug));

        $this->get(route('portal.show', $invitation->slug))
            ->assertOk()
            ->assertSee('Portal Terlindungi PIN');
    }
}
