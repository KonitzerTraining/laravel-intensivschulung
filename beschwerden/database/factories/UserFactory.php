<?php

namespace Database\Factories;

use App\Enums\Rolle;
use App\Models\Fachbereich;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// → Handbuch 5.3 „Seeder und Factories“
/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'benutzername' => fake()->unique()->userName(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('schulung'),
            'remember_token' => Str::random(10),
            'rolle' => Rolle::Sachbearbeitung,
            'fachbereich_id' => Fachbereich::factory(),
        ];
    }

    public function leitung(): static
    {
        return $this->state(['rolle' => Rolle::Leitung, 'fachbereich_id' => null]);
    }

    public function unverified(): static
    {
        return $this->state(['email_verified_at' => null]);
    }
}
