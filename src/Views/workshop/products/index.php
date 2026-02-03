<?php
$breadcrumbs = [
    ['title' => 'Мастерская', 'url' => '/workshop'],
    ['title' => 'Мои товары']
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
                    <a href="/workshop/products" class="workshop-nav-link active">📦 Мои товары</a>
                    <a href="/workshop/orders" class="workshop-nav-link">🛒 Заказы</a>
                    <a href="/workshop/reviews" class="workshop-nav-link">⭐ Отзывы</a>
                    <a href="/workshop/profile" class="workshop-nav-link">⚙️ Профиль мастерской</a>
                </nav>
            </aside>
            
            <!-- Content -->
            <div class="workshop-content">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
                    <h1>Мои товары</h1>
                    <a href="/workshop/products/add" class="btn btn-primary">+ Добавить товар</a>
                </div>
                
                <?php if (empty($products)): ?>
                    <div style="text-align: center; padding: var(--space-12); background: var(--bg-surface); border-radius: var(--radius-lg);">
                        <p style="font-size: 4rem; margin-bottom: var(--space-4);">📦</p>
                        <h2 style="margin-bottom: var(--space-4);">У вас пока нет товаров</h2>
                        <p class="text-muted" style="margin-bottom: var(--space-6);">Добавьте свой первый товар, чтобы начать продавать</p>
                        <a href="/workshop/products/add" class="btn btn-primary btn-lg">Добавить товар</a>
                    </div>
                <?php else: ?>
                    <div class="admin-table-wrapper">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Фото</th>
                                    <th>Название</th>
                                    <th>Категория</th>
                                    <th>Цена</th>
                                    <th>В наличии</th>
                                    <th>Рейтинг</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td>
                                            <?php if ($product['main_image']): ?>
                                                <img src="<?= upload($product['main_image']) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: var(--radius-sm);">
                                            <?php else: ?>
                                                <div style="width: 50px; height: 50px; background: var(--bg-muted); border-radius: var(--radius-sm);"></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="/product/<?= $product['id'] ?>" target="_blank">
                                                <?= e($product['name']) ?>
                                            </a>
                                            <?php if (!$product['is_visible']): ?>
                                                <span style="color: var(--color-error); font-size: var(--text-xs);">(скрыт)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= e($product['category_name']) ?></td>
                                        <td><?= price($product['price']) ?></td>
                                        <td>
                                            <?php if ($product['quantity'] > 0): ?>
                                                <span style="color: var(--color-success);"><?= $product['quantity'] ?> шт.</span>
                                            <?php else: ?>
                                                <span style="color: var(--color-error);">Нет</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($product['reviews_count'] > 0): ?>
                                                ★ <?= number_format($product['avg_rating'], 1) ?>
                                                <span class="text-muted">(<?= $product['reviews_count'] ?>)</span>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="admin-actions">
                                                <a href="/workshop/products/<?= $product['id'] ?>/edit" class="admin-action-btn" title="Редактировать">✏️</a>
                                                <form action="/workshop/products/<?= $product['id'] ?>/delete" method="POST" style="display: inline;" onsubmit="return confirm('Удалить товар?');">
                                                    <?= csrf() ?>
                                                    <button type="submit" class="admin-action-btn" title="Удалить">🗑️</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
