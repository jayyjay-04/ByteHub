<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:40px;">

    <div style="max-width:600px;margin:auto;background:white;padding:30px;border-radius:8px;">

        <h2 style="color:#123f5e;">
            ByteHub Payment Rejected
        </h2>

        <p>
            Hello
            <strong>
                {{ $payment->user->memberProfile->first_name ?? $payment->user->username }}
            </strong>,
        </p>

        <p>
            Your payment has been reviewed and unfortunately was rejected.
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

            <p style="margin:0 0 10px 0;">
                <strong>Amount:</strong>
                ₱{{ number_format($payment->amount, 2) }}
            </p>

            <p style="margin:15px 0 5px 0;">
                <strong>Reason for Rejection:</strong>
            </p>

            <div style="padding:12px;background:white;border-left:4px solid #914944;">
                {{ $payment->rejection_reason }}
            </div>

        </div>

        <p>
            Please review the reason above and submit the required payment information again if applicable.
        </p>

        <p>
            You may log in to your ByteHub account to review your payment information.
        </p>

        <p style="margin-top:30px;color:#777;font-size:13px;">
            This is an automated email from ByteHub. Please do not reply to this email.
        </p>

    </div>

</body>

</html>
