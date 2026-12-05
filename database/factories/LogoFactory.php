<?php

namespace Database\Factories;

use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

class LogoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pedido_id' => Pedido::factory(),
            'nombre' => fake()->words(2, true),
            'imagen' => null,
            'ubicacion' => fake()->randomElement(['Pecho izquierdo', 'Espalda', 'Manga', 'Frente de gorra']),
        ];
    }
}