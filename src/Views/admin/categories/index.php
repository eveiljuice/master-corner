<div class="admin-header-row">
    <p class="text-muted"><?= count($categories) ?> <?= plural(count($categories), 'категория', 'категории', 'категорий') ?></p>
    <a href="/admin/categories/add" class="btn btn-primary">✨ Добавить категорию</a>
</div>

<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Slug</th>
                <th>Товаров</th>
                <th>Порядок</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td><strong><?= e($cat['name']) ?></strong></td>
                    <td><code><?= e($cat['slug']) ?></code></td>
                    <td><?= $cat['products_count'] ?? 0 ?></td>
                    <td><?= $cat['sort_order'] ?></td>
                    <td>
                        <div class="admin-actions">
                            <a href="/admin/categories/<?= $cat['id'] ?>/edit" class="admin-action-btn" title="Редактировать">✏️</a>
                            <?php if (($cat['products_count'] ?? 0) == 0): ?>
                                <form action="/admin/categories/<?= $cat['id'] ?>/delete" method="POST" class="admin-inline-form" onsubmit="return confirm('Удалить категорию?');">
                                    <?= csrf() ?>
                                    <button type="submit" class="admin-action-btn" title="Удалить">🗑️</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
