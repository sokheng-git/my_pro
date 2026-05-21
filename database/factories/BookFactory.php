<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    public function definition(): array {
    return [
        'title' => $this->faker->sentence(4),
        'price' => $this->faker->randomFloat(2, 10, 100),
        'description' => $this->faker->text()
        
    ];
}

}
