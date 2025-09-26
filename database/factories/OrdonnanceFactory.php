<?php

namespace Database\Factories;

use App\Models\Ordonnance;
use App\Models\Consultation;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrdonnanceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Ordonnance::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'consultation_id' => Consultation::factory(), // Will create a new consultation if not provided
            'date_ordo' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'notes' => $this->faker->paragraph,
        ];
    }
}
