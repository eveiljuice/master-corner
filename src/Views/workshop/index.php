<?php
$breadcrumbs = [['title' => 'Мастерская']];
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
                    <a href="/workshop" class="workshop-nav-link <?= $_SERVER['REQUEST_URI'] === '/workshop' ? 'active' : '' ?>">
                        📊 Обзор
                    </a>
                    <a href="/workshop/products" class="workshop-nav-link <?= isActive('/workshop/products') ? 'active' : '' ?>">
                        📦 Мои товары
                    </a>
                    <a href="/workshop/orders" class="workshop-nav-link <?= isActive('/workshop/orders') ? 'active' : '' ?>">
                        🛒 Заказы
                    </a>
                    <a href="/workshop/reviews" class="workshop-nav-link <?= isActive('/workshop/reviews') ? 'active' : '' ?>">
                        ⭐ Отзывы
                    </a>
                    <a href="/workshop/profile" class="workshop-nav-link <?= isActive('/workshop/profile') ? 'active' : '' ?>">
                        ⚙️ Профиль мастерской
                    </a>
                </nav>
            </aside>
            
            <!-- Content -->
            <div class="workshop-content">
                <h1 style="margin-bottom: var(--space-8);">Добро пожаловать, <?= e(user()['full_name']) ?>!</h1>
                
                <!-- Stats -->
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <div class="stat-value"><?= $productsCount ?></div>
                        <div class="stat-label">Товаров</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= $stats['new_orders'] ?? 0 ?></div>
                        <div class="stat-label">Новых заказов</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= $stats['processing_orders'] ?? 0 ?></div>
                        <div class="stat-label">В работе</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= price($stats['total_revenue'] ?? 0) ?></div>
                        <div class="stat-label">Выручка</div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div style="display: flex; gap: var(--space-4); margin-bottom: var(--space-8);">
                    <a href="/workshop/products/add" class="btn btn-primary">+ Добавить товар</a>
                    <a href="/workshop/orders" class="btn btn-outline">Посмотреть заказы</a>
                </div>
                
                <!-- Recent Orders -->
                <?php if (!empty($recentOrders)): ?>
                    <div class="checkout-form-section">
                        <h2 class="checkout-section-title">Последние заказы</h2>
                        <div class="orders-list">
                            <?php foreach ($recentOrders as $order): ?>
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
                                        <span class="text-muted"><?= e($order['buyer_name']) ?></span>
                                        <span class="order-total"><?= price($order['total_amount']) ?></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
