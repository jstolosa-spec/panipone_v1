<?php
/**
 * @var int   $totalResidents
 * @var int   $pendingCerts
 * @var int   $activeBusiness
 * @var int   $activeBlotters
 * @var int   $providerCount
 * @var array $genderStats
 * @var array $weeklyAttendance
 * @var array $recentBlotters
 * @var array $announcements
 */
$maxTrend = 1;
foreach ($weeklyAttendance as $row) {
    $maxTrend = max($maxTrend, (int) $row['total']);
}
?>
<div class="grid grid-cols-4 gap-md">
    <?php foreach ([
        ['label' => 'Total Residents',  'value' => $totalResidents,  'tone' => 'blue'],
        ['label' => 'Pending Documents','value' => $pendingCerts,    'tone' => 'amber'],
        ['label' => 'Active Cases',     'value' => $activeBlotters,  'tone' => 'red'],
        ['label' => 'Service Experts',  'value' => $providerCount,   'tone' => 'green'],
    ] as $stat): ?>
        <article class="kpi kpi-<?= e($stat['tone']) ?>">
            <span class="kpi-label"><?= e($stat['label']) ?></span>
            <span class="kpi-value"><?= e(number_format((int) $stat['value'])) ?></span>
        </article>
    <?php endforeach; ?>
</div>

<div class="grid grid-cols-12 gap-md mt-md">
    <section class="card col-span-8">
        <header class="card-header">
            <h3>Weekly Attendance Trend</h3>
            <span class="muted">Last 7 days</span>
        </header>
        <div class="bars">
            <?php if (empty($weeklyAttendance)): ?>
                <p class="muted">No attendance recorded in the last week.</p>
            <?php else: ?>
                <?php foreach ($weeklyAttendance as $row): ?>
                    <?php $h = (int) round(((int) $row['total'] / $maxTrend) * 100); ?>
                    <div class="bar">
                        <div class="bar-fill" style="height: <?= e((string) $h) ?>%"></div>
                        <span class="bar-value"><?= e((string) $row['total']) ?></span>
                        <span class="bar-label"><?= e($row['day']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="card col-span-4">
        <header class="card-header">
            <h3>Demographics</h3>
        </header>
        <ul class="demo-list">
            <?php
            $totalGender = 0;
            foreach ($genderStats as $g) { $totalGender += (int) $g['total']; }
            $totalGender = max(1, $totalGender);
            foreach ($genderStats as $g):
                $pct = (int) round(((int) $g['total'] / $totalGender) * 100);
            ?>
                <li>
                    <div class="demo-row">
                        <span><?= e($g['gender'] ?: 'Unspecified') ?></span>
                        <span><?= e((string) $g['total']) ?> · <?= e((string) $pct) ?>%</span>
                    </div>
                    <div class="progress"><div class="progress-fill" style="width: <?= e((string) $pct) ?>%"></div></div>
                </li>
            <?php endforeach; ?>
            <?php if (empty($genderStats)): ?>
                <li class="muted">No demographic data yet.</li>
            <?php endif; ?>
        </ul>
    </section>
</div>

<div class="grid grid-cols-12 gap-md mt-md">
    <section class="card col-span-7">
        <header class="card-header">
            <h3>Recent Blotter Reports</h3>
            <a class="link" href="<?= e(url('/blotter')) ?>">View all</a>
        </header>
        <table class="table">
            <thead>
                <tr><th>Case ID</th><th>Subject</th><th>Location</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentBlotters as $row): ?>
                    <tr>
                        <td class="mono"><?= e($row['id']) ?></td>
                        <td><?= e($row['incident_type']) ?><br><small class="muted"><?= e($row['complainant']) ?></small></td>
                        <td><?= e($row['location'] ?? '—') ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recentBlotters)): ?>
                    <tr><td colspan="4" class="muted">No recent blotter reports.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

    <section class="card col-span-5">
        <header class="card-header">
            <h3>Announcements</h3>
        </header>
        <ul class="feed">
            <?php foreach ($announcements as $row): ?>
                <li>
                    <span class="badge badge-<?= e($row['type']) ?>"><?= e($row['type']) ?></span>
                    <strong><?= e($row['title']) ?></strong>
                    <p class="muted"><?= e(mb_substr((string) $row['content'], 0, 140)) ?></p>
                    <small class="muted"><?= e(date('M j, Y g:i A', strtotime((string) $row['created_at']))) ?></small>
                </li>
            <?php endforeach; ?>
            <?php if (empty($announcements)): ?>
                <li class="muted">No announcements published.</li>
            <?php endif; ?>
        </ul>
    </section>
</div>
