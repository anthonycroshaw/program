<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'channel' => fake()->randomElement(['BBC','Sky','Prime','Disney']),
            'category' => fake()->randomElement(['Drama','Documentary','Film','Comedy']),
            'is_watched' => fake()->boolean(),
        ];
    }
}

    
