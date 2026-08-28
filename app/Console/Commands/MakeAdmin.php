<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'user:make-admin {email}';

    protected $description = 'Make a user admin';

    public function handle(): int
    {
        /*
        |--------------------------------------------------------------------------
        | Find User
        |--------------------------------------------------------------------------
        */

        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {

            $this->error('User not found.');

            return self::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | Check Existing Administrator
        |--------------------------------------------------------------------------
        */

        $existingAdmin = User::where('role', 'admin')
            ->where('id', '!=', $user->id)
            ->exists();

        if ($existingAdmin) {

            $this->error(
                'An administrator account already exists.'
            );

            $this->line(
                'Only one administrator account is allowed in the system.'
            );

            return self::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | Make User Administrator
        |--------------------------------------------------------------------------
        */

        $user->update([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->info(
            'User is now the administrator.'
        );

        return self::SUCCESS;
    }
}
