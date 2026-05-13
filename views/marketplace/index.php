<?php
/** @var array $services */
/** @var array $categories */
/** @var string $activeCategory */
?>
<section class="hero">
    <div>
        <p class="eyebrow">Barangay Panipuan Marketplace</p>
        <h2>Local skills, faster service.</h2>
        <p class="muted">Support local professionals from our community. Verified residents, trusted skills, and direct hiring.</p>
    </div>
</section>

<nav class="chip-row mt-md">
    <a class="chip <?= $activeCategory === 'All' ? 'is-active' : '' ?>" href="<?= e(url('/marketplace')) ?>">All</a>
    <?php foreach ($categories as $cat): ?>
        <a class="chip <?= $activeCategory === $cat['category'] ? 'is-active' : '' ?>"
           href="<?= e(url('/marketplace?category=' . urlencode((string) $cat['category']))) ?>">
            <?= e($cat['category']) ?> · <?= e((string) $cat['total']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<section class="grid grid-cols-3 gap-md mt-md">
    <?php foreach ($services as $s): ?>
        <article class="service">
            <header>
                <p class="eyebrow"><?= e($s['category']) ?></p>
                <h3><?= e($s['skill_name']) ?></h3>
            </header>
            <p class="muted"><?= e($s['description'] ?? '') ?></p>
            <dl class="kv">
                <div><dt>Provider</dt><dd><?= e($s['provider_name'] ?? 'Unknown') ?></dd></div>
                <div><dt>Price range</dt><dd><?= e($s['price_range']) ?></dd></div>
                <div><dt>Availability</dt><dd><?= e($s['availability']) ?></dd></div>
                <div><dt>Rating</dt><dd><?= e(number_format((float) $s['rating'], 1)) ?> · <?= e((string) $s['reviews']) ?> reviews</dd></div>
            </dl>
        </article>
    <?php endforeach; ?>
    <?php if (empty($services)): ?>
        <p class="muted">No services listed in this category.</p>
    <?php endif; ?>
</section>
