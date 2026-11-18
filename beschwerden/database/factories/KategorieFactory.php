<?php

namespace Database\Factories;

use App\Models\Fachbereich;
use App\Models\Kategorie;
use Illuminate\Database\Eloquent\Factories\Factory;

// → Handbuch 5.3 „Seeder und Factories“
/** @extends Factory<Kategorie> */
class KategorieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            // Eine Factory als Wert legt den zugehörigen Datensatz gleich mit an
            'fachbereich_id' => Fachbereich::factory(),
            'frist_tage' => fake()->randomElement([3, 7, 14, 21]),
        ];
    }
}
