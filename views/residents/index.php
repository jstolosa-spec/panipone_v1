<?php
/** @var array $residents */
/** @var string $search */
?>
<section class="toolbar">
    <form method="get" action="<?= e(url('/residents')) ?>" class="search">
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search by name, ID, address…">
        <button type="submit" class="btn btn-secondary">Search</button>
    </form>
    <button type="button" class="btn btn-primary" data-modal-open="add-resident">+ Add Resident</button>
</section>

<section class="card mt-md">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Birth Date</th>
                <th>Address</th>
                <th>Contact</th>
                <th>Tags</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($residents as $r): ?>
                <?php
                $tags = [];
                if ((int) $r['is_voter'])       { $tags[] = 'Voter'; }
                if ((int) $r['is_senior'])      { $tags[] = 'Senior'; }
                if ((int) $r['is_pwd'])         { $tags[] = 'PWD'; }
                if ((int) $r['is_solo_parent']) { $tags[] = 'Solo Parent'; }
                ?>
                <tr>
                    <td class="mono"><?= e($r['id']) ?></td>
                    <td>
                        <strong><?= e(trim($r['first_name'] . ' ' . ($r['middle_name'] ?? '') . ' ' . $r['last_name'])) ?></strong><br>
                        <small class="muted"><?= e($r['gender'] ?? '—') ?> · <?= e($r['civil_status'] ?? '—') ?></small>
                    </td>
                    <td><?= e($r['birth_date'] ?? '—') ?></td>
                    <td><?= e($r['address'] ?? '—') ?></td>
                    <td><?= e($r['contact_number'] ?? '—') ?></td>
                    <td>
                        <?php foreach ($tags as $t): ?>
                            <span class="chip"><?= e($t) ?></span>
                        <?php endforeach; ?>
                        <?php if (!$tags): ?>
                            <span class="chip chip-muted">Regular</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($residents)): ?>
                <tr><td colspan="7" class="muted">No residents found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<div class="modal" id="add-resident" hidden>
    <div class="modal-panel">
        <header class="modal-header">
            <h3>New Resident</h3>
            <button type="button" data-modal-close>×</button>
        </header>
        <form method="post" action="<?= e(url('/residents')) ?>" class="form">
            <?= csrf_field() ?>
            <div class="form-row">
                <label>First name *<input type="text" name="first_name" required maxlength="120" value="<?= e(old('first_name')) ?>"></label>
                <label>Middle name<input type="text" name="middle_name" maxlength="120" value="<?= e(old('middle_name')) ?>"></label>
                <label>Last name *<input type="text" name="last_name" required maxlength="120" value="<?= e(old('last_name')) ?>"></label>
            </div>
            <div class="form-row">
                <label>Birth date<input type="date" name="birth_date" value="<?= e(old('birth_date')) ?>"></label>
                <label>Gender
                    <select name="gender">
                        <option value="">—</option>
                        <?php foreach (['Male','Female','Other'] as $g): ?>
                            <option value="<?= e($g) ?>" <?= old('gender') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Civil status
                    <select name="civil_status">
                        <option value="">—</option>
                        <?php foreach (['Single','Married','Widowed','Separated','Divorced'] as $c): ?>
                            <option value="<?= e($c) ?>" <?= old('civil_status') === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div class="form-row">
                <label class="grow">Address<input type="text" name="address" maxlength="255" value="<?= e(old('address')) ?>"></label>
                <label>Contact number<input type="text" name="contact_number" maxlength="32" value="<?= e(old('contact_number')) ?>" pattern="[0-9+\-\s()]*"></label>
            </div>
            <fieldset class="checks">
                <legend>Status flags</legend>
                <label><input type="checkbox" name="is_voter" value="1"> Voter</label>
                <label><input type="checkbox" name="is_senior" value="1"> Senior</label>
                <label><input type="checkbox" name="is_pwd" value="1"> PWD</label>
                <label><input type="checkbox" name="is_solo_parent" value="1"> Solo Parent</label>
            </fieldset>
            <footer class="form-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary">Save Resident</button>
            </footer>
        </form>
    </div>
</div>
