<?php

namespace Database\Factories;

use App\Models\LegalCase;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LegalCaseFactory extends Factory
{
    protected $model = LegalCase::class;

    public function definition(): array
    {
        return [
            // Removed ->unique() from the year() call to prevent Faker pool exhaustion
            'case_number' => 'CASE-' . $this->faker->year() . '-' . Str::random(4) . '-' . $this->faker->numberBetween(1000, 9999),
            'title' => $this->faker->catchPhrase() . ' vs. State Entity',
            'description' => $this->faker->text(400),
            'status' => $this->faker->randomElement(['open', 'won', 'lost', 'settled', 'closed']),
        ];
    }
}