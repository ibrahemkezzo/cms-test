<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'subject' => $this->faker->sentence(4), // Realistic subject
            'message' => $this->faker->paragraphs(3, true), // Realistic message
            'is_read' => $this->faker->boolean(50), // 50% read
            'is_replied' => $this->faker->boolean(30), // 30% replied
        ];
    }
}
