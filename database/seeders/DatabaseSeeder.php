<?php

namespace Database\Seeders;

use App\Models\ClientProfile;
use App\Models\ConsultationSlot;
use App\Models\LawyerProfile;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Principal Administrator',
            'email' => 'admin@lawfirm.com',
        ]);

        $lawyers = User::factory()
            ->count(20)
            ->lawyer()
            ->create()
            ->each(function ($user) {
                LawyerProfile::factory()->create([
                    'user_id' => $user->id,
                ]);
            });

        $clients = User::factory()
            ->count(80)
            ->create()
            ->each(function ($user) {
                ClientProfile::factory()->create([
                    'user_id' => $user->id,
                ]);
            });

        foreach ($clients as $client) {
            $caseCount = rand(1, 2);

            LegalCase::factory()
                ->count($caseCount)
                ->create([
                    'client_id' => $client->id,
                    'lawyer_id' => $lawyers->random()->id,
                ]);
        }

        foreach ($lawyers->take(8) as $lawyer) {
            ConsultationSlot::factory()
                ->count(3)
                ->create([
                    'lawyer_id' => $lawyer->id,
                ]);
        }
    }
}
