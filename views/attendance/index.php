<?php
/** @var array $logs */
/** @var int   $presentToday */
/** @var int   $totalStaff */
?>
<section class="grid grid-cols-3 gap-md">
    <article class="kpi kpi-blue">
        <span class="kpi-label">Present today</span>
        <span class="kpi-value"><?= e((string) $presentToday) ?> <small>/ <?= e((string) $totalStaff) ?></small></span>
    </article>
    <article class="kpi kpi-green">
        <span class="kpi-label">Last log</span>
        <span class="kpi-value"><?= e(isset($logs[0]) ? date('H:i', strtotime((string) $logs[0]['timestamp'])) : '—') ?></span>
    </article>
    <article class="kpi kpi-amber">
        <span class="kpi-label">Devices online</span>
        <span class="kpi-value">1</span>
    </article>
</section>

<section class="card mt-md">
    <header class="card-header">
        <h3>IoT facial-recognition device</h3>
        <span class="badge badge-new">ESP32-CAM · Online</span>
    </header>
    <p class="muted">For demo purposes you may simulate punch-in / punch-out events from the panel below.</p>
    <div class="actions">
        <button type="button" class="btn btn-primary" data-attendance="IN">Test IN</button>
        <button type="button" class="btn btn-secondary" data-attendance="OUT">Test OUT</button>
    </div>
</section>

<section class="card mt-md">
    <header class="card-header">
        <h3>Recent access logs</h3>
        <span class="muted">Last 100 entries</span>
    </header>
    <table class="table" id="attendance-log-table">
        <thead>
            <tr><th>Personnel</th><th>Type</th><th>Time</th><th>Method</th></tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= e($log['personnel_name'] ?? $log['personnel_id']) ?></td>
                    <td><span class="badge badge-<?= $log['type'] === 'IN' ? 'resolved' : 'amber' ?>"><?= e($log['type']) ?></span></td>
                    <td><?= e(date('M j, Y H:i:s', strtotime((string) $log['timestamp']))) ?></td>
                    <td><?= e($log['verification_method']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($logs)): ?>
                <tr><td colspan="4" class="muted">No attendance recorded yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
