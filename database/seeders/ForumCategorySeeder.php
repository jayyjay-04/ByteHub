<?php

namespace Database\Seeders;

use App\Models\ForumCategory;
use Illuminate\Database\Seeder;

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
                'description' => 'Technology discussions',
            ],

            [
                'name' => 'Programming',
                'description' => 'Programming and software development discussions',
            ],

            [
                'name' => 'Others',
                'description' => 'Other discussions that do not fit the available categories',
            ],

        ];

        foreach ($categories as $category) {

            ForumCategory::updateOrCreate(

                [
                    'name' => $category['name'],
                ],

                $category

            );

        }
    }
}
