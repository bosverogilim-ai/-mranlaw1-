<?php

namespace Database\Factories;

use App\Models\LawyerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

class LawyerProfileFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = LawyerProfile::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bar_number' => 'BAR-' . $this->faker->unique()->numberBetween(10000, 99999),
            'specialty' => $this->faker->randomElement(['Corporate Law', 'Criminal Defense', 'Family Litigation', 'Intellectual Property', 'Real Estate']),
            'bio' => $this->faker->paragraph(3),
            'hourly_rate' => $this->faker->numberBetween(15000, 50000), 
            'is_active' => true,
        ];
    }
}