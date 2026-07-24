otp.blade.php
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:40px;">

    <div style="max-width:600px;margin:auto;background:white;padding:30px;border-radius:8px;">

        <h2 style="color:#123f5e;">
            ByteHub Email Verification
        </h2>

        <p>
            Your One-Time Password (OTP) is:
        </p>

        <div style="font-size:36px;font-weight:bold;letter-spacing:8px;margin:30px 0;color:#123f5e;">
            <?php echo e($otp); ?>

        </div>

        <p>
            This code will expire in <strong>5 minutes</strong>.
        </p>

        <p>
            If you did not request this code, you may safely ignore this email.
        </p>

    </div>

</body>

</html>
<?php /**PATH C:\Users\JR\Bytehub\resources\views/emails/otp.blade.php ENDPATH**/ ?>