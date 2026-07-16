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
                'description' => 'Discussions related to coursework, assignments, examinations, and academic concerns.',
            ],

            [
                'name' => 'Organization Matter',
                'description' => 'Announcements, meetings, events, and other CS-BYTE organization discussions.',
            ],

            [
                'name' => 'Technology',
                'description' => 'Discussions about gadgets, software, cybersecurity, artificial intelligence, and emerging technologies.',
            ],

            [
                'name' => 'Programming',
                'description' => 'Questions, coding help, software development, programming languages, and algorithms.',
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
