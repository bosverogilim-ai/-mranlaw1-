<?php

namespace Database\Factories;

use App\Models\ConsultationSlot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConsultationSlotFactory extends Factory
{
    protected $model = ConsultationSlot::class;

    public function definition(): array
    {
        $start = now()->addDays($this->faker->numberBetween(1, 21))->setTime($this->faker->numberBetween(9, 16), 0);

        return [
            'lawyer_id' => User::factory()->lawyer(),
            'start_time' => $start,
            'end_time' => (clone $start)->addHour(),
            'is_booked' => false,
        ];
    }
}
