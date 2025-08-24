<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Education>
 */
class EducationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'duration'        => $this->faker->randomElement(['2015-2019', '2016-2020', '2017-2021', '2018-2022', '2019-2023']),
            'institutionName' => $this->faker->company . ' University',
            'field'           => $this->faker->word(),
            'details'         => $this->faker->sentence(12),
        ];
    }
}
