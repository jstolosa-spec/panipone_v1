<?php
/**
 * Sidebar navigation — items depend on the logged-in user's role.
 */
$user = current_user();
if (!$user) return;

$role = $user['role'];
$currentPage = basename($_SERVER['PHP_SELF']);

$items = [
    ['label' => 'Dashboard',        'icon' => 'layout-dashboard', 'href' => 'dashboard.php',     'roles' => ['admin','secretary','kagawad','captain','tanod','resident']],
    ['label' => 'Announcements',    'icon' => 'megaphone',        'href' => 'announcements.php', 'roles' => ['admin','secretary','kagawad','captain','tanod','resident']],
    ['label' => 'Local Directory',  'icon' => 'users',            'href' => 'directory.php',     'roles' => ['admin','secretary','kagawad','captain','tanod','resident']],
    ['label' => 'Business Listings','icon' => 'store',            'href' => 'business.php',      'roles' => ['admin','secretary','kagawad','captain','tanod','resident']],
    ['label' => 'Document Requests','icon' => 'file-text',        'href' => 'documents.php',     'roles' => ['admin','secretary','resident']],
    ['label' => 'Incident Reports', 'icon' => 'shield-alert',     'href' => 'incidents.php',     'roles' => ['admin','kagawad','tanod','captain']],
    ['label' => 'Manage Users',     'icon' => 'user-cog',         'href' => 'users.php',         'roles' => ['admin']],
    ['label' => 'Analytics',        'icon' => 'bar-chart-3',      'href' => 'analytics.php',     'roles' => ['admin','captain']],
    ['label' => 'My Profile',       'icon' => 'user',             'href' => 'profile.php',       'roles' => ['admin','secretary','kagawad','captain','tanod','resident']],
];
?>
<aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-gradient-to-b from-brand-700 to-brand-900 text-white transform -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out flex flex-col">
    <div class="h-16 flex items-center gap-2 px-5 border-b border-white/10">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white text-brand-700 font-extrabold">P</span>
        <div class="leading-tight">
            <div class="font-extrabold tracking-tight"><?= e(APP_NAME) ?></div>
            <div class="text-[11px] text-blue-100/80">Barangay Panipuan</div>
        </div>
    </div>
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <?php foreach ($items as $it):
            if (!in_array($role, $it['roles'], true)) continue;
            $active = ($currentPage === $it['href']);
            $cls = $active
                ? 'bg-white/15 text-white'
                : 'text-blue-100/90 hover:bg-white/10 hover:text-white';
        ?>
            <a href="<?= url($it['href']) ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium <?= $cls ?>">
                <i class="lucide lucide-<?= e($it['icon']) ?> text-lg"></i>
                <span><?= e($it['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="p-3 border-t border-white/10">
        <div class="px-2 py-2 text-xs text-blue-100/80">
            Signed in as
            <div class="font-semibold text-white truncate"><?= e($user['full_name']) ?></div>
            <div><?= e(role_label($user['role'])) ?></div>
        </div>
        <a href="<?= url('logout.php') ?>" class="mt-2 flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium bg-white/10 hover:bg-white/20">
            <i class="lucide lucide-log-out"></i>
            Sign out
        </a>
    </div>
</aside>
<div id="sidebarBackdrop" class="fixed inset-0 bg-black/40 z-20 hidden md:hidden"></div>
