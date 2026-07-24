<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'user:make-admin {email}';

    protected $description = 'Make a user admin';

    public function handle()
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('User not found');

            return;
        }

        $user->role = 'admin';
        $user->status = 'active';
        $user->save();

        $this->info('User is now admin');
    }
}
