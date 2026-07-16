<?php

namespace Database\Seeders;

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
        $user = User::factory()->create([
            'name' => 'Prueba Funcionando',
            'email' => 'prueba123@gmail.com',
            'password' => bcrypt('prueba1234##'),
        ]);

        \App\Models\Task::factory(15)->create([
            'user_id' => $user->id,
        ]);
    }
}
