<?php

namespace Database\Factories;

use App\Models\BookDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookDetail>
 */
class BookDetailFactory extends Factory
{
    public function definition(): array {
    return [
        'publisher' => $this->faker->company(),
        'language' => 'Khmer',
        'page_count' => $this->faker->numberBetween(100, 500)
    ];
}

}
