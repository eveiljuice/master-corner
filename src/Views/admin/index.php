<!-- Stats -->
<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-value"><?= $stats['users'] ?></div>
        <div class="stat-label">Пользователей</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $stats['products'] ?></div>
        <div class="stat-label">Товаров</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $stats['orders'] ?></div>
        <div class="stat-label">Заказов</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= price($stats['revenue']) ?></div>
        <div class="stat-label">Выручка</div>
    </div>
</div>

<!-- Quick Links -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: var(--space-4); margin-bottom: var(--space-10);">
    <a href="/admin/users" class="btn btn-outline" style="justify-content: flex-start;">
        <span style="font-size: var(--text-xl);">👥</span>
        <span>Пользователи</span>
    </a>
    <a href="/admin/categories" class="btn btn-outline" style="justify-content: flex-start;">
        <span style="font-size: var(--text-xl);">📁</span>
        <span>Категории</span>
    </a>
    <a href="/admin/products" class="btn btn-outline" style="justify-content: flex-start;">
        <span style="font-size: var(--text-xl);">🛍️</span>
        <span>Товары</span>
    </a>
    <a href="/admin/orders" class="btn btn-outline" style="justify-content: flex-start;">
        <span style="font-size: var(--text-xl);">📦</span>
        <span>Заказы</span>
    </a>
</div>

<!-- Recent Orders -->
<?php if (!empty($recentOrders)): ?>
<div class="admin-table-wrapper">
    <div style="padding: var(--space-5) var(--space-6); border-bottom: 1px solid var(--bg-muted); background-color: var(--bg-muted);">
        <h3 style="margin: 0; font-size: var(--text-lg); font-weight: 600;">📋 Последние заказы</h3>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Покупатель</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Дата</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= e($order['buyer_name']) ?></td>
                    <td><?= price($order['total_amount']) ?></td>
                    <td>
                        <span class="order-status <?= orderStatusClass($order['status']) ?>">
                            <?= orderStatus($order['status']) ?>
                        </span>
                    </td>
                    <td><?= formatDateTime($order['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
