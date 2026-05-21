<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Diary;
use App\Models\ToDo;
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
        ToDo::factory()->count(10)->create();
        Diary::factory()->count(15)->create();

        /*

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        */
    }
}
