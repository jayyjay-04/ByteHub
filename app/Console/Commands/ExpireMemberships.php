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

            if ($payment->user->status !== 'expired') {

                $payment->user->update([

                    'status' => 'expired',

                ]);

            }

        }

        $this->info($payments->count().' membership(s) expired.');

        return self::SUCCESS;
    }
}
