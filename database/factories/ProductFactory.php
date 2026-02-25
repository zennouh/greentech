<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produit>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => $this->faker->title(),
            "price" => $this->faker->numberBetween(1, 999),
            "stock" =>  $this->faker->randomDigit(),
            "image" => "uploads/" .$this->faker->uuid() . ".jpg" ,
            "category_id" => Category::factory(),
        ];
    }
}
