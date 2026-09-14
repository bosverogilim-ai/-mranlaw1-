<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'), // Uniform standard development password
            'role' => 3, // Defaults safely to client status
            'remember_token' => Str::random(10),
        ];
    }

    // State designation to clearly structure a Super Admin account
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 1,
        ]);
    }

    // State designation to clearly structure a Lawyer account
    public function lawyer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 2,
        ]);
    }
}