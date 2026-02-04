<?php

namespace Database\Seeders;

use App\Models\skill;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create();

        $user->profile()->create(['avatar' => 'photo.jpg']);

        $user->jobOffers()->createMany([
            ['title' => 'Développeur PHP'],
            ['title' => 'Designer UI']
        ]);

        $skills = skill::factory(2)->create();
        $user->profile->skills()->attach($skills);
    }
}
