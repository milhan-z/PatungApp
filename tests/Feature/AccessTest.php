<?php

namespace Tests\Feature;

use App\Models\House;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_member_cannot_open_house(): void
    {
        $house = House::factory()->create();
        $outsider = User::factory()->create();

        $this->actingAs($outsider)
            ->get(route('houses.show', $house))
            ->assertForbidden();
    }

    public function test_regular_user_cannot_open_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_open_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Ringkasan admin')
            ->assertDontSee(route('houses.index').'"', false);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/houses')->assertRedirect(route('login'));
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Akun ini dinonaktifkan admin.']);

        $this->assertGuest();
    }

    public function test_deactivated_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->inactive()->create();

        $this->actingAs($user)->get('/houses')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_is_sent_to_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_member_of_one_house_is_sent_to_that_house(): void
    {
        $user = User::factory()->create();
        $house = House::factory()->create(['created_by' => $user->id]);
        $house->members()->attach($user->id, ['role' => 'bendahara', 'joined_at' => now()]);

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('houses.show', $house));
    }
}
