<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TipoPrenda;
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

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $tipos = ['Camisa', 'Playera', 'Gorra', 'Chaleco', 'Chamarra', 'Sudadera', 'overol', 'pantalon'];

        foreach ($tipos as $tipo) {
            TipoPrenda::firstOrCreate(['nombre' => $tipo]);
        }
    }
}
