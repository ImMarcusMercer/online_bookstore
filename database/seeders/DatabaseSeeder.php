<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BookStoreSeeder::class,
            ActivitySixSeeder::class,
        ]);

        if ((bool) env('LAB7_RUN_MASS_SEEDER', false)) {
            $this->call(MassBookSeeder::class);
        }
    }
}
