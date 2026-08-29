<?php

namespace App\Console\Commands;

use App\Models\MembershipPayment;
use Illuminate\Console\Command;

class ExpireMemberships extends Command
{
    protected $signature = 'memberships:expire';

    protected $description = 'Expire memberships whose expiration date has passed';

    public function handle()
    {
        $payments = MembershipPayment::with('user')
            ->where('payment_status', 'approved')
            ->whereNotNull('membership_expires_at')
            ->whereDate('membership_expires_at', '<=', now())
            ->get();

        foreach ($payments as $payment) {

            if ($payment->user->status !== 'inactive') {

                $payment->user->update([

                    'status' => 'inactive',

                ]);

            }

        }

        $this->info($payments->count().' membership(s) inactive.');

        return self::SUCCESS;
    }
}
