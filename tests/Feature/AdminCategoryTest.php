<?php

namespace Tests\Feature;

use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\User;
use App\Services\LandingCatalogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'              => 'Admin Ragnala',
            'email'             => 'admin@ragnala.test',
            'password'          => bcrypt('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->customer = User::create([
            'name'              => 'Customer Ragnala',
            'email'             => 'customer@ragnala.test',
            'password'          => bcrypt('password'),
            'role'              => 'customer',
            'email_verified_at' => now(),
        ]);
    }

    public function test_non_admin_cannot_access_master_categories(): void
    {
        $this->actingAs($this->customer)
            ->get(route('admin.categories.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_crud_hierarchical_categories_and_sync_to_catalog(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.categories.index'))
            ->assertStatus(200)
            ->assertSee('Master Kategori Template');

        // Create Parent: Wedding
        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), [
                'name'       => 'Wedding',
                'slug'       => 'wedding',
                'sort_order' => 1,
                'is_active'  => 1,
            ])
            ->assertSessionHas('success');

        $wedding = TemplateCategory::where('slug', 'wedding')->firstOrFail();

        // Create Sub-Category: Adat Jawa
        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), [
                'parent_id'  => $wedding->id,
                'name'       => 'Adat Jawa',
                'slug'       => 'adat-jawa',
                'sort_order' => 1,
                'is_active'  => 1,
            ])
            ->assertSessionHas('success');

        $adatJawa = TemplateCategory::where('slug', 'adat-jawa')->firstOrFail();
        $this->assertSame($wedding->id, $adatJawa->parent_id);

        // Attach a template and verify LandingCatalogService payload
        Template::create([
            'category_id'       => $adatJawa->id,
            'name'              => 'Sekar Keraton',
            'slug'              => 'sekar-keraton',
            'price'             => 99000,
            'active_days'       => 365,
            'is_active'         => true,
            'supported_modules' => ['events'],
        ]);

        $payload = app(LandingCatalogService::class)->getLandingPayload();
        $this->assertCount(1, $payload['categories']);
        $this->assertSame('wedding', $payload['categories'][0]['id']);
        $this->assertSame('adat-jawa', $payload['categories'][0]['children'][0]['id']);
        $this->assertSame('wedding', $payload['templates'][0]['parentCategory']);
        $this->assertSame('adat-jawa', $payload['templates'][0]['category']);
        $this->assertSame('Wedding • Adat Jawa', $payload['templates'][0]['categoryLabel']);

        // Cannot delete parent while it still has child
        $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $wedding))
            ->assertSessionHasErrors('delete');

        // Cannot delete sub-category while it still has template
        $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $adatJawa))
            ->assertSessionHasErrors('delete');

        // Can toggle active
        $this->actingAs($this->admin)
            ->post(route('admin.categories.toggle', $adatJawa))
            ->assertSessionHas('success');
        $this->assertFalse($adatJawa->fresh()->is_active);
    }
}
