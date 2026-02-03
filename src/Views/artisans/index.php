<?php
$breadcrumbs = [['title' => 'Мастера']];
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<section class="section">
    <div class="container">
        <div class="section-header" style="margin-bottom: var(--space-10);">
            <h1>Наши мастера</h1>
            <span class="text-muted">
                <?= count($artisans) ?> <?= plural(count($artisans), 'мастер', 'мастера', 'мастеров') ?>
            </span>
        </div>
        
        <?php if (empty($artisans)): ?>
            <div style="text-align: center; padding: var(--space-16);">
                <p style="font-size: 4rem; margin-bottom: var(--space-4);">👥</p>
                <h2>Мастера скоро появятся</h2>
                <p class="text-muted">Станьте первым мастером на нашей платформе!</p>
                <a href="/register" class="btn btn-primary" style="margin-top: var(--space-6);">Стать мастером</a>
            </div>
        <?php else: ?>
            <div class="artisans-grid">
                <?php foreach ($artisans as $artisan): ?>
                    <a href="/artisan/<?= $artisan['id'] ?>" class="artisan-card">
                        <?php if ($artisan['avatar_path']): ?>
                            <img src="<?= upload($artisan['avatar_path']) ?>" alt="<?= e($artisan['full_name']) ?>" class="artisan-avatar">
                        <?php else: ?>
                            <span class="artisan-avatar-placeholder"><?= mb_substr($artisan['full_name'], 0, 1) ?></span>
                        <?php endif; ?>
                        
                        <h3 class="artisan-name"><?= e($artisan['workshop_name'] ?: $artisan['full_name']) ?></h3>
                        
                        <?php if ($artisan['workshop_name'] && $artisan['workshop_name'] !== $artisan['full_name']): ?>
                            <p class="artisan-workshop"><?= e($artisan['full_name']) ?></p>
                        <?php endif; ?>
                        
                        <div class="artisan-stats">
                            <span><?= $artisan['products_count'] ?> <?= plural($artisan['products_count'], 'товар', 'товара', 'товаров') ?></span>
                            <?php if ($artisan['avg_rating'] > 0): ?>
                                <span>★ <?= number_format($artisan['avg_rating'], 1) ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="section" style="background: var(--bg-surface);">
    <div class="container" style="text-align: center;">
        <h2 style="margin-bottom: var(--space-4);">Хотите стать мастером?</h2>
        <p class="text-muted" style="margin-bottom: var(--space-6); max-width: 500px; margin-left: auto; margin-right: auto;">
            Присоединяйтесь к нашему сообществу и начните продавать свои изделия уже сегодня
        </p>
        <a href="/register" class="btn btn-primary btn-lg">Зарегистрироваться</a>
    </div>
</section>
