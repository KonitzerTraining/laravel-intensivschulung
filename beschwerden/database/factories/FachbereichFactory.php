<?php

namespace Database\Factories;

use App\Models\Fachbereich;
use Illuminate\Database\Eloquent\Factories\Factory;

// Factories erzeugen Testdaten – in Tests und Seedern
// → Handbuch 5.3 „Seeder und Factories“
/** @extends Factory<Fachbereich> */
class FachbereichFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kuerzel' => strtoupper(fake()->unique()->lexify('???')),
            'name' => fake()->randomElement([
                'Tiefbauamt', 'Ordnungsamt', 'Grünflächenamt', 'Abfallwirtschaft', 'Bürgerservice',
                'Bauordnung', 'Umweltamt', 'Jugendamt', 'Sozialamt', 'Kämmerei',
            ]),
            'email' => fake()->safeEmail(),
            'aktiv' => true,
        ];
    }

    // Zustand („state“) für Sonderfälle: Fachbereich::factory()->inaktiv()->create()
    public function inaktiv(): static
    {
        return $this->state(['aktiv' => false]);
    }
}
