<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Marca;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cost = $this->faker->numberBetween(1000, 50000); // 10.00 a 500.00
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'marca_id' => Marca::factory(),
            'qtd' => $this->faker->numberBetween(1, 100),
            'cost_price' => $cost,
            'sales_price' => $cost + $this->faker->numberBetween(500, 20000), // Lucro de 5.00 a 200.00
            'status' => 'active',
        ];
    }
}
