<?php

namespace Database\Factories;

use App\Models\EventCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $this->faker->locale('en_US');
        return [

            'event_category_id' => EventCategory::inRandomOrder()->first()?->id ?? EventCategory::factory(),
            'title' => $this->faker->unique()->sentence(3),
            'slug' => $this->faker->unique()->slug,
            'description' => $this->faker->paragraph,
            'event_date' => $this->faker->dateTimeBetween('+1 week', '+1 year'),
            'location' => $this->faker->city,
            'status' => $this->faker->randomElement(['draft', 'published']),
            'image' =>  $this->faker->imageUrl(),
        ];
    }
}
