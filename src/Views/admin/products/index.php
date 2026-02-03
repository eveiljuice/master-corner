<div class="admin-header-row">
    <p class="text-muted"><?= $products['total'] ?> <?= plural($products['total'], 'товар', 'товара', 'товаров') ?></p>
</div>

<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Фото</th>
                <th>Название</th>
                <th>Мастер</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Наличие</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products['items'] as $product): ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td>
                        <?php if ($product['main_image']): ?>
                            <img src="<?= upload($product['main_image']) ?>" alt="" class="admin-table-image">
                        <?php else: ?>
                            <div class="admin-table-image-placeholder">—</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/product/<?= $product['id'] ?>" target="_blank">
                            <?= e(truncate($product['name'], 40)) ?>
                        </a>
                    </td>
                    <td><?= e($product['artisan_name'] ?: $product['artisan_full_name']) ?></td>
                    <td><?= e($product['category_name']) ?></td>
                    <td><?= price($product['price']) ?></td>
                    <td><?= $product['quantity'] ?> шт.</td>
                    <td>
                        <?php if ($product['is_visible']): ?>
                            <span class="admin-status admin-status-success">✓ Видимый</span>
                        <?php else: ?>
                            <span class="admin-status admin-status-error">✗ Скрыт</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="admin-actions">
                            <form action="/admin/products/<?= $product['id'] ?>/hide" method="POST" class="admin-inline-form">
                                <?= csrf() ?>
                                <button type="submit" class="admin-action-btn" title="<?= $product['is_visible'] ? 'Скрыть' : 'Показать' ?>">
                                    <?= $product['is_visible'] ? '👁️' : '👁️‍🗨️' ?>
                                </button>
                            </form>
                            <form action="/admin/products/<?= $product['id'] ?>/delete" method="POST" class="admin-inline-form" onsubmit="return confirm('Удалить товар?');">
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

<?= pagination($products['page'], $products['total_pages'], '/admin/products') ?>
