<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
protected $model = Article::class;

 public function definition(): array
    {
        $categories = Category::all(); // Existing 10 categories
        $editors = User::role('editor')->get(); // Existing 5 editors
        $title = $this->faker->sentence(5); // Exactly 5 words for title
        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => $this->faker->paragraphs(20, true), // ~200-300 words (>100 words)
            'category_id' => $categories->random()->id, // Assign random existing category
            'user_id' => $editors->random()->id, // Will be set in seeder (editors only)
            'is_published' => $this->faker->boolean(80), // 80% published
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function published(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'is_published' => true,
                'published_at' => now(),
            ];
        });
    }
}
