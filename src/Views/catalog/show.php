<?php
$breadcrumbs = [
    ['title' => 'Каталог', 'url' => '/catalog'],
    ['title' => $product['category_name'], 'url' => '/catalog?category=' . $product['category_id']],
    ['title' => $product['name']]
];
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            <!-- Gallery -->
            <div class="product-gallery">
                <?php if (!empty($product['images'])): ?>
                    <!-- Thumbnails -->
                    <div class="product-thumbnails">
                        <?php foreach ($product['images'] as $i => $image): ?>
                            <div class="product-thumbnail-item">
                                <input 
                                    type="radio" 
                                    name="product_image" 
                                    id="img_<?= $i ?>"
                                    <?= $i === 0 ? 'checked' : '' ?>
                                >
                                <img 
                                    src="<?= upload($image['file_path']) ?>" 
                                    alt="<?= e($product['name']) ?>"
                                    class="product-thumbnail-img"
                                    onclick="document.getElementById('img_<?= $i ?>').checked = true; updateMainImage(<?= $i ?>);"
                                >
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Main Image -->
                    <div class="product-main-image">
                        <?php foreach ($product['images'] as $i => $image): ?>
                            <img 
                                src="<?= upload($image['file_path']) ?>" 
                                alt="<?= e($product['name']) ?>"
                                id="main_img_<?= $i ?>"
                                class="<?= $i === 0 ? 'active' : '' ?>"
                            >
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="product-main-image" style="grid-column: span 2;">
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--bg-muted); color: var(--text-muted);">
                            Нет изображений
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- CSS-only image switching workaround with inline style -->
            <style>
                <?php foreach ($product['images'] as $i => $image): ?>
                #img_<?= $i ?>:checked ~ .product-main-image img { opacity: 0; }
                #img_<?= $i ?>:checked ~ .product-main-image #main_img_<?= $i ?> { opacity: 1; }
                <?php endforeach; ?>
            </style>
            
            <!-- Product Info -->
            <div class="product-info">
                <!-- Artisan Link -->
                <a href="/artisan/<?= $product['artisan_id'] ?>" class="product-artisan-link">
                    <span>👤</span>
                    <?= e($product['artisan_name'] ?: $product['artisan_full_name']) ?>
                </a>
                
                <h1 class="product-title"><?= e($product['name']) ?></h1>
                
                <!-- Rating -->
                <?php if ($product['reviews_count'] > 0): ?>
                    <div class="product-rating">
                        <?= starRating($product['avg_rating']) ?>
                        <span class="text-muted">
                            (<?= $product['reviews_count'] ?> <?= plural($product['reviews_count'], 'отзыв', 'отзыва', 'отзывов') ?>)
                        </span>
                    </div>
                <?php endif; ?>
                
                <!-- Price -->
                <div class="product-price"><?= price($product['price']) ?></div>
                
                <!-- Stock -->
                <div class="product-stock <?= $product['quantity'] > 5 ? 'in-stock' : ($product['quantity'] > 0 ? 'low-stock' : 'out-of-stock') ?>">
                    <?php if ($product['quantity'] > 5): ?>
                        ✓ В наличии
                    <?php elseif ($product['quantity'] > 0): ?>
                        ⚠ Осталось <?= $product['quantity'] ?> шт.
                    <?php else: ?>
                        ✗ Нет в наличии
                    <?php endif; ?>
                </div>
                
                <!-- Description -->
                <div class="product-description">
                    <?= nl2br(e($product['description'])) ?>
                </div>
                
                <!-- Specs -->
                <?php if ($product['material'] || $product['dimensions'] || $product['weight']): ?>
                    <div class="product-specs">
                        <h3 class="product-specs-title">Характеристики</h3>
                        <dl class="product-specs-list">
                            <?php if ($product['material']): ?>
                                <div class="product-spec">
                                    <dt>Материал</dt>
                                    <dd><?= e($product['material']) ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if ($product['dimensions']): ?>
                                <div class="product-spec">
                                    <dt>Размеры</dt>
                                    <dd><?= e($product['dimensions']) ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if ($product['weight']): ?>
                                <div class="product-spec">
                                    <dt>Вес</dt>
                                    <dd><?= e($product['weight']) ?></dd>
                                </div>
                            <?php endif; ?>
                        </dl>
                    </div>
                <?php endif; ?>
                
                <!-- Add to Cart -->
                <?php if ($product['quantity'] > 0): ?>
                    <?php if (auth()): ?>
                        <form action="/cart/add" method="POST" class="product-actions">
                            <?= csrf() ?>
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            
                            <div class="quantity-input">
                                <button type="button" onclick="changeQty(-1)">−</button>
                                <input 
                                    type="number" 
                                    name="quantity" 
                                    id="qty" 
                                    value="1" 
                                    min="1" 
                                    max="<?= $product['quantity'] ?>"
                                >
                                <button type="button" onclick="changeQty(1)">+</button>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg" style="flex: 1;">
                                В корзину
                            </button>
                        </form>
                        
                        <!-- Simple quantity change without JS - using CSS/HTML workaround -->
                        <noscript>
                            <style>.quantity-input button { display: none; }</style>
                        </noscript>
                    <?php else: ?>
                        <div class="product-actions">
                            <a href="/login" class="btn btn-primary btn-lg btn-block">
                                Войдите, чтобы купить
                            </a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="product-actions">
                        <button class="btn btn-secondary btn-lg btn-block" disabled>
                            Нет в наличии
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Reviews Section -->
        <section class="reviews-section">
            <div class="reviews-header">
                <h2 class="section-title">
                    Отзывы
                    <?php if ($reviews['total'] > 0): ?>
                        <span class="text-muted" style="font-size: var(--text-lg);">(<?= $reviews['total'] ?>)</span>
                    <?php endif; ?>
                </h2>
            </div>
            
            <?php if (empty($reviews['items'])): ?>
                <div style="text-align: center; padding: var(--space-8); background: var(--bg-surface); border-radius: var(--radius-lg);">
                    <p class="text-muted">Пока нет отзывов. Будьте первым!</p>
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
                                    <div class="review-date"><?= formatDate($review['created_at']) ?></div>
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
                
                <?= pagination($reviews['page'], $reviews['total_pages'], '/product/' . $product['id']) ?>
            <?php endif; ?>
        </section>
        
        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
            <section class="section" style="padding-top: var(--space-12);">
                <h2 class="section-title" style="margin-bottom: var(--space-6);">Похожие товары</h2>
                <div class="products-grid">
                    <?php foreach ($relatedProducts as $product): ?>
                        <?php include __DIR__ . '/../partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</div>
