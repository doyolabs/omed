<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Omed\Models\Post;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => mb_convert_case(fake()->words(4, true), MB_CASE_TITLE),
            'content' => fake()->text(),
        ];
    }
}
