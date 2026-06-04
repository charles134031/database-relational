<?php

namespace Database\Factories;

use App\Models\Trainers;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends Factory<Trainers>
 */
class TrainersFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Branch_id' => $this->faker->numberBetween(1, 100),
            'Name' => $this->faker->name(),
            'Specialization' => $this->faker->word(),
            'Hire_date' => $this->faker->date(),
        ];
    }
}
