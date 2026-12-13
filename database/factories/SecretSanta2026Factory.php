<?php

namespace Database\Factories;

use App\Models\SecretSanta2026;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SecretSanta2026>
 */
class SecretSanta2026Factory extends Factory
{
    protected $model = SecretSanta2026::class;

    public function definition()
    {
        return [
            'user_id' => null,
            'match_id' => null,
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->streetAddress(),
            'message' => fake()->sentences(3, true),
        ];
    }
}
