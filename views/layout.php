<?php
/** @var string $content */
/** @var string $title */
/** @var string $active */
$flashes = flash();
$user = current_user();
$role = $user['role'] ?? 'guest';

$menu = [
    ['name' => 'Dashboard',   'path' => '/dashboard',   'key' => 'dashboard',   'roles' => ['admin','captain','secretary','tanod','kagawad','resident']],
    ['name' => 'Residents',   'path' => '/residents',   'key' => 'residents',   'roles' => ['admin','captain','secretary']],
    ['name' => 'Marketplace', 'path' => '/marketplace', 'key' => 'marketplace', 'roles' => ['admin','captain','secretary','tanod','kagawad','resident']],
    ['name' => 'Attendance',  'path' => '/attendance',  'key' => 'attendance',  'roles' => ['admin','captain','tanod']],
    ['name' => 'Documents',   'path' => '/documents',   'key' => 'documents',   'roles' => ['admin','captain','secretary','resident']],
    ['name' => 'Blotter',     'path' => '/blotter',     'key' => 'blotter',     'roles' => ['admin','captain','secretary','tanod']],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'PanipOne') ?></title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/styles.css')) ?>">
</head>
<body class="app">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-logo">P1</span>
            <div>
                <h1>PanipOne</h1>
                <p>Brgy. Panipuan</p>
            </div>
        </div>
        <nav class="nav">
            <div class="nav-section">Navigation</div>
            <?php foreach ($menu as $item): ?>
                <?php if (in_array($role, $item['roles'], true)): ?>
                    <a class="nav-item <?= ($active ?? '') === $item['key'] ? 'is-active' : '' ?>"
                       href="<?= e(url($item['path'])) ?>">
                        <?= e($item['name']) ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="user-card">
            <div class="avatar"><?= e(mb_substr($user['name'] ?? '?', 0, 1)) ?></div>
            <div>
                <p class="name"><?= e($user['name'] ?? 'Guest') ?></p>
                <p class="role"><?= e($user['role'] ?? '') ?></p>
            </div>
            <form method="post" action="<?= e(url('/logout')) ?>" class="logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="logout-btn" title="Sign out">Sign out</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <h2 class="page-title"><?= e(ucfirst($active ?? 'Dashboard')) ?></h2>
            <div class="topbar-right">
                <span class="now"><?= e(date('F j, Y · H:i')) ?></span>
                <button type="button" id="chatbot-toggle" class="chatbot-toggle">PanipBot</button>
            </div>
        </header>

        <?php if (!empty($flashes['success'])): ?>
            <div class="flash flash-success"><?= e($flashes['success']) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashes['error'])): ?>
            <div class="flash flash-error"><?= e($flashes['error']) ?></div>
        <?php endif; ?>

        <section class="page">
            <?= $content ?>
        </section>
    </main>

    <!-- Chatbot Drawer -->
    <div id="chatbot" class="chatbot" hidden>
        <header class="chatbot-header">
            <span>PanipBot AI</span>
            <button type="button" id="chatbot-close" aria-label="Close">×</button>
        </header>
        <div id="chatbot-log" class="chatbot-log">
            <div class="msg msg-bot">Hello <?= e($user['name'] ?? 'Resident') ?>! Ask me about document requirements, services, or filing reports.</div>
        </div>
        <form id="chatbot-form" class="chatbot-form">
            <input type="text" id="chatbot-input" placeholder="Type a question…" autocomplete="off" required>
            <button type="submit">Send</button>
        </form>
    </div>

    <script>
        window.PANIPONE = {
            base: <?= json_encode($GLOBALS['app_config']['app']['base_path'] ?? '') ?>,
            csrf: <?= json_encode(csrf_token()) ?>,
            role: <?= json_encode($role) ?>,
        };
    </script>
    <script src="<?= e(url('/assets/js/app.js')) ?>"></script>
</body>
</html>
