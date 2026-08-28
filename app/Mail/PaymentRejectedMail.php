<?php

namespace App\Mail;

use App\Models\MembershipPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public MembershipPayment $payment;

    public function __construct(MembershipPayment $payment)
    {
        $this->payment = $payment;
    }

    public function build()
    {
        return $this
            ->subject('ByteHub Payment Rejected')
            ->view('emails.payment-rejected');
    }
}
