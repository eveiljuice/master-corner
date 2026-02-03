<!-- Filters -->
<div class="admin-filters">
    <div class="admin-filter-tabs">
        <a href="/admin/orders" class="admin-filter-tab <?= empty($currentStatus) ? 'active' : '' ?>">Все</a>
        <a href="/admin/orders?status=new" class="admin-filter-tab <?= $currentStatus === 'new' ? 'active' : '' ?>">Новые</a>
        <a href="/admin/orders?status=processing" class="admin-filter-tab <?= $currentStatus === 'processing' ? 'active' : '' ?>">В работе</a>
        <a href="/admin/orders?status=shipped" class="admin-filter-tab <?= $currentStatus === 'shipped' ? 'active' : '' ?>">Отправлены</a>
        <a href="/admin/orders?status=delivered" class="admin-filter-tab <?= $currentStatus === 'delivered' ? 'active' : '' ?>">Доставлены</a>
        <a href="/admin/orders?status=cancelled" class="admin-filter-tab <?= $currentStatus === 'cancelled' ? 'active' : '' ?>">Отменены</a>
    </div>
</div>

<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Покупатель</th>
                <th>Email</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Дата</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders['items'] as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= e($order['buyer_name']) ?></td>
                    <td><?= e($order['buyer_email']) ?></td>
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

<?php 
$queryParams = $currentStatus ? ['status' => $currentStatus] : [];
echo pagination($orders['page'], $orders['total_pages'], '/admin/orders', $queryParams); 
?>
