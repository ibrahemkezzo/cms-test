<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = Article::all(); // Existing articles

        // Create 0-5 comments per article, assigned to existing articles
        $articles->each(function ($article) {
            Comment::factory(rand(0, 5))->create(['article_id' => $article->id]);
        });
    }
}
