<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\House;
use App\Models\User;
use App\Services\ExpenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HouseTest extends TestCase
{
    use RefreshDatabase;

    private function houseWith(User $treasurer, User ...$members): House
    {
        $house = House::factory()->create(['created_by' => $treasurer->id]);
        $house->members()->attach($treasurer->id, ['role' => 'bendahara', 'joined_at' => now()]);
        foreach ($members as $member) {
            $house->members()->attach($member->id, ['role' => 'anggota', 'joined_at' => now()]);
        }

        return $house;
    }

    public function test_creator_becomes_treasurer(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/houses', ['name' => 'Kos Baru'])->assertRedirect();

        $house = House::firstWhere('name', 'Kos Baru');
        $this->assertTrue($user->isTreasurerOf($house));
        $this->assertMatchesRegularExpression('/^[A-HJ-NP-Z2-9]{6}$/', $house->invite_code);
    }

    public function test_join_with_wrong_code_fails_validation(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/houses/join', ['invite_code' => 'ZZZZZZ'])
            ->assertSessionHasErrors('invite_code');
    }

    public function test_join_with_valid_code_adds_member(): void
    {
        $house = $this->houseWith(User::factory()->create());
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/houses/join', ['invite_code' => strtolower($house->invite_code)])
            ->assertRedirect(route('houses.show', $house));

        $this->assertTrue($user->isMemberOf($house));
    }

    public function test_cannot_join_twice(): void
    {
        $user = User::factory()->create();
        $house = $this->houseWith($user);

        $this->actingAs($user)
            ->post('/houses/join', ['invite_code' => $house->invite_code])
            ->assertSessionHasErrors(['invite_code' => 'Kamu sudah jadi anggota kos ini.']);
    }

    public function test_member_cannot_join_or_create_a_second_house(): void
    {
        $user = User::factory()->create();
        $first = $this->houseWith(User::factory()->create(), $user);
        $second = $this->houseWith(User::factory()->create());

        $this->actingAs($user)->post('/houses/join', ['invite_code' => $second->invite_code])
            ->assertRedirect(route('houses.show', $first))
            ->assertSessionHas('error');
        $this->actingAs($user)->post('/houses', ['name' => 'Kos Kedua'])
            ->assertRedirect(route('houses.show', $first));

        $this->assertFalse($user->isMemberOf($second));
        $this->assertDatabaseMissing('houses', ['name' => 'Kos Kedua']);
        $this->assertSame(1, $user->houses()->count());
    }

    public function test_member_goes_straight_to_house_home(): void
    {
        $user = User::factory()->create();
        $house = $this->houseWith(User::factory()->create(), $user);

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('houses.show', $house));
        $this->actingAs($user)->get('/houses')->assertRedirect(route('houses.show', $house));
        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_user_without_house_sees_start_page(): void
    {
        $this->actingAs(User::factory()->create())->get('/houses')
            ->assertOk()->assertSee('Buat kos baru')->assertSee('Gabung pakai kode');
    }

    public function test_member_sees_dashboard(): void
    {
        $user = User::factory()->create();
        $house = $this->houseWith($user);

        $this->actingAs($user)->get(route('houses.show', $house))->assertOk()->assertSee($house->name);
    }

    public function test_regular_member_cannot_update_settings(): void
    {
        $member = User::factory()->create();
        $house = $this->houseWith(User::factory()->create(), $member);

        $this->actingAs($member)
            ->put(route('houses.update', $house), ['name' => 'Diganti'])
            ->assertForbidden();
    }

    public function test_member_with_balance_cannot_be_removed(): void
    {
        $treasurer = User::factory()->create();
        $dimas = User::factory()->create(['name' => 'Dimas Pratama']);
        $house = $this->houseWith($treasurer, $dimas);

        app(ExpenseService::class)->create($house, $treasurer, [
            'title' => 'Wifi', 'amount' => 160000, 'category_id' => Category::factory()->create()->id,
            'paid_by' => $treasurer->id, 'expense_date' => now()->toDateString(),
            'split_type' => 'equal', 'participants' => [$treasurer->id, $dimas->id],
        ]);

        $this->actingAs($treasurer)
            ->delete(route('houses.members.destroy', [$house, $dimas]))
            ->assertSessionHas('error', 'Dimas masih punya saldo -Rp80.000. Lunasi dulu sebelum dikeluarkan.');

        $this->assertTrue($dimas->isMemberOf($house));
    }

    public function test_settled_member_can_be_removed(): void
    {
        $treasurer = User::factory()->create();
        $member = User::factory()->create();
        $house = $this->houseWith($treasurer, $member);

        $this->actingAs($treasurer)->delete(route('houses.members.destroy', [$house, $member]));

        $this->assertFalse($member->isMemberOf($house));
    }

    public function test_only_treasurer_cannot_leave_until_someone_else_is_treasurer(): void
    {
        $treasurer = User::factory()->create();
        $member = User::factory()->create();
        $house = $this->houseWith($treasurer, $member);

        $this->actingAs($treasurer)->delete(route('houses.members.destroy', [$house, $treasurer]))
            ->assertSessionHas('error', 'Jadikan anggota lain bendahara dulu, baru kamu bisa keluar.');

        $this->actingAs($treasurer)->patch(route('houses.members.role', [$house, $member]), ['role' => 'bendahara']);
        $this->actingAs($treasurer)->delete(route('houses.members.destroy', [$house, $treasurer]))->assertRedirect(route('houses.index'));

        $this->assertFalse($treasurer->isMemberOf($house));
        $this->assertTrue($member->isTreasurerOf($house));
    }

    public function test_last_member_leaving_deletes_house(): void
    {
        $treasurer = User::factory()->create();
        $house = $this->houseWith($treasurer);

        $this->actingAs($treasurer)->delete(route('houses.members.destroy', [$house, $treasurer]))->assertRedirect(route('houses.index'));

        $this->assertModelMissing($house);
    }

    public function test_join_attempts_are_rate_limited(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 10; $i++) {
            $this->actingAs($user)->post(route('houses.join'), ['invite_code' => 'ZZZZZZ'])->assertSessionHasErrors('invite_code');
        }

        $this->actingAs($user)->post(route('houses.join'), ['invite_code' => 'ZZZZZZ'])
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan.');
    }

    public function test_regular_member_cannot_delete_house(): void
    {
        $member = User::factory()->create();
        $house = $this->houseWith(User::factory()->create(), $member);

        $this->actingAs($member)->delete(route('houses.destroy', $house))->assertForbidden();

        $this->assertModelExists($house);
    }

    public function test_house_with_unsettled_balance_cannot_be_deleted(): void
    {
        $treasurer = User::factory()->create();
        $dimas = User::factory()->create();
        $house = $this->houseWith($treasurer, $dimas);

        app(ExpenseService::class)->create($house, $treasurer, [
            'title' => 'Wifi', 'amount' => 160000, 'category_id' => Category::factory()->create()->id,
            'paid_by' => $treasurer->id, 'expense_date' => now()->toDateString(),
            'split_type' => 'equal', 'participants' => [$treasurer->id, $dimas->id],
        ]);

        $this->actingAs($treasurer)
            ->delete(route('houses.destroy', $house))
            ->assertSessionHas('error', 'Masih ada 2 anggota yang saldonya belum nol. Lunasi dulu sebelum menghapus kos.');

        $this->assertModelExists($house);
    }

    public function test_house_with_pending_payment_cannot_be_deleted(): void
    {
        $treasurer = User::factory()->create();
        $dimas = User::factory()->create();
        $house = $this->houseWith($treasurer, $dimas);
        $house->settlements()->create([
            'from_user_id' => $dimas->id, 'to_user_id' => $treasurer->id,
            'amount' => 50000, 'paid_at' => now()->toDateString(), 'status' => 'pending',
        ]);

        $this->actingAs($treasurer)
            ->delete(route('houses.destroy', $house))
            ->assertSessionHas('error', 'Masih ada pembayaran yang menunggu konfirmasi. Selesaikan dulu sebelum menghapus kos.');

        $this->assertModelExists($house);
    }

    public function test_treasurer_can_delete_settled_house_with_its_data(): void
    {
        $treasurer = User::factory()->create();
        $dimas = User::factory()->create();
        $house = $this->houseWith($treasurer, $dimas);

        // Dimas menalangi Rp160.000 dibagi dua, lalu bendahara melunasi Rp80.000: saldo keduanya nol.
        $expense = app(ExpenseService::class)->create($house, $dimas, [
            'title' => 'Wifi', 'amount' => 160000, 'category_id' => Category::factory()->create()->id,
            'paid_by' => $dimas->id, 'expense_date' => now()->toDateString(),
            'split_type' => 'equal', 'participants' => [$treasurer->id, $dimas->id],
        ]);
        $house->settlements()->create([
            'from_user_id' => $treasurer->id, 'to_user_id' => $dimas->id,
            'amount' => 80000, 'paid_at' => now()->toDateString(), 'status' => 'confirmed',
        ]);

        $this->actingAs($treasurer)
            ->delete(route('houses.destroy', $house))
            ->assertRedirect(route('houses.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($house);
        $this->assertModelMissing($expense);
        $this->assertDatabaseCount('expense_shares', 0);
        $this->assertDatabaseCount('settlements', 0);
        $this->assertDatabaseCount('house_members', 0);
    }
}
