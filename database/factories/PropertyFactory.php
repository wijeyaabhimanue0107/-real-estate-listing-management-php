<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'property_image' => 'properties/test.jpg',
            'description' => fake()->paragraph(),
            'location' => fake()->address(),
            'price' => fake()->randomFloat(2, 10000, 1000000),
            'contact_number' => fake()->phoneNumber(),
            'listing_date' => fake()->date(),
        ];
    }
}
