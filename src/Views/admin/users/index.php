<!-- Filters -->
<div class="admin-filters">
    <form action="/admin/users" method="GET" class="admin-search-form">
        <input 
            type="text" 
            name="search" 
            class="form-input" 
            placeholder="🔍 Поиск по имени, email, логину..."
            value="<?= e($search) ?>"
        >
        <button type="submit" class="btn btn-primary">Найти</button>
    </form>
    
    <div class="admin-filter-tabs">
        <a href="/admin/users" class="admin-filter-tab <?= empty($currentRole) ? 'active' : '' ?>">Все</a>
        <a href="/admin/users?role=buyer" class="admin-filter-tab <?= $currentRole === 'buyer' ? 'active' : '' ?>">Покупатели</a>
        <a href="/admin/users?role=artisan" class="admin-filter-tab <?= $currentRole === 'artisan' ? 'active' : '' ?>">Мастера</a>
        <a href="/admin/users?role=admin" class="admin-filter-tab <?= $currentRole === 'admin' ? 'active' : '' ?>">Админы</a>
    </div>
</div>

<!-- Users Table -->
<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Логин</th>
                <th>Роль</th>
                <th>Статус</th>
                <th>Дата регистрации</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users['items'] as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: var(--space-2);">
                            <?php if ($user['avatar_path']): ?>
                                <img src="<?= upload($user['avatar_path']) ?>" alt="" class="admin-table-avatar">
                            <?php endif; ?>
                            <span><?= e($user['full_name']) ?></span>
                        </div>
                    </td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['username']) ?></td>
                    <td>
                        <form action="/admin/users/<?= $user['id'] ?>/role" method="POST" class="admin-inline-form">
                            <?= csrf() ?>
                            <select name="role" onchange="this.form.submit()" class="form-select admin-select-sm">
                                <option value="buyer" <?= $user['role'] === 'buyer' ? 'selected' : '' ?>>Покупатель</option>
                                <option value="artisan" <?= $user['role'] === 'artisan' ? 'selected' : '' ?>>Мастер</option>
                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Админ</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <?php if ($user['is_blocked']): ?>
                            <span class="admin-status admin-status-error">🔒 Заблокирован</span>
                        <?php else: ?>
                            <span class="admin-status admin-status-success">✓ Активен</span>
                        <?php endif; ?>
                    </td>
                    <td><?= formatDate($user['created_at']) ?></td>
                    <td>
                        <?php if ($user['id'] != \App\Core\Auth::id()): ?>
                            <form action="/admin/users/<?= $user['id'] ?>/block" method="POST" class="admin-inline-form">
                                <?= csrf() ?>
                                <button type="submit" class="admin-action-btn" title="<?= $user['is_blocked'] ? 'Разблокировать' : 'Заблокировать' ?>">
                                    <?= $user['is_blocked'] ? '🔓' : '🔒' ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php 
$queryParams = array_filter(['search' => $search, 'role' => $currentRole]);
echo pagination($users['page'], $users['total_pages'], '/admin/users', $queryParams); 
?>
