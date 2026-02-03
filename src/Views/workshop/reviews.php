<?php
$breadcrumbs = [
    ['title' => 'Мастерская', 'url' => '/workshop'],
    ['title' => 'Отзывы']
];
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="section">
    <div class="container">
        <div class="workshop-layout">
            <!-- Sidebar -->
            <aside class="workshop-sidebar">
                <nav class="workshop-nav">
                    <a href="/workshop" class="workshop-nav-link">📊 Обзор</a>
                    <a href="/workshop/products" class="workshop-nav-link">📦 Мои товары</a>
                    <a href="/workshop/orders" class="workshop-nav-link">🛒 Заказы</a>
                    <a href="/workshop/reviews" class="workshop-nav-link active">⭐ Отзывы</a>
                    <a href="/workshop/profile" class="workshop-nav-link">⚙️ Профиль мастерской</a>
                </nav>
            </aside>
            
            <!-- Content -->
            <div class="workshop-content">
                <h1 style="margin-bottom: var(--space-6);">
                    Отзывы
                    <?php if ($reviews['total'] > 0): ?>
                        <span class="text-muted" style="font-size: var(--text-lg);">(<?= $reviews['total'] ?>)</span>
                    <?php endif; ?>
                </h1>
                
                <?php if (empty($reviews['items'])): ?>
                    <div style="text-align: center; padding: var(--space-12); background: var(--bg-surface); border-radius: var(--radius-lg);">
                        <p style="font-size: 4rem; margin-bottom: var(--space-4);">⭐</p>
                        <h2 style="margin-bottom: var(--space-4);">Отзывов пока нет</h2>
                        <p class="text-muted">Здесь будут отображаться отзывы на ваши товары</p>
                    </div>
                <?php else: ?>
                    <div class="reviews-list">
                        <?php foreach ($reviews['items'] as $review): ?>
                            <div class="review-card">
                                <div class="review-header">
                                    <?php if ($review['buyer_avatar']): ?>
                                        <img src="<?= upload($review['buyer_avatar']) ?>" alt="" class="review-avatar">
                                    <?php else: ?>
                                        <span class="user-avatar-placeholder" style="width: 48px; height: 48px;">
                                            <?= mb_substr($review['buyer_name'], 0, 1) ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <div class="review-author">
                                        <div class="review-author-name"><?= e($review['buyer_name']) ?></div>
                                        <div class="review-date">
                                            <?= formatDate($review['created_at']) ?> • 
                                            <a href="/product/<?= $review['product_id'] ?>" class="text-muted">
                                                <?= e($review['product_name']) ?>
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <div class="review-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <span class="star <?= $i <= $review['rating'] ? '' : 'star-empty' ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                
                                <?php if ($review['comment']): ?>
                                    <p class="review-text"><?= nl2br(e($review['comment'])) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?= pagination($reviews['page'], $reviews['total_pages'], '/workshop/reviews') ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
