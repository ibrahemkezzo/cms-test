<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
protected $model = Media::class;

    public function definition(): array
    {
        return [
            'model_type' => 'App\Models\Article', // Assuming attached to Article
            'model_id' => 0, // Will be set in seeder
            'collection_name' => 'featured_image', // Or 'gallery'
            'name' => $this->faker->word(),
            'file_name' => $this->faker->word() . '.jpg',
            'mime_type' => 'image/jpeg',
            'disk' => 'public',
            'size' => $this->faker->numberBetween(1000, 1000000),
            'manipulations' => json_encode([]),
            'custom_properties' => json_encode([]),
            'generated_conversions' => json_encode([]),
            'order_column' => 1,
        ];
    }
}
