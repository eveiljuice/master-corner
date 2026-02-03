<?php
$breadcrumbs = [['title' => 'Корзина']];
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="cart-page">
    <div class="container">
        <h1 style="margin-bottom: var(--space-8);">Корзина</h1>
        
        <?php if (empty($cart['items'])): ?>
            <div class="cart-empty">
                <div class="cart-empty-icon">🛒</div>
                <h2 class="cart-empty-title">Корзина пуста</h2>
                <p class="cart-empty-text">Добавьте товары из каталога, чтобы оформить заказ</p>
                <a href="/catalog" class="btn btn-primary btn-lg">Перейти в каталог</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items">
                    <?php foreach ($cart['items'] as $item): ?>
                        <div class="cart-item">
                            <a href="/product/<?= $item['product_id'] ?>">
                                <?php if ($item['product_image']): ?>
                                    <img src="<?= upload($item['product_image']) ?>" alt="<?= e($item['product_name']) ?>" class="cart-item-image">
                                <?php else: ?>
                                    <div class="cart-item-image" style="background: var(--bg-muted); display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                                        Нет фото
                                    </div>
                                <?php endif; ?>
                            </a>
                            
                            <div class="cart-item-info">
                                <a href="/product/<?= $item['product_id'] ?>" class="cart-item-title">
                                    <?= e($item['product_name']) ?>
                                </a>
                                <span class="cart-item-artisan">
                                    <?= e($item['artisan_name'] ?: $item['artisan_full_name']) ?>
                                </span>
                                <span class="cart-item-price"><?= price($item['price']) ?></span>
                            </div>
                            
                            <!-- Quantity Form -->
                            <form action="/cart/update" method="POST" class="quantity-input">
                                <?= csrf() ?>
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <button type="submit" name="quantity" value="<?= $item['quantity'] - 1 ?>">−</button>
                                <input 
                                    type="number" 
                                    name="quantity" 
                                    value="<?= $item['quantity'] ?>" 
                                    min="1" 
                                    max="<?= $item['available_quantity'] ?>"
                                    style="width: 50px;"
                                >
                                <button type="submit" name="quantity" value="<?= $item['quantity'] + 1 ?>">+</button>
                            </form>
                            
                            <!-- Remove -->
                            <form action="/cart/remove" method="POST">
                                <?= csrf() ?>
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <button type="submit" class="cart-item-remove" title="Удалить">
                                    ✕
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h2 class="cart-summary-title">Итого</h2>
                    
                    <div class="cart-summary-row">
                        <span>Товары (<?= $cart['count'] ?> шт.)</span>
                        <span><?= price($cart['subtotal']) ?></span>
                    </div>
                    
                    <div class="cart-summary-row">
                        <span>Доставка</span>
                        <span class="text-muted">Рассчитывается отдельно</span>
                    </div>
                    
                    <div class="cart-summary-row cart-summary-total">
                        <span>К оплате</span>
                        <span><?= price($cart['subtotal']) ?></span>
                    </div>
                    
                    <a href="/checkout" class="btn btn-primary btn-lg btn-block" style="margin-top: var(--space-6);">
                        Оформить заказ
                    </a>
                    
                    <a href="/catalog" class="btn btn-ghost btn-block" style="margin-top: var(--space-2);">
                        Продолжить покупки
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
