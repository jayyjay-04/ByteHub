<?php

namespace Database\Seeders;

use App\Models\MemberProfile;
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

        $admin = User::updateOrCreate(
            [
                'email' => 'csbyte.bulsu.mc@gmail.com',
            ],
            [
                'username' => 'Admin',
                'email' => 'csbyte.bulsu.mc@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('CSBYTEAdmin23!'),
                'role' => 'admin',
                'status' => 'active',
                'remember_token' => null,
            ]
        );

        MemberProfile::updateOrCreate(
            [
                'user_id' => $admin->id,
            ],
            [
                'student_number' => '2023123456',
                'membership_id' => '15101',
                'qr_token' => null,
                'qr_code_path' => null,

                'first_name' => 'CS BYTE',
                'middle_name' => null,
                'last_name' => 'Administrator',

                'facebook_link' => 'https://www.facebook.com/CSBYTEofficial',
                'mobile_number' => '09123456789',

                'address' => 'Triple Junction Subdivision, Matungao, Bulakan, Bulacan',

                'date_of_birth' => '2023-08-10',
                'gender' => null,

                'course' => 'BSIT',
                'year_level' => '4',
                'section' => 'A',
            ]
        );
    }
}
