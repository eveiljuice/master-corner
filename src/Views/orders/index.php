<?php
$breadcrumbs = [['title' => 'Мои заказы']];
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="orders-page">
    <div class="container">
        <h1 style="margin-bottom: var(--space-8);">Мои заказы</h1>
        
        <?php if (empty($orders['items'])): ?>
            <div style="text-align: center; padding: var(--space-16); background: var(--bg-surface); border-radius: var(--radius-lg);">
                <p style="font-size: 4rem; margin-bottom: var(--space-4);">📦</p>
                <h2 style="margin-bottom: var(--space-4);">У вас пока нет заказов</h2>
                <p class="text-muted" style="margin-bottom: var(--space-6);">Перейдите в каталог, чтобы найти что-нибудь интересное</p>
                <a href="/catalog" class="btn btn-primary btn-lg">Перейти в каталог</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders['items'] as $order): ?>
                    <div class="order-card">
                        <div class="order-card-header">
                            <div>
                                <span class="order-number">Заказ #<?= $order['id'] ?></span>
                                <span class="order-date"><?= formatDateTime($order['created_at']) ?></span>
                            </div>
                            <span class="order-status <?= orderStatusClass($order['status']) ?>">
                                <?= orderStatus($order['status']) ?>
                            </span>
                        </div>
                        <div class="order-card-body">
                            <p class="text-muted" style="font-size: var(--text-sm); margin-bottom: var(--space-4);">
                                <?= $order['items_count'] ?> <?= plural($order['items_count'], 'товар', 'товара', 'товаров') ?>
                            </p>
                            <div class="order-card-footer">
                                <span class="order-total">Итого: <?= price($order['total_amount']) ?></span>
                                <a href="/orders/<?= $order['id'] ?>" class="btn btn-outline btn-sm">Подробнее</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?= pagination($orders['page'], $orders['total_pages'], '/orders') ?>
        <?php endif; ?>
    </div>
</div>
