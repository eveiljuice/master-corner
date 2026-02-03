<?php
/**
 * Product Card Partial
 * 
 * Variables:
 * - $product: array with product data
 * - $showArtisan: bool (optional, default true)
 */
$showArtisan = $showArtisan ?? true;
?>
<article class="product-card">
    <a href="/product/<?= $product['id'] ?>" class="product-card-link">
        <div class="product-card-image">
            <?php if (!empty($product['main_image'])): ?>
                <img src="<?= upload($product['main_image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
            <?php else: ?>
                <div class="product-card-placeholder">
                    <span>Нет фото</span>
                </div>
            <?php endif; ?>
            
            <?php if ($product['quantity'] <= 3 && $product['quantity'] > 0): ?>
                <span class="product-badge product-badge-warning">Осталось <?= $product['quantity'] ?> шт.</span>
            <?php endif; ?>
        </div>
        
        <div class="product-card-body">
            <?php if ($showArtisan && !empty($product['artisan_name'])): ?>
                <span class="product-card-artisan"><?= e($product['artisan_name'] ?: $product['artisan_full_name']) ?></span>
            <?php endif; ?>
            
            <h3 class="product-card-title"><?= e($product['name']) ?></h3>
            
            <div class="product-card-footer">
                <span class="product-card-price"><?= price($product['price']) ?></span>
                
                <?php if (!empty($product['avg_rating']) && $product['avg_rating'] > 0): ?>
                    <span class="product-card-rating">
                        <span class="star">★</span>
                        <?= number_format($product['avg_rating'], 1) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </a>
</article>
