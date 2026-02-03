<div class="admin-header-row">
    <p class="text-muted"><?= $reviews['total'] ?> <?= plural($reviews['total'], 'отзыв', 'отзыва', 'отзывов') ?></p>
</div>

<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Товар</th>
                <th>Покупатель</th>
                <th>Оценка</th>
                <th>Комментарий</th>
                <th>Дата</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reviews['items'] as $review): ?>
                <tr>
                    <td><?= $review['id'] ?></td>
                    <td>
                        <a href="/product/<?= $review['product_id'] ?>" target="_blank">
                            <?= e(truncate($review['product_name'], 30)) ?>
                        </a>
                    </td>
                    <td><?= e($review['buyer_name']) ?></td>
                    <td>
                        <div class="admin-table-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="<?= $i <= $review['rating'] ? 'star' : 'star-empty' ?>">★</span>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td><?= e(truncate($review['comment'] ?? '—', 50)) ?></td>
                    <td><?= formatDate($review['created_at']) ?></td>
                    <td>
                        <?php if ($review['is_visible']): ?>
                            <span class="admin-status admin-status-success">✓ Видим</span>
                        <?php else: ?>
                            <span class="admin-status admin-status-error">✗ Скрыт</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="admin-actions">
                            <form action="/admin/reviews/<?= $review['id'] ?>/hide" method="POST" class="admin-inline-form">
                                <?= csrf() ?>
                                <button type="submit" class="admin-action-btn" title="<?= $review['is_visible'] ? 'Скрыть' : 'Показать' ?>">
                                    <?= $review['is_visible'] ? '👁️' : '👁️‍🗨️' ?>
                                </button>
                            </form>
                            <form action="/admin/reviews/<?= $review['id'] ?>/delete" method="POST" class="admin-inline-form" onsubmit="return confirm('Удалить отзыв?');">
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

<?= pagination($reviews['page'], $reviews['total_pages'], '/admin/reviews') ?>
