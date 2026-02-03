<?php
$breadcrumbs = [
    ['title' => 'Мастера', 'url' => '/artisans'],
    ['title' => $artisan['workshop_name'] ?: $artisan['full_name']]
];
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="profile-page">
    <div class="container">
        <!-- Artisan Header -->
        <div class="profile-header">
            <?php if ($artisan['avatar_path']): ?>
                <img src="<?= upload($artisan['avatar_path']) ?>" alt="<?= e($artisan['full_name']) ?>" class="profile-avatar">
            <?php else: ?>
                <span class="profile-avatar-placeholder"><?= mb_substr($artisan['full_name'], 0, 1) ?></span>
            <?php endif; ?>
            
            <div class="profile-info" style="flex: 1;">
                <span class="profile-role">Мастер</span>
                <h1><?= e($artisan['workshop_name'] ?: $artisan['full_name']) ?></h1>
                <?php if ($artisan['workshop_name']): ?>
                    <p class="text-muted"><?= e($artisan['full_name']) ?></p>
                <?php endif; ?>
                
                <div class="artisan-stats" style="margin-top: var(--space-4);">
                    <span><?= $artisan['products_count'] ?> <?= plural($artisan['products_count'], 'товар', 'товара', 'товаров') ?></span>
                    <?php if ($artisan['avg_rating'] > 0): ?>
                        <span>★ <?= number_format($artisan['avg_rating'], 1) ?></span>
                    <?php endif; ?>
                    <?php if ($artisan['completed_orders'] > 0): ?>
                        <span><?= $artisan['completed_orders'] ?> <?= plural($artisan['completed_orders'], 'заказ', 'заказа', 'заказов') ?> выполнено</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Workshop Description -->
        <?php if ($artisan['workshop_description']): ?>
            <section style="margin-bottom: var(--space-10);">
                <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-4);">О мастерской</h2>
                <div style="background: var(--bg-surface); padding: var(--space-6); border-radius: var(--radius-lg); color: var(--text-secondary); line-height: 1.8;">
                    <?= nl2br(e($artisan['workshop_description'])) ?>
                </div>
            </section>
        <?php endif; ?>
        
        <!-- Products -->
        <section>
            <h2 style="font-size: var(--text-xl); margin-bottom: var(--space-6);">
                Товары мастера
                <?php if (!empty($products)): ?>
                    <span class="text-muted">(<?= count($products) ?>)</span>
                <?php endif; ?>
            </h2>
            
            <?php if (empty($products)): ?>
                <div style="text-align: center; padding: var(--space-12); background: var(--bg-surface); border-radius: var(--radius-lg);">
                    <p class="text-muted">У мастера пока нет товаров</p>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php $showArtisan = false; ?>
                        <?php include __DIR__ . '/../partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                
                <?php if (count($products) >= 12): ?>
                    <div style="text-align: center; margin-top: var(--space-8);">
                        <a href="/catalog?artisan=<?= $artisan['id'] ?>" class="btn btn-outline">
                            Показать все товары мастера
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </div>
</div>
