<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
use App\Models\House;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    private User $treasurer;

    private User $member;

    private House $house;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->treasurer = User::factory()->create();
        $this->member = User::factory()->create();
        $this->house = House::factory()->create(['created_by' => $this->treasurer->id]);
        $this->house->members()->attach($this->treasurer->id, ['role' => 'bendahara', 'joined_at' => now()]);
        $this->house->members()->attach($this->member->id, ['role' => 'anggota', 'joined_at' => now()]);
        $this->category = Category::factory()->create(['name' => 'Wifi']);
    }

    private function payload(array $overrides = []): array
    {
        return [
            'title' => 'Wifi Desember',
            'amount' => '300.000',
            'category_id' => $this->category->id,
            'paid_by' => $this->treasurer->id,
            'expense_date' => now()->toDateString(),
            'split_type' => 'equal',
            'participants' => [$this->treasurer->id, $this->member->id],
            ...$overrides,
        ];
    }

    public function test_equal_expense_is_saved_with_shares(): void
    {
        $this->actingAs($this->member)
            ->post(route('houses.expenses.store', $this->house), $this->payload())
            ->assertRedirect(route('houses.expenses.index', $this->house));

        $expense = Expense::first();
        $this->assertSame(300000, $expense->amount);
        $this->assertSame([150000, 150000], $expense->shares()->pluck('amount')->all());
    }

    public function test_exact_shares_must_add_up_to_amount(): void
    {
        $this->actingAs($this->member)
            ->post(route('houses.expenses.store', $this->house), $this->payload([
                'split_type' => 'exact',
                'shares' => [$this->treasurer->id => '200.000', $this->member->id => '90.000'],
            ]))
            ->assertSessionHasErrors(['shares' => 'Total bagian Rp290.000, harus sama dengan total pengeluaran Rp300.000.']);

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_payer_must_be_house_member(): void
    {
        $this->actingAs($this->member)
            ->post(route('houses.expenses.store', $this->house), $this->payload(['paid_by' => User::factory()->create()->id]))
            ->assertSessionHasErrors('paid_by');
    }

    public function test_future_date_is_rejected(): void
    {
        $this->actingAs($this->member)
            ->post(route('houses.expenses.store', $this->house), $this->payload(['expense_date' => now()->addDay()->toDateString()]))
            ->assertSessionHasErrors('expense_date');
    }

    public function test_member_cannot_edit_someone_elses_expense(): void
    {
        $this->actingAs($this->treasurer)->post(route('houses.expenses.store', $this->house), $this->payload());
        $expense = Expense::first();

        $this->actingAs($this->member)
            ->delete(route('houses.expenses.destroy', [$this->house, $expense]))
            ->assertForbidden();
    }

    public function test_treasurer_can_delete_any_expense(): void
    {
        $this->actingAs($this->member)->post(route('houses.expenses.store', $this->house), $this->payload());
        $expense = Expense::first();

        $this->actingAs($this->treasurer)
            ->delete(route('houses.expenses.destroy', [$this->house, $expense]))
            ->assertRedirect();

        $this->assertDatabaseCount('expense_shares', 0);
    }

    public function test_expense_from_other_house_is_not_reachable(): void
    {
        $other = Expense::factory()->create();

        $this->actingAs($this->treasurer)
            ->get(route('houses.expenses.show', [$this->house, $other]))
            ->assertNotFound();
    }

    public function test_search_and_category_filter(): void
    {
        $this->actingAs($this->treasurer)->post(route('houses.expenses.store', $this->house), $this->payload(['title' => 'Wifi Desember']));
        $this->actingAs($this->treasurer)->post(route('houses.expenses.store', $this->house), $this->payload([
            'title' => 'Isi ulang galon', 'amount' => '20.000', 'category_id' => Category::factory()->create()->id,
        ]));

        $this->actingAs($this->member)
            ->get(route('houses.expenses.index', [$this->house, 'q' => 'galon']))
            ->assertSee('Isi ulang galon')
            ->assertDontSee('Wifi Desember');

        $this->actingAs($this->member)
            ->get(route('houses.expenses.index', [$this->house, 'category' => $this->category->id]))
            ->assertSee('Wifi Desember')
            ->assertDontSee('Isi ulang galon');
    }

    public function test_copy_last_month_copies_routine_bills_once(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 20));
        $this->actingAs($this->treasurer)->post(route('houses.expenses.store', $this->house), $this->payload(['title' => 'Wifi November']));

        $this->travelTo(now()->setDate(2026, 12, 10));
        $this->actingAs($this->treasurer)->post(route('houses.expenses.copy', $this->house))->assertSessionHas('success');
        $this->actingAs($this->treasurer)->post(route('houses.expenses.copy', $this->house))->assertSessionHas('error');

        $copy = Expense::latest('id')->first();
        $this->assertSame('Wifi Desember', $copy->title);
        $this->assertSame('2026-12-10', $copy->expense_date->toDateString());
        $this->assertSame(2, Expense::count());
    }

    public function test_copy_last_month_leaves_out_former_members(): void
    {
        $former = User::factory()->create();
        $this->house->members()->attach($former->id, ['role' => 'anggota', 'joined_at' => now()]);
        $cleaning = Category::factory()->create(['name' => 'Kebersihan']);

        $this->travelTo(now()->setDate(2026, 11, 20));
        $this->actingAs($this->treasurer)->post(route('houses.expenses.store', $this->house), $this->payload([
            'title' => 'Wifi November',
            'participants' => [$this->treasurer->id, $this->member->id, $former->id],
        ]));
        $this->actingAs($this->treasurer)->post(route('houses.expenses.store', $this->house), $this->payload([
            'title' => 'Iuran kebersihan November', 'amount' => '50.000', 'category_id' => $cleaning->id, 'paid_by' => $former->id,
        ]));
        $this->house->members()->detach($former->id);

        $this->travelTo(now()->setDate(2026, 12, 10));
        $this->actingAs($this->treasurer)->post(route('houses.expenses.copy', $this->house))->assertSessionHas('success');

        $copy = Expense::firstWhere('title', 'Wifi Desember');
        $this->assertSame('equal', $copy->split_type);
        $this->assertEquals([$this->treasurer->id => 150000, $this->member->id => 150000], $copy->shares()->pluck('amount', 'user_id')->all());
        $this->assertFalse(Expense::where('title', 'Iuran kebersihan Desember')->exists());
    }

    public function test_expense_with_former_member_is_locked(): void
    {
        $former = User::factory()->create();
        $this->house->members()->attach($former->id, ['role' => 'anggota', 'joined_at' => now()]);
        $this->actingAs($this->treasurer)->post(route('houses.expenses.store', $this->house), $this->payload([
            'participants' => [$this->treasurer->id, $this->member->id, $former->id],
        ]));
        $expense = Expense::first();
        $this->house->members()->detach($former->id);

        $this->actingAs($this->treasurer)->delete(route('houses.expenses.destroy', [$this->house, $expense]))->assertForbidden();
        $this->actingAs($this->treasurer)->get(route('houses.expenses.edit', [$this->house, $expense]))->assertForbidden();
        $this->actingAs($this->treasurer)->get(route('houses.expenses.show', [$this->house, $expense]))
            ->assertOk()
            ->assertSee('melibatkan anggota yang sudah keluar')
            ->assertDontSee('Hapus pengeluaran');
        $this->assertSame(1, Expense::count());
    }

    public function test_updating_expense_replaces_its_shares(): void
    {
        $this->actingAs($this->treasurer)->post(route('houses.expenses.store', $this->house), $this->payload());
        $expense = Expense::first();

        $this->actingAs($this->treasurer)->put(route('houses.expenses.update', [$this->house, $expense]), $this->payload([
            'amount' => '100.000',
            'split_type' => 'exact',
            'shares' => [$this->treasurer->id => '70.000', $this->member->id => '30.000'],
        ]))->assertRedirect();

        $this->assertEquals([$this->treasurer->id => 70000, $this->member->id => 30000], $expense->shares()->pluck('amount', 'user_id')->all());
    }
}
