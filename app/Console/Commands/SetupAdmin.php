<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class SetupAdmin extends Command
{
    protected $signature = 'admin:setup';

    protected $description = 'Create the first administrator account';

    public function handle(): int
    {
        /*
        |--------------------------------------------------------------------------
        | Check Existing Administrator
        |--------------------------------------------------------------------------
        */

        if (User::where('role', 'admin')->exists()) {

            $this->error('An administrator account already exists.');

            $this->line(
                'The first administrator setup can only be used when no administrator exists.'
            );

            return self::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | Admin Username
        |--------------------------------------------------------------------------
        */

        $username = $this->ask('Admin username');

        /*
        |--------------------------------------------------------------------------
        | Admin Email
        |--------------------------------------------------------------------------
        */

        $email = $this->ask('Admin email');

        /*
        |--------------------------------------------------------------------------
        | Admin Password
        |--------------------------------------------------------------------------
        */

        $password = $this->secret('Admin password (input is hidden)');

        $passwordConfirmation = $this->secret(
            'Confirm admin password (input is hidden)'
        );

        /*
        |--------------------------------------------------------------------------
        | Validate Input
        |--------------------------------------------------------------------------
        */

        $validator = Validator::make(
            [
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'username' => [
                    'required',
                    'string',
                    'max:255',
                    'unique:users,username',
                ],

                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],

                'password' => [
                    'required',
                    'string',
                    'confirmed',
                    Password::defaults(),
                ],
            ]
        );

        if ($validator->fails()) {

            $this->error('Admin setup failed.');

            foreach ($validator->errors()->all() as $error) {

                $this->line('- '.$error);

            }

            return self::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | Create Administrator
        |--------------------------------------------------------------------------
        */

        User::create([
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'active',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info('Administrator account created successfully.');

        $this->line(
            'You can now log in using the credentials you provided.'
        );

        $this->warn(
            'For security, change the administrator password after your first login.'
        );

        return self::SUCCESS;
    }
}
