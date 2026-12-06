<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command?->info(
            'No default users are seeded. To create an administrator, run: php artisan admin:create'
        );
    }
}
