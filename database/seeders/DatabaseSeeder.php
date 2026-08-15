<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ForumCategorySeeder::class,
        ]);

        User::updateOrCreate(
            [
                'email' => 'jayr13851@gmail.com',
            ],
            [
                'username' => 'admin',w
                'password' => Hash::make('admin123!'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );
    }
}