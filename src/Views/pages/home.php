<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                Уникальные изделия <span>ручной работы</span>
            </h1>
            <p class="hero-text">
                Откройте для себя мир авторских изделий от талантливых мастеров. 
                Керамика, текстиль, украшения и многое другое — всё создано с душой.
            </p>
            <div class="hero-actions">
                <a href="/catalog" class="btn btn-primary btn-lg">Смотреть каталог</a>
                <a href="/artisans" class="btn btn-outline btn-lg">Наши мастера</a>
            </div>
        </div>
    </div>
</section>

<!-- New Products -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Новинки</h2>
            <a href="/catalog?sort=newest" class="section-link">Смотреть все →</a>
        </div>
        
        <div class="products-scroll">
            <?php foreach ($newProducts as $product): ?>
                <?php include __DIR__ . '/../partials/product-card.php'; ?>
            <?php endforeach; ?>
            
            <?php if (empty($newProducts)): ?>
                <p class="text-muted text-center" style="width: 100%; padding: 3rem 0;">
                    Товары скоро появятся
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Categories (Quick Links) -->
<?php if (!empty($categories)): ?>
<section class="section" style="background-color: var(--bg-surface); padding: var(--space-12) 0;">
    <div class="container">
        <h2 class="section-title text-center" style="margin-bottom: var(--space-8);">Категории</h2>
        <div class="products-grid" style="grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: var(--space-4);">
            <?php foreach ($categories as $category): ?>
                <a href="/catalog?category=<?= $category['id'] ?>" 
                   class="artisan-card" 
                   style="padding: var(--space-6); text-decoration: none;">
                    <span style="font-size: 2rem; margin-bottom: var(--space-2);">
                        <?php
                        $icons = [
                            'keramika' => '🏺',
                            'tekstil' => '🧵',
                            'derevo' => '🪵',
                            'ukrasheniya' => '💍',
                            'kozha' => '👜',
                            'svechi-i-aromaty' => '🕯️',
                            'zhivopis' => '🎨',
                            'igrushki' => '🧸',
                        ];
                        echo $icons[$category['slug']] ?? '✨';
                        ?>
                    </span>
                    <span class="artisan-name" style="font-size: var(--text-base);"><?= e($category['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Popular Products -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Популярное</h2>
            <a href="/catalog?sort=rating" class="section-link">Смотреть все →</a>
        </div>
        
        <div class="products-grid">
            <?php foreach ($popularProducts as $product): ?>
                <?php include __DIR__ . '/../partials/product-card.php'; ?>
            <?php endforeach; ?>
            
            <?php if (empty($popularProducts)): ?>
                <p class="text-muted text-center" style="grid-column: 1 / -1; padding: 3rem 0;">
                    Товары скоро появятся
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Artisans -->
<?php if (!empty($artisans)): ?>
<section class="section" style="background-color: var(--bg-surface);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Наши мастера</h2>
            <a href="/artisans" class="section-link">Все мастера →</a>
        </div>
        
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
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="section">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto; text-align: center;">
            <h2 class="section-title">Хотите продавать свои изделия?</h2>
            <p class="text-muted" style="margin-bottom: var(--space-6);">
                Присоединяйтесь к сообществу мастеров и начните продавать свои изделия ручной работы на нашем маркетплейсе.
            </p>
            <a href="/register" class="btn btn-primary btn-lg">Стать мастером</a>
        </div>
    </div>
</section>
