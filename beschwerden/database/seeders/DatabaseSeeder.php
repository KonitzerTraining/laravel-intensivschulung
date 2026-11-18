<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Einstieg für: php artisan db:seed  bzw.  php artisan migrate:fresh --seed
// → Handbuch 5.3 „Seeder und Factories“
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StammdatenSeeder::class,
            BenutzerSeeder::class,
            BeschwerdeSeeder::class,
        ]);
    }
}
