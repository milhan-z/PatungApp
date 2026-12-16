<?php

namespace Database\Factories;

use App\Models\House;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<House>
 */
class HouseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Kos '.fake()->streetName(),
            'address' => fake()->streetAddress().', Surabaya',
            'invite_code' => House::generateInviteCode(),
            'payment_info' => null,
            'created_by' => User::factory(),
        ];
    }
}
