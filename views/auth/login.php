<?php
/** @var string $title */
$flashes = flash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Sign in') ?></title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/styles.css')) ?>">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="auth-header">
            <span class="brand-logo">P1</span>
            <h1>PanipOne</h1>
            <p>Barangay Panipuan Executive Portal</p>
        </div>

        <?php if (!empty($flashes['error'])): ?>
            <div class="flash flash-error"><?= e($flashes['error']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('/login')) ?>" class="auth-form">
            <?= csrf_field() ?>
            <label>
                <span>Authorization ID</span>
                <input type="email" name="email" autocomplete="username"
                       value="<?= e(old('email')) ?>" required maxlength="190"
                       placeholder="admin@panipuan.gov">
            </label>
            <label>
                <span>Security Key</span>
                <input type="password" name="password" autocomplete="current-password"
                       required minlength="3" maxlength="255" placeholder="••••••••">
            </label>
            <button type="submit" class="btn btn-primary">Initialize System</button>
        </form>

        <div class="auth-hint">
            <p><strong>Internal test accounts</strong></p>
            <ul>
                <li>admin@panipuan.gov / admin123</li>
                <li>captain@panipuan.gov / captain123</li>
                <li>secretary@panipuan.gov / secretary123</li>
                <li>tanod@panipuan.gov / tanod123</li>
                <li>kagawad@panipuan.gov / kagawad123</li>
                <li>resident@panipone.ph / resident123</li>
            </ul>
        </div>
    </div>
</body>
</html>
