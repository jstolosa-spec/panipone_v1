<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();
$pageTitle = 'Dashboard';

$pdo = db();

// Common widgets
$totalUsers = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalReqs  = (int)$pdo->query('SELECT COUNT(*) FROM document_requests')->fetchColumn();
$pendingReqs= (int)$pdo->query('SELECT COUNT(*) FROM document_requests WHERE status="pending"')->fetchColumn();
$totalAnn   = (int)$pdo->query('SELECT COUNT(*) FROM announcements')->fetchColumn();
$totalBiz   = (int)$pdo->query('SELECT COUNT(*) FROM business_listings')->fetchColumn();
$totalInc   = (int)$pdo->query('SELECT COUNT(*) FROM incident_reports')->fetchColumn();
$newInc     = (int)$pdo->query('SELECT COUNT(*) FROM incident_reports WHERE status="new"')->fetchColumn();

// Per-user
$myReqs = $pdo->prepare('SELECT COUNT(*) FROM document_requests WHERE user_id = :u');
$myReqs->execute([':u'=>$user['id']]);
$myReqsCount = (int)$myReqs->fetchColumn();

// Latest announcements
$latestAnn = $pdo->query(
    'SELECT a.*, u.full_name, u.role FROM announcements a
     JOIN users u ON u.id = a.user_id
     ORDER BY a.is_pinned DESC, a.created_at DESC LIMIT 5'
)->fetchAll();

include __DIR__ . '/includes/header.php';

// helper
function stat_card($label, $value, $icon, $color = 'brand') {
    $bg = [
        'brand'=>'bg-brand-50 text-brand-700',
        'green'=>'bg-green-50 text-green-700',
        'amber'=>'bg-amber-50 text-amber-700',
        'rose' =>'bg-rose-50 text-rose-700',
        'indigo'=>'bg-indigo-50 text-indigo-700',
    ][$color] ?? 'bg-slate-50 text-slate-700';
    echo '<div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 flex items-center gap-4">';
    echo '  <div class="h-12 w-12 rounded-xl flex items-center justify-center '.$bg.'"><i class="lucide lucide-'.e($icon).' text-xl"></i></div>';
    echo '  <div><div class="text-sm text-slate-500">'.e($label).'</div><div class="text-2xl font-extrabold text-slate-900">'.e((string)$value).'</div></div>';
    echo '</div>';
}
?>

<div class="space-y-6">
  <!-- Welcome -->
  <div class="rounded-2xl bg-gradient-to-r from-brand-600 to-brand-800 text-white p-6 sm:p-8 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="text-2xl sm:text-3xl font-extrabold">Good day, <?= e(explode(' ', $user['full_name'])[0]) ?>!</h2>
        <p class="text-blue-100 mt-1"><?= e(role_label($user['role'])) ?> · <?= date('l, F j, Y') ?></p>
      </div>
      <div class="flex gap-2">
        <a href="<?= url('announcements.php') ?>" class="rounded-lg bg-white/10 px-4 py-2 text-sm font-medium hover:bg-white/20"><i class="lucide lucide-megaphone mr-1"></i> Announcements</a>
        <a href="<?= url('profile.php') ?>" class="rounded-lg bg-white text-brand-700 px-4 py-2 text-sm font-semibold hover:bg-blue-50"><i class="lucide lucide-user mr-1"></i> My profile</a>
      </div>
    </div>
  </div>

  <!-- Role-based stat row -->
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
  <?php
  switch ($user['role']) {
    case 'admin':
      stat_card('Total users', $totalUsers, 'users');
      stat_card('Document requests', $totalReqs, 'file-text','green');
      stat_card('Announcements', $totalAnn, 'megaphone','amber');
      stat_card('Incident reports', $totalInc, 'shield-alert','rose');
      break;
    case 'secretary':
      stat_card('All requests', $totalReqs, 'file-text');
      stat_card('Pending', $pendingReqs, 'clock','amber');
      stat_card('Approved',
        (int)$pdo->query('SELECT COUNT(*) FROM document_requests WHERE status="approved"')->fetchColumn(),
        'check-check','green');
      stat_card('Declined',
        (int)$pdo->query('SELECT COUNT(*) FROM document_requests WHERE status="declined"')->fetchColumn(),
        'x-circle','rose');
      break;
    case 'kagawad':
      stat_card('Announcements', $totalAnn, 'megaphone');
      stat_card('Directory posts',
        (int)$pdo->query('SELECT COUNT(*) FROM directory_posts')->fetchColumn(),
        'users','indigo');
      stat_card('New incident reports', $newInc, 'shield-alert','rose');
      stat_card('Total reports', $totalInc, 'file-warning','amber');
      break;
    case 'captain':
      stat_card('Total users', $totalUsers, 'users');
      stat_card('Document requests', $totalReqs, 'file-text','green');
      stat_card('Businesses', $totalBiz, 'store','amber');
      stat_card('Pending requests', $pendingReqs, 'clock','rose');
      break;
    case 'tanod':
      $myRep = $pdo->prepare('SELECT COUNT(*) FROM incident_reports WHERE tanod_id = :u');
      $myRep->execute([':u'=>$user['id']]);
      stat_card('My reports', (int)$myRep->fetchColumn(), 'shield-alert');
      stat_card('All reports', $totalInc, 'file-warning','amber');
      stat_card('Reviewed',
        (int)$pdo->query('SELECT COUNT(*) FROM incident_reports WHERE status="reviewed"')->fetchColumn(),
        'check-check','indigo');
      stat_card('Resolved',
        (int)$pdo->query('SELECT COUNT(*) FROM incident_reports WHERE status="resolved"')->fetchColumn(),
        'check-check','green');
      break;
    default: // resident
      stat_card('My requests', $myReqsCount, 'file-text');
      $myPosts = $pdo->prepare('SELECT COUNT(*) FROM directory_posts WHERE user_id = :u');
      $myPosts->execute([':u'=>$user['id']]);
      stat_card('My directory posts', (int)$myPosts->fetchColumn(), 'users','indigo');
      $myBiz = $pdo->prepare('SELECT COUNT(*) FROM business_listings WHERE user_id = :u');
      $myBiz->execute([':u'=>$user['id']]);
      stat_card('My businesses', (int)$myBiz->fetchColumn(), 'store','amber');
      stat_card('Latest announcements', $totalAnn, 'megaphone','green');
  }
  ?>
  </div>

  <!-- Two-column content -->
  <div class="grid lg:grid-cols-3 gap-6">
    <!-- Announcements -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm">
      <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
        <h3 class="font-bold text-slate-900 flex items-center gap-2"><i class="lucide lucide-megaphone text-brand-600"></i> Latest announcements</h3>
        <a href="<?= url('announcements.php') ?>" class="text-sm text-brand-600 font-medium hover:underline">View all</a>
      </div>
      <div class="divide-y divide-slate-100">
        <?php if (!$latestAnn): ?>
          <div class="p-6 text-sm text-slate-500">No announcements yet.</div>
        <?php else: foreach ($latestAnn as $a): ?>
          <div class="p-5">
            <div class="flex items-start justify-between gap-3">
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <h4 class="font-semibold text-slate-900"><?= e($a['title']) ?></h4>
                  <?php if ($a['is_pinned']): ?><span class="text-xs px-2 py-0.5 rounded-full bg-brand-100 text-brand-700 font-semibold">Pinned</span><?php endif; ?>
                  <?= status_badge($a['priority']) ?>
                </div>
                <p class="mt-1 text-sm text-slate-600 line-clamp-2"><?= nl2br(e(mb_strimwidth($a['content'], 0, 220, '…'))) ?></p>
                <div class="mt-2 text-xs text-slate-400">By <?= e($a['full_name']) ?> (<?= e(role_label($a['role'])) ?>) · <?= format_dt($a['created_at']) ?></div>
              </div>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>

    <!-- Quick actions -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
      <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2"><i class="lucide lucide-zap text-amber-500"></i> Quick actions</h3>
      <div class="space-y-2">
        <?php
        $qa = [];
        switch ($user['role']) {
          case 'admin':
            $qa = [
              ['users.php','Create staff account','user-plus'],
              ['users.php','Manage all users','user-cog'],
              ['announcements.php','Post an announcement','megaphone'],
              ['analytics.php','View analytics','bar-chart-3'],
            ]; break;
          case 'secretary':
            $qa = [
              ['documents.php','Review document requests','file-text'],
              ['announcements.php','See announcements','megaphone'],
            ]; break;
          case 'kagawad':
            $qa = [
              ['announcements.php','Post announcement','megaphone'],
              ['incidents.php','Review incident reports','shield-alert'],
              ['directory.php','Browse directory','users'],
            ]; break;
          case 'captain':
            $qa = [
              ['announcements.php','Post priority announcement','megaphone'],
              ['analytics.php','View analytics','bar-chart-3'],
              ['business.php','See businesses','store'],
            ]; break;
          case 'tanod':
            $qa = [
              ['incidents.php?new=1','Submit incident report','shield-alert'],
              ['incidents.php','My reports','file-warning'],
            ]; break;
          default:
            $qa = [
              ['documents.php?new=1','Request a document','file-text'],
              ['directory.php?new=1','Promote your skills','user-plus'],
              ['business.php?new=1','List your business','store'],
              ['profile.php','Update profile','user'],
            ];
        }
        foreach ($qa as [$href,$lbl,$icon]): ?>
          <a href="<?= url($href) ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg border border-slate-200 hover:bg-brand-50 hover:border-brand-200 transition text-sm font-medium text-slate-700">
            <i class="lucide lucide-<?= e($icon) ?> text-brand-600"></i>
            <?= e($lbl) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
