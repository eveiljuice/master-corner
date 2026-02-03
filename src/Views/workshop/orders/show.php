<?php
$breadcrumbs = [
    ['title' => 'Мастерская', 'url' => '/workshop'],
    ['title' => 'Заказы', 'url' => '/workshop/orders'],
    ['title' => 'Заказ #' . $order['id']]
];
?>

<div class="container">
    <?php include __DIR__ . '/../../partials/breadcrumbs.php'; ?>
</div>

<div class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: var(--space-8);">
                <div>
                    <h1 style="margin-bottom: var(--space-2);">Заказ #<?= $order['id'] ?></h1>
                    <p class="text-muted"><?= formatDateTime($order['created_at']) ?></p>
                </div>
                <span class="order-status <?= orderStatusClass($order['status']) ?>" style="font-size: var(--text-sm); padding: var(--space-2) var(--space-4);">
                    <?= orderStatus($order['status']) ?>
                </span>
            </div>
            
            <!-- Buyer Info -->
            <div class="checkout-form-section">
                <h2 class="checkout-section-title">Данные покупателя</h2>
                <p><strong>Адрес доставки:</strong> <?= e($order['delivery_address']) ?></p>
                <p><strong>Телефон:</strong> <?= e($order['contact_phone']) ?></p>
                <?php if ($order['notes']): ?>
                    <p><strong>Комментарий:</strong> <?= e($order['notes']) ?></p>
                <?php endif; ?>
            </div>
            
            <!-- My Items -->
            <div class="checkout-form-section">
                <h2 class="checkout-section-title">Ваши товары в заказе</h2>
                
                <?php foreach ($order['artisan_items'] as $item): ?>
                    <div style="display: flex; gap: var(--space-4); padding: var(--space-4); background: var(--bg-muted); border-radius: var(--radius-md); margin-bottom: var(--space-4);">
                        <?php if ($item['product_image']): ?>
                            <img src="<?= upload($item['product_image']) ?>" alt="" style="width: 80px; height: 80px; object-fit: cover; border-radius: var(--radius-md);">
                        <?php endif; ?>
                        
                        <div style="flex: 1;">
                            <h4 style="margin-bottom: var(--space-1);"><?= e($item['product_name']) ?></h4>
                            <p class="text-muted" style="font-size: var(--text-sm);">
                                <?= $item['quantity'] ?> × <?= price($item['price_at_order']) ?> = <?= price($item['price_at_order'] * $item['quantity']) ?>
                            </p>
                            
                            <!-- Status Update Form -->
                            <form action="/workshop/orders/<?= $order['id'] ?>/status" method="POST" style="margin-top: var(--space-3); display: flex; gap: var(--space-2); align-items: center;">
                                <?= csrf() ?>
                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                
                                <select name="status" class="form-select" style="width: auto; padding: var(--space-2);">
                                    <option value="new" <?= $item['item_status'] === 'new' ? 'selected' : '' ?>>Новый</option>
                                    <option value="processing" <?= $item['item_status'] === 'processing' ? 'selected' : '' ?>>В работе</option>
                                    <option value="shipped" <?= $item['item_status'] === 'shipped' ? 'selected' : '' ?>>Отправлен</option>
                                    <option value="delivered" <?= $item['item_status'] === 'delivered' ? 'selected' : '' ?>>Доставлен</option>
                                </select>
                                
                                <button type="submit" class="btn btn-primary btn-sm">Обновить</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <a href="/workshop/orders" class="btn btn-ghost">← К списку заказов</a>
        </div>
    </div>
</div>
