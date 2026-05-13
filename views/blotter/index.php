<?php
/** @var array $reports */
/** @var array $stats */
/** @var string $search */
?>
<section class="grid grid-cols-3 gap-md">
    <article class="kpi kpi-amber"><span class="kpi-label">Active cases</span><span class="kpi-value"><?= e((string) $stats['active']) ?></span></article>
    <article class="kpi kpi-green"><span class="kpi-label">Resolved this month</span><span class="kpi-value"><?= e((string) $stats['resolved']) ?></span></article>
    <article class="kpi kpi-blue"><span class="kpi-label">Closed (all-time)</span><span class="kpi-value"><?= e((string) $stats['closed']) ?></span></article>
</section>

<section class="card mt-md">
    <header class="card-header"><h3>File new incident</h3></header>
    <form method="post" action="<?= e(url('/blotter')) ?>" class="form">
        <?= csrf_field() ?>
        <div class="form-row">
            <label>Complainant *<input type="text" name="complainant" required maxlength="190" value="<?= e(old('complainant')) ?>"></label>
            <label>Respondent *<input type="text" name="respondent_name" required maxlength="190" value="<?= e(old('respondent_name')) ?>"></label>
            <label>Incident type *<input type="text" name="incident_type" required maxlength="120" value="<?= e(old('incident_type')) ?>"></label>
        </div>
        <div class="form-row">
            <label class="grow">Location<input type="text" name="location" maxlength="255" value="<?= e(old('location')) ?>"></label>
            <label>Incident date<input type="datetime-local" name="incident_date" value="<?= e(old('incident_date')) ?>"></label>
        </div>
        <label>Description<textarea name="description" rows="3" maxlength="2000"><?= e(old('description')) ?></textarea></label>
        <footer class="form-footer">
            <button type="submit" class="btn btn-primary">File Incident</button>
        </footer>
    </form>
</section>

<section class="toolbar mt-md">
    <form method="get" action="<?= e(url('/blotter')) ?>" class="search">
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search by name, case ID, location…">
        <button type="submit" class="btn btn-secondary">Search</button>
    </form>
</section>

<section class="card mt-md">
    <table class="table">
        <thead>
            <tr>
                <th>Case ID</th><th>Incident</th><th>Complainant</th><th>Respondent</th>
                <th>Location</th><th>Date</th><th>Status</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $r): ?>
                <tr>
                    <td class="mono"><?= e($r['id']) ?></td>
                    <td><?= e($r['incident_type']) ?></td>
                    <td><?= e($r['complainant']) ?></td>
                    <td><?= e($r['respondent_name']) ?></td>
                    <td><?= e($r['location'] ?? '—') ?></td>
                    <td><?= e($r['incident_date'] ? date('M j, Y', strtotime((string) $r['incident_date'])) : '—') ?></td>
                    <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                    <td>
                        <form method="post" action="<?= e(url('/blotter/' . urlencode((string) $r['id']) . '/status')) ?>" class="inline-form">
                            <?= csrf_field() ?>
                            <select name="status">
                                <?php foreach (['new','ongoing','resolved','closed'] as $s): ?>
                                    <option value="<?= e($s) ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-small">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($reports)): ?>
                <tr><td colspan="8" class="muted">No incidents on record.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
