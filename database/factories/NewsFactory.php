<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'content' => fake()->paragraph()."\n\n".fake()->paragraph(3),
            'image' => null,
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
        ];
    }
}
