<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:40px;">

    <div style="max-width:600px;margin:auto;background:white;padding:30px;border-radius:8px;">

        <h2 style="color:#123f5e;">
            ByteHub Payment Approved
        </h2>

        <p>
            Hello
            <strong>
                {{ $payment->user->memberProfile->first_name ?? $payment->user->username }}
            </strong>,
        </p>

        <p>
            Your payment has been reviewed and approved.
        </p>

        <div style="margin:25px 0;padding:20px;background:#f5f5f5;border-radius:6px;">

            <p style="margin:0 0 10px 0;">
                <strong>Payment Type:</strong>
                {{ ucfirst($payment->fee_type) }}
            </p>

            <p style="margin:0 0 10px 0;">
                <strong>Payment Title:</strong>
                {{ $payment->payment_title ?? 'N/A' }}
            </p>

            <p style="margin:0;">
                <strong>Amount:</strong>
                ₱{{ number_format($payment->amount, 2) }}
            </p>

        </div>

        <p>
            Thank you for completing your payment.
        </p>

        <p>
            You may now log in to your ByteHub account to view your updated payment status.
        </p>

        <p style="margin-top:30px;color:#777;font-size:13px;">
            This is an automated email from ByteHub. Please do not reply to this email.
        </p>

    </div>

</body>

</html>
