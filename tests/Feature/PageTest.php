<?php

namespace Tests\Feature;

use App\Models\House;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Patungan kos tanpa hitung manual dan tanpa sungkan menagih.');
    }

    public function test_login_page_is_in_indonesian(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke PatungApp')->assertSee('Saran pelunasan');
    }

    public function test_wrong_password_message_is_in_indonesian(): void
    {
        $this->post('/login', ['email' => 'tidak@ada.test', 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
    }

    public function test_page_content_is_an_alpine_scope_so_confirm_buttons_work(): void
    {
        $user = User::factory()->create();
        $house = House::factory()->create(['created_by' => $user->id]);
        $house->members()->attach($user->id, ['role' => 'bendahara', 'joined_at' => now()]);

        $html = $this->actingAs($user)->get(route('houses.edit', $house))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<main id="konten"[^>]*\sx-data[\s>]/', $html);
        $this->assertStringContainsString("\$dispatch('open-confirm', 'keluar-kos')", $html);
    }
}
