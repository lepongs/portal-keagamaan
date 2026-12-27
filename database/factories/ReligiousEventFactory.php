<?php

namespace Database\Factories;

use App\Models\ReligiousEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReligiousEvent>
 */
class ReligiousEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'speaker' => fake()->name(),
            'event_date' => fake()->dateTimeBetween('now', '+2 months'),
            'location' => fake()->randomElement(['Masjid Agung Al-Madani', 'Auditorium Ibn Khaldun', 'Aula Utama Kampus']),
            'description' => fake()->paragraph(3),
            'category' => fake()->randomElement(ReligiousEvent::CATEGORIES),
            'status' => 'akan_datang',
        ];
    }
}
