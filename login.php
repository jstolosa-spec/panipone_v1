<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        flash('error', 'Please enter both username and password.');
    } elseif (attempt_login($username, $password)) {
        flash('success', 'Welcome back!');
        redirect('dashboard.php');
    } else {
        flash('error', 'Invalid credentials or your account is inactive.');
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · <?= e(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/lucide-static@latest/font/lucide.css">
    <link rel="stylesheet" href="<?= asset('css/custom.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }</style>
</head>
<body class="hero-gradient min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md">
    <a href="<?= url('index.php') ?>" class="flex items-center justify-center gap-2 mb-6">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white font-extrabold">P</span>
        <span class="text-xl font-extrabold text-slate-900"><?= e(APP_NAME) ?></span>
    </a>
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-8">
        <h1 class="text-2xl font-bold text-slate-900">Welcome back</h1>
        <p class="text-slate-500 text-sm mt-1">Sign in to your <?= e(APP_NAME) ?> account.</p>

        <?= render_flash() ?>

        <form method="post" class="mt-6 space-y-4" autocomplete="off">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                <div class="relative">
                    <i class="lucide lucide-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input name="username" type="text" required autofocus
                           value="<?= e($_POST['username'] ?? '') ?>"
                           class="w-full pl-10 pr-3 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <div class="relative">
                    <i class="lucide lucide-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input name="password" type="password" required
                           class="w-full pl-10 pr-10 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500">
                    <button type="button" onclick="const i=this.previousElementSibling;i.type=i.type==='password'?'text':'password';"
                            class="absolute right-2 top-1/2 -translate-y-1/2 h-8 w-8 inline-flex items-center justify-center text-slate-400 hover:text-slate-700">
                        <i class="lucide lucide-eye"></i>
                    </button>
                </div>
            </div>
            <button class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 text-white font-medium py-2.5 hover:bg-blue-700">
                <i class="lucide lucide-log-in"></i> Sign in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            New resident? <a href="<?= url('register.php') ?>" class="text-blue-600 font-medium hover:underline">Create an account</a>
        </p>
        <p class="mt-2 text-center text-xs text-slate-400">
            Default admin · <code>admin</code> / <code>admin123</code>
        </p>
    </div>
    <p class="text-center text-xs text-slate-500 mt-6">&copy; <?= date('Y') ?> <?= e(APP_NAME) ?></p>
</div>
</body>
</html>
