<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
use App\Models\House;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_cannot_create_or_join_house(): void
    {
        $house = House::factory()->create(['invite_code' => 'ABC123']);

        $this->actingAs($this->admin)->get(route('houses.index'))->assertForbidden();
        $this->actingAs($this->admin)->post(route('houses.store'), ['name' => 'Kos Admin'])->assertForbidden();
        $this->actingAs($this->admin)->post(route('houses.join'), ['invite_code' => 'ABC123'])->assertForbidden();
        $this->actingAs($this->admin)->get(route('houses.show', $house))->assertForbidden();

        $this->assertDatabaseMissing('houses', ['name' => 'Kos Admin']);
        $this->assertDatabaseMissing('house_members', ['user_id' => $this->admin->id]);
    }

    public function test_admin_dashboard_redirect_skips_house_pages(): void
    {
        $this->actingAs($this->admin)->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_creates_category(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), ['name' => 'Laundry', 'color' => '#4a6fa5'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Laundry', 'color' => '#4A6FA5']);
    }

    public function test_category_name_must_be_unique_and_color_hex(): void
    {
        Category::factory()->create(['name' => 'Wifi']);

        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), ['name' => 'Wifi', 'color' => 'biru'])
            ->assertSessionHasErrors(['name', 'color']);
    }

    public function test_updating_category_keeps_its_own_name(): void
    {
        $category = Category::factory()->create(['name' => 'Wifi', 'color' => '#000000']);

        $this->actingAs($this->admin)
            ->put(route('admin.categories.update', $category), ['name' => 'Wifi', 'color' => '#4A6FA5'])
            ->assertSessionHasNoErrors();
    }

    public function test_used_category_cannot_be_deleted(): void
    {
        $category = Category::factory()->create(['name' => 'Wifi']);
        Expense::factory()->count(2)->create(['category_id' => $category->id]);

        $this->actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error', 'Kategori Wifi dipakai 2 pengeluaran, jadi tidak bisa dihapus.');

        $this->assertModelExists($category);
    }

    public function test_unused_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category));

        $this->assertModelMissing($category);
    }

    public function test_admin_toggles_user_but_not_self(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->patch(route('admin.users.toggle', $user));
        $this->assertFalse($user->fresh()->is_active);

        $this->actingAs($this->admin)->patch(route('admin.users.toggle', $this->admin))
            ->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_user_search_filters_by_name(): void
    {
        User::factory()->create(['name' => 'Dimas Pratama']);
        User::factory()->create(['name' => 'Sari Wulandari']);

        $this->actingAs($this->admin)
            ->get(route('admin.users.index', ['q' => 'dimas']))
            ->assertSee('Dimas Pratama')
            ->assertDontSee('Sari Wulandari');
    }

    public function test_regular_user_cannot_manage_categories(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.categories.store'), ['name' => 'X', 'color' => '#000000'])
            ->assertForbidden();
    }

    public function test_admin_house_list_loads(): void
    {
        Expense::factory()->create();

        $this->actingAs($this->admin)->get(route('admin.houses.index'))->assertOk();
    }
}
