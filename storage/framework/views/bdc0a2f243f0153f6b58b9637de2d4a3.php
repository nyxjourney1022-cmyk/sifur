<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode Reset Password</title>
    <style>
        body { margin: 0; padding: 0; background: #F4EFE6; font-family: 'Inter', Arial, sans-serif; color: #2A2420; }
        .wrap { max-width: 520px; margin: 40px auto; background: #fff; border-radius: 24px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.07); }
        .header { background: #8A5A3B; padding: 36px 40px 28px; text-align: center; }
        .header h1 { margin: 0; color: #fff; font-size: 22px; font-weight: 700; letter-spacing: -0.3px; }
        .header p  { margin: 6px 0 0; color: rgba(255,255,255,0.75); font-size: 13px; }
        .body { padding: 36px 40px; }
        .greeting { font-size: 15px; margin-bottom: 16px; }
        .desc { font-size: 14px; color: #4A413A; line-height: 1.6; margin-bottom: 28px; }
        .otp-box { background: #F4EFE6; border: 2px dashed #8A5A3B; border-radius: 16px; padding: 24px; text-align: center; margin-bottom: 28px; }
        .otp-code { font-size: 42px; font-weight: 800; letter-spacing: 10px; color: #8A5A3B; font-family: 'Courier New', monospace; }
        .otp-hint { font-size: 12px; color: #4A413A; margin-top: 8px; }
        .expire { background: #FFF8F0; border-left: 3px solid #8A5A3B; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #4A413A; margin-bottom: 24px; }
        .warning { background: #FEF2F2; border-left: 3px solid #ef4444; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #7f1d1d; margin-bottom: 24px; }
        .footer { background: #F4EFE6; padding: 20px 40px; text-align: center; font-size: 12px; color: #4A413A; border-top: 1px solid #EBE3D4; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <h1><?php echo e($storeName); ?></h1>
        <p>Reset Password</p>
    </div>
    <div class="body">
        <p class="greeting">Halo 👋</p>
        <p class="desc">
            Kami menerima permintaan reset password untuk akun dengan email
            <strong><?php echo e($email); ?></strong>.<br>
            Gunakan kode berikut untuk melanjutkan.
        </p>

        <div class="otp-box">
            <div class="otp-code"><?php echo e($otp); ?></div>
            <p class="otp-hint">Kode reset password 6 digit</p>
        </div>

        <div class="expire">
            ⏱ Kode ini berlaku selama <strong>10 menit</strong> dan hanya bisa digunakan sekali.
        </div>

        <div class="warning">
            🔒 Jika kamu tidak meminta reset password, abaikan email ini. Password kamu aman dan tidak akan berubah.
        </div>
    </div>
    <div class="footer">
        &copy; <?php echo e(date('Y')); ?> <?php echo e($storeName); ?> &nbsp;·&nbsp; Jangan balas email ini
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/emails/reset-password-otp.blade.php ENDPATH**/ ?>