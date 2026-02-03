<?php
$breadcrumbs = [
    ['title' => 'Мастерская', 'url' => '/workshop'],
    ['title' => 'Заказы']
];
?>

<div class="container">
    <?php include __DIR__ . '/../../partials/breadcrumbs.php'; ?>
</div>

<div class="section">
    <div class="container">
        <div class="workshop-layout">
            <!-- Sidebar -->
            <aside class="workshop-sidebar">
                <nav class="workshop-nav">
                    <a href="/workshop" class="workshop-nav-link">📊 Обзор</a>
                    <a href="/workshop/products" class="workshop-nav-link">📦 Мои товары</a>
                    <a href="/workshop/orders" class="workshop-nav-link active">🛒 Заказы</a>
                    <a href="/workshop/reviews" class="workshop-nav-link">⭐ Отзывы</a>
                    <a href="/workshop/profile" class="workshop-nav-link">⚙️ Профиль мастерской</a>
                </nav>
            </aside>
            
            <!-- Content -->
            <div class="workshop-content">
                <h1 style="margin-bottom: var(--space-6);">Заказы</h1>
                
                <!-- Filters -->
                <div style="margin-bottom: var(--space-6); display: flex; gap: var(--space-2); flex-wrap: wrap;">
                    <a href="/workshop/orders" class="btn <?= empty($currentStatus) ? 'btn-primary' : 'btn-ghost' ?> btn-sm">Все</a>
                    <a href="/workshop/orders?status=new" class="btn <?= $currentStatus === 'new' ? 'btn-primary' : 'btn-ghost' ?> btn-sm">Новые</a>
                    <a href="/workshop/orders?status=processing" class="btn <?= $currentStatus === 'processing' ? 'btn-primary' : 'btn-ghost' ?> btn-sm">В работе</a>
                    <a href="/workshop/orders?status=shipped" class="btn <?= $currentStatus === 'shipped' ? 'btn-primary' : 'btn-ghost' ?> btn-sm">Отправленные</a>
                    <a href="/workshop/orders?status=delivered" class="btn <?= $currentStatus === 'delivered' ? 'btn-primary' : 'btn-ghost' ?> btn-sm">Доставленные</a>
                </div>
                
                <?php if (empty($orders['items'])): ?>
                    <div style="text-align: center; padding: var(--space-12); background: var(--bg-surface); border-radius: var(--radius-lg);">
                        <p style="font-size: 4rem; margin-bottom: var(--space-4);">📦</p>
                        <h2 style="margin-bottom: var(--space-4);">Заказов пока нет</h2>
                        <p class="text-muted">Здесь будут отображаться заказы на ваши товары</p>
                    </div>
                <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($orders['items'] as $order): ?>
                            <a href="/workshop/orders/<?= $order['id'] ?>" class="order-card" style="text-decoration: none; display: block;">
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
                                    <div style="margin-bottom: var(--space-2);">
                                        <strong>Покупатель:</strong> <?= e($order['buyer_name']) ?>
                                    </div>
                                    <div class="order-card-footer">
                                        <span class="order-total"><?= price($order['total_amount']) ?></span>
                                        <span class="btn btn-ghost btn-sm">Подробнее →</span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php 
                    $queryParams = $currentStatus ? ['status' => $currentStatus] : [];
                    echo pagination($orders['page'], $orders['total_pages'], '/workshop/orders', $queryParams); 
                    ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
