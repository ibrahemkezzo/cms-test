<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
protected $model = Comment::class;

public function definition(): array
    {
        return [
            'article_id' => null, // Will be set in seeder
            'user_id' => $this->faker->boolean(50) ? null : null, // Will assign users if needed in seeder; for now, mostly guests
            'name' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'content' => $this->faker->paragraph(2),
            'is_approved' => $this->faker->boolean(70),
        ];
    }
}
