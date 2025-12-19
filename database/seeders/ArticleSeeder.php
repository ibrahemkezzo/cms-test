<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $tags = Tag::all(); // Existing 20 tags

        Article::factory(50)->create()->each(function ($article) use ($tags) {


            // Attach 2-5 random existing tags
            $randomTags = $tags->random(rand(2, 5))->pluck('id');
            $article->tags()->attach($randomTags);

            // No media creation as per request
        });
    }
}
