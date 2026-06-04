<?php

namespace Database\Factories;

use App\Models\Fitness_classes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fitness_classes>
 */
class Fitness_classesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'Trainer_id' => $this->faker->numberBetween(1, 100),
            'Class_name' => $this->faker->word(),
            'max_capacity' => $this->faker->numberBetween(10, 50),
            'Schedule' => $this->faker->dateTime()->format('Y-m-d H:i:s'),
        ];
    }
}
