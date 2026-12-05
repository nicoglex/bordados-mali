<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PedidoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nombre' => fake()->randomElement(['Uniformes', 'Playeras', 'Gorras', 'Chamarras']) . ' ' . fake()->company(),
            'estado' => 'pendiente',
            'fecha_entrega' => fake()->dateTimeBetween('+3 days', '+1 month'),
            'notas' => fake()->optional()->sentence(),
        ];
    }

    public function listo(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => 'listo',
        ]);
    }
}