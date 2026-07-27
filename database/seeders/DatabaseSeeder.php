<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\ForumCategorySeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ForumCategorySeeder::class,
        ]);
    }
}