<?php
$breadcrumbs = [
    ['title' => 'Мои заказы', 'url' => '/orders'],
    ['title' => 'Заказ #' . $order['id']]
];
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="orders-page">
    <div class="container">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: var(--space-8); flex-wrap: wrap; gap: var(--space-4);">
            <div>
                <h1 style="margin-bottom: var(--space-2);">Заказ #<?= $order['id'] ?></h1>
                <p class="text-muted"><?= formatDateTime($order['created_at']) ?></p>
            </div>
            <span class="order-status <?= orderStatusClass($order['status']) ?>" style="font-size: var(--text-sm); padding: var(--space-2) var(--space-4);">
                <?= orderStatus($order['status']) ?>
            </span>
        </div>
        
        <div class="checkout-layout">
            <!-- Order Items -->
            <div>
                <div class="checkout-form-section">
                    <h2 class="checkout-section-title">Товары в заказе</h2>
                    
                    <div class="order-items">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="order-item" style="border-bottom: 1px solid var(--bg-muted); padding-bottom: var(--space-4); margin-bottom: var(--space-4);">
                                <a href="/product/<?= $item['product_id'] ?>">
                                    <?php if ($item['product_image']): ?>
                                        <img src="<?= upload($item['product_image']) ?>" alt="" class="order-item-image">
                                    <?php else: ?>
                                        <div class="order-item-image" style="background: var(--bg-muted);"></div>
                                    <?php endif; ?>
                                </a>
                                <div class="order-item-info" style="flex: 1;">
                                    <a href="/product/<?= $item['product_id'] ?>" class="order-item-title">
                                        <?= e($item['product_name']) ?>
                                    </a>
                                    <span style="font-size: var(--text-sm); color: var(--text-muted);">
                                        <?= e($item['artisan_name'] ?: $item['artisan_full_name']) ?>
                                    </span>
                                    <span class="order-item-qty">
                                        <?= $item['quantity'] ?> × <?= price($item['price_at_order']) ?>
                                    </span>
                                    
                                    <!-- Item Status -->
                                    <div style="margin-top: var(--space-2);">
                                        <span class="order-status <?= orderStatusClass($item['item_status']) ?>" style="font-size: var(--text-xs);">
                                            <?= orderStatus($item['item_status']) ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="order-item-price">
                                    <?= price($item['price_at_order'] * $item['quantity']) ?>
                                </div>
                            </div>
                            
                            <!-- Review Button -->
                            <?php if ($item['item_status'] === 'delivered' && !$item['review_id']): ?>
                                <div style="margin-bottom: var(--space-4);">
                                    <details style="background: var(--bg-muted); border-radius: var(--radius-md); padding: var(--space-3);">
                                        <summary style="cursor: pointer; font-size: var(--text-sm);">
                                            ⭐ Оставить отзыв
                                        </summary>
                                        <form action="/reviews/add" method="POST" style="padding-top: var(--space-4);">
                                            <?= csrf() ?>
                                            <input type="hidden" name="order_item_id" value="<?= $item['id'] ?>">
                                            <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                            
                                            <div class="form-group">
                                                <label class="form-label">Оценка</label>
                                                <div style="display: flex; gap: var(--space-2);">
                                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                                        <label style="cursor: pointer; font-size: 1.5rem;">
                                                            <input type="radio" name="rating" value="<?= $i ?>" required style="display: none;">
                                                            <span class="star star-empty" style="transition: color 0.2s;">★</span>
                                                        </label>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label class="form-label">Комментарий</label>
                                                <textarea name="comment" class="form-textarea" rows="3" placeholder="Расскажите о товаре..."></textarea>
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary btn-sm">Отправить отзыв</button>
                                        </form>
                                    </details>
                                </div>
                            <?php elseif ($item['review_id']): ?>
                                <div style="font-size: var(--text-sm); color: var(--color-success); margin-bottom: var(--space-4);">
                                    ✓ Отзыв оставлен
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="checkout-form-section">
                    <h2 class="checkout-section-title">Данные доставки</h2>
                    <p><strong>Адрес:</strong> <?= e($order['delivery_address']) ?></p>
                    <p><strong>Телефон:</strong> <?= e($order['contact_phone']) ?></p>
                    <?php if ($order['notes']): ?>
                        <p><strong>Комментарий:</strong> <?= e($order['notes']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="cart-summary">
                <h2 class="cart-summary-title">Итого</h2>
                
                <div class="cart-summary-row cart-summary-total">
                    <span>Сумма заказа</span>
                    <span><?= price($order['total_amount']) ?></span>
                </div>
                
                <?php if ($order['status'] === 'new'): ?>
                    <form action="/orders/<?= $order['id'] ?>/cancel" method="POST" style="margin-top: var(--space-6);">
                        <?= csrf() ?>
                        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Вы уверены, что хотите отменить заказ?');">
                            Отменить заказ
                        </button>
                    </form>
                <?php endif; ?>
                
                <a href="/orders" class="btn btn-ghost btn-block" style="margin-top: var(--space-2);">
                    ← Все заказы
                </a>
            </div>
        </div>
    </div>
</div>
