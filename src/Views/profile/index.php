<?php
$breadcrumbs = [
    ['title' => 'Профиль']
];
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="profile-page">
    <div class="container">
        <!-- Profile Header -->
        <div class="profile-header">
            <?php if ($user['avatar_path']): ?>
                <img src="<?= upload($user['avatar_path']) ?>" alt="<?= e($user['full_name']) ?>" class="profile-avatar">
            <?php else: ?>
                <span class="profile-avatar-placeholder"><?= mb_substr($user['full_name'], 0, 1) ?></span>
            <?php endif; ?>
            
            <div class="profile-info">
                <span class="profile-role">
                    <?= match($user['role']) {
                        'admin' => 'Администратор',
                        'artisan' => 'Мастер',
                        default => 'Покупатель'
                    } ?>
                </span>
                <h1><?= e($user['full_name']) ?></h1>
                <p class="profile-email"><?= e($user['email']) ?></p>
            </div>
            
            <div style="margin-left: auto;">
                <a href="/profile/edit" class="btn btn-outline">Редактировать</a>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <?php if ($user['role'] === 'artisan'): ?>
            <div class="dashboard-stats" style="grid-template-columns: repeat(2, 1fr); margin-bottom: var(--space-8);">
                <a href="/workshop/products" class="stat-card" style="text-decoration: none;">
                    <div class="stat-label">Мои товары</div>
                    <div class="stat-value">→</div>
                </a>
                <a href="/workshop/orders" class="stat-card" style="text-decoration: none;">
                    <div class="stat-label">Заказы на мои товары</div>
                    <div class="stat-value">→</div>
                </a>
            </div>
        <?php endif; ?>
        
        <!-- Recent Orders -->
        <section>
            <div class="section-header">
                <h2 class="section-title" style="font-size: var(--text-2xl);">Мои заказы</h2>
                <a href="/orders" class="section-link">Все заказы →</a>
            </div>
            
            <?php if (empty($recentOrders)): ?>
                <div style="text-align: center; padding: var(--space-12); background: var(--bg-surface); border-radius: var(--radius-lg);">
                    <p class="text-muted">У вас пока нет заказов</p>
                    <a href="/catalog" class="btn btn-primary" style="margin-top: var(--space-4);">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach ($recentOrders as $order): ?>
                        <div class="order-card">
                            <div class="order-card-header">
                                <div>
                                    <span class="order-number">Заказ #<?= $order['id'] ?></span>
                                    <span class="order-date"><?= formatDate($order['created_at']) ?></span>
                                </div>
                                <span class="order-status <?= orderStatusClass($order['status']) ?>">
                                    <?= orderStatus($order['status']) ?>
                                </span>
                            </div>
                            <div class="order-card-body">
                                <div class="order-card-footer">
                                    <span class="order-total">Итого: <?= price($order['total_amount']) ?></span>
                                    <a href="/orders/<?= $order['id'] ?>" class="btn btn-ghost btn-sm">Подробнее →</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
