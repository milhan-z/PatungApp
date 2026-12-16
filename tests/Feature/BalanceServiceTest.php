<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\House;
use App\Models\Settlement;
use App\Models\User;
use App\Services\BalanceService;
use App\Services\ExpenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalanceServiceTest extends TestCase
{
    use RefreshDatabase;

    private BalanceService $service;

    private House $house;

    /** @var array<string, User> */
    private array $people;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(BalanceService::class);

        $this->people = [];
        foreach (['hilman', 'wildan', 'dimas', 'raka'] as $name) {
            $this->people[$name] = User::factory()->create(['name' => ucfirst($name)]);
        }

        $this->house = House::factory()->create(['created_by' => $this->people['hilman']->id]);
        foreach ($this->people as $user) {
            $this->house->members()->attach($user->id, ['role' => 'anggota', 'joined_at' => now()]);
        }

        $everyone = collect($this->people)->pluck('id')->all();
        $category = Category::factory()->create();
        $expenses = app(ExpenseService::class);

        $expenses->create($this->house, $this->people['hilman'], [
            'title' => 'Wifi', 'amount' => 300000, 'category_id' => $category->id,
            'paid_by' => $this->people['hilman']->id, 'expense_date' => '2026-12-01',
            'split_type' => 'equal', 'participants' => $everyone,
        ]);

        $expenses->create($this->house, $this->people['wildan'], [
            'title' => 'Galon', 'amount' => 20000, 'category_id' => $category->id,
            'paid_by' => $this->people['wildan']->id, 'expense_date' => '2026-12-02',
            'split_type' => 'equal', 'participants' => $everyone,
        ]);
    }

    public function test_balances_for_four_person_house(): void
    {
        $this->assertSame([
            $this->people['hilman']->id => 220000,
            $this->people['wildan']->id => -60000,
            $this->people['dimas']->id => -80000,
            $this->people['raka']->id => -80000,
        ], $this->service->balancesFor($this->house));
    }

    public function test_suggestions_for_four_person_house(): void
    {
        $suggestions = $this->service->suggestions($this->service->balancesFor($this->house));

        $hilman = $this->people['hilman']->id;
        $this->assertEqualsCanonicalizing([
            ['from' => $this->people['wildan']->id, 'to' => $hilman, 'amount' => 60000],
            ['from' => $this->people['dimas']->id, 'to' => $hilman, 'amount' => 80000],
            ['from' => $this->people['raka']->id, 'to' => $hilman, 'amount' => 80000],
        ], $suggestions);
    }

    public function test_pending_settlement_does_not_change_balance(): void
    {
        $before = $this->service->balancesFor($this->house);

        $this->settlement('pending');

        $this->assertSame($before, $this->service->balancesFor($this->house));
    }

    public function test_rejected_settlement_does_not_change_balance(): void
    {
        $before = $this->service->balancesFor($this->house);

        $this->settlement('rejected');

        $this->assertSame($before, $this->service->balancesFor($this->house));
    }

    public function test_confirmed_settlement_reduces_debt(): void
    {
        $this->settlement('confirmed');

        $balances = $this->service->balancesFor($this->house);

        $this->assertSame(140000, $balances[$this->people['hilman']->id]);
        $this->assertSame(0, $balances[$this->people['dimas']->id]);
    }

    private function settlement(string $status): void
    {
        Settlement::factory()->create([
            'house_id' => $this->house->id,
            'from_user_id' => $this->people['dimas']->id,
            'to_user_id' => $this->people['hilman']->id,
            'amount' => 80000,
            'status' => $status,
        ]);
    }
}
