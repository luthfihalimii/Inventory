<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DivisionSeeder::class,
            PositionSeeder::class,
            GenerationSeeder::class,
            ItemCategorySeeder::class,
        ]);

        if (app()->environment(['local', 'testing'])) {
            $this->call([
                DemoDataSeeder::class,
            ]);
        }
    }
}
