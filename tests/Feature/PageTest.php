<?php

namespace Tests\Feature;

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
}
