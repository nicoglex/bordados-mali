<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoPrenda;

class TipoPrendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = ['Camisa', 'Playera', 'Gorra', 'Chaleco', 'Chamarra', 'Sudadera', 'Overol', 'Pantalón'];

        foreach ($tipos as $tipo) {
            TipoPrenda::firstOrCreate(['nombre' => $tipo]);
        }
    }
}
