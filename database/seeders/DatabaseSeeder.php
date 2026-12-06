<?php

namespace Database\Seeders;

use App\Models\Logo;
use App\Models\Pedido;
use App\Models\TipoPrenda;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(TipoPrendaSeeder::class);

        // Administradora del sistema
        User::factory()->admin()->create([
            'name' => 'Mali',
            'email' => 'admin@bordadosmali.test',
        ]);

        // Clientes de ejemplo, cada uno con 2 pedidos
        $tipos = TipoPrenda::all();

        $clientes = User::factory(2)->create()->push(
                User::factory()->create([
                    'name' => 'Cliente de prueba',
                    'email' => 'cliente@bordadosmali.test',
                ])
            );

            $clientes->each(function ($cliente) use ($tipos) {
            Pedido::factory(2)
                ->for($cliente, 'cliente')
                ->has(Logo::factory()->count(2), 'logos')
                ->create()
                ->each(function ($pedido) use ($tipos) {
                    $prendas = $tipos->random(2)->mapWithKeys(
                        fn ($tipo) => [$tipo->id => ['cantidad' => rand(1, 20)]]
                    );

                    $pedido->tiposPrenda()->attach($prendas->all());
                });
        });
    }
}