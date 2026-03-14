<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Produto;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CartItem>
 */
class CartItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sale_id' => Sale::factory(),
            'product_id' => Produto::factory(),
            'quantity' => $this->faker->numberBetween(1, 5),
            'price_at_purchase' => 0, // Será preenchido pelo seeder baseado no produto
        ];
    }
}
