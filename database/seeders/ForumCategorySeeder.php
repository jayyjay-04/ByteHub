<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ForumCategory;

class ForumCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            [
                'name' => 'Academic',
                'description' => 'Academic discussions',
            ],

            [
                'name' => 'Organization',
                'description' => 'Organization discussions',
            ],

            [
                'name' => 'Technology',
                'description' => 'Technology and programming discussions',
            ],

        ];

        foreach ($categories as $category) {

            ForumCategory::firstOrCreate(

                ['name' => $category['name']],

                $category

            );

        }
    }
}