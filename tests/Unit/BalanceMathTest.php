<?php

namespace Tests\Unit;

use App\Services\BalanceService;
use PHPUnit\Framework\TestCase;

class BalanceMathTest extends TestCase
{
    public function test_split_equally_gives_remainder_to_first_member(): void
    {
        $service = new BalanceService;

        $this->assertSame([1 => 33334, 2 => 33333, 3 => 33333], $service->splitEqually(100000, [1, 2, 3]));
        $this->assertSame([2 => 3, 5 => 3, 9 => 2], $service->splitEqually(8, [9, 5, 2]));
    }

    public function test_split_equally_always_sums_to_amount(): void
    {
        $service = new BalanceService;

        foreach ([1, 7, 999, 100001, 2500000] as $amount) {
            $this->assertSame($amount, array_sum($service->splitEqually($amount, [4, 8, 15, 16, 23, 42, 7])));
        }
    }

    public function test_suggestions_never_exceed_n_minus_one_transfers(): void
    {
        $suggestions = (new BalanceService)->suggestions([1 => 50000, 2 => 30000, 3 => -10000, 4 => -25000, 5 => -45000]);

        $this->assertLessThanOrEqual(4, count($suggestions));
        $this->assertSame(80000, array_sum(array_column($suggestions, 'amount')));
    }

    public function test_settled_house_needs_no_transfers(): void
    {
        $this->assertSame([], (new BalanceService)->suggestions([1 => 0, 2 => 0]));
    }
}
