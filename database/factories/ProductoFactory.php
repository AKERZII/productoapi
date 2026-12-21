<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    public function definition(): array
    {
        $slug = fake()->randomElement(['lavado', 'seco', 'planchado', 'express', 'edredon', 'tenis', 'traje', 'vestido', 'tapiz', 'cortinas']);

        return [
            'nombre' => fake()->unique()->words(3, true),
            'descripcion' => fake()->paragraph(2),
            'precio' => fake()->randomFloat(2, 30, 400),
            'existencia' => fake()->numberBetween(0, 50),
            'imagen1' => "/images/servicios/{$slug}-1.jpg",
            'imagen2' => "/images/servicios/{$slug}-2.jpg",
            'imagen3' => "/images/servicios/{$slug}-3.jpg",
        ];
    }
}
