<?php
/** @var array $certificates */
/** @var array $residents */
/** @var int   $approvedToday */
/** @var int   $rejectedToday */
/** @var bool  $isResident */
$canManage = !$isResident;
?>
<section class="grid grid-cols-3 gap-md">
    <article class="kpi kpi-green"><span class="kpi-label">Approved today</span><span class="kpi-value"><?= e((string) $approvedToday) ?></span></article>
    <article class="kpi kpi-red"><span class="kpi-label">Rejected today</span><span class="kpi-value"><?= e((string) $rejectedToday) ?></span></article>
    <article class="kpi kpi-blue"><span class="kpi-label">Open requests</span><span class="kpi-value"><?= e((string) count(array_filter($certificates, fn($c) => in_array($c['status'], ['pending','processing'], true)))) ?></span></article>
</section>

<section class="card mt-md">
    <header class="card-header">
        <h3>New document request</h3>
    </header>
    <form method="post" action="<?= e(url('/documents')) ?>" class="form">
        <?= csrf_field() ?>
        <div class="form-row">
            <label>Document type *
                <select name="type" required>
                    <?php foreach ([
                        'clearance' => 'Barangay Clearance',
                        'residency' => 'Certificate of Residency',
                        'indigency' => 'Certificate of Indigency',
                        'business'  => 'Business Clearance',
                    ] as $val => $lab): ?>
                        <option value="<?= e($val) ?>"><?= e($lab) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="grow">Resident *
                <select name="resident_id" required>
                    <option value="">— select resident —</option>
                    <?php foreach ($residents as $r): ?>
                        <option value="<?= e($r['id']) ?>"><?= e($r['name']) ?> (<?= e($r['id']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label>Purpose
            <input type="text" name="purpose" maxlength="255" placeholder="e.g. Employment, Bank requirement">
        </label>
        <footer class="form-footer">
            <button type="submit" class="btn btn-primary">Submit Request</button>
        </footer>
    </form>
</section>

<section class="card mt-md">
    <header class="card-header"><h3>Document requests</h3></header>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th><th>Type</th><th>Resident</th><th>Purpose</th>
                <th>Issued</th><th>Status</th>
                <?php if ($canManage): ?><th>Action</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($certificates as $c): ?>
                <tr>
                    <td class="mono"><?= e($c['id']) ?></td>
                    <td><?= e(ucfirst((string) $c['type'])) ?></td>
                    <td><?= e($c['resident_name'] ?? $c['resident_id']) ?></td>
                    <td><?= e($c['purpose'] ?? '—') ?></td>
                    <td><?= e(date('M j, Y', strtotime((string) $c['issued_at']))) ?></td>
                    <td><span class="badge badge-<?= e($c['status']) ?>"><?= e($c['status']) ?></span></td>
                    <?php if ($canManage): ?>
                        <td>
                            <form method="post" action="<?= e(url('/documents/' . urlencode((string) $c['id']) . '/status')) ?>" class="inline-form">
                                <?= csrf_field() ?>
                                <select name="status">
                                    <?php foreach (['pending','processing','ready','released','rejected'] as $s): ?>
                                        <option value="<?= e($s) ?>" <?= $c['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-small">Update</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($certificates)): ?>
                <tr><td colspan="<?= $canManage ? 7 : 6 ?>" class="muted">No document requests on file.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
