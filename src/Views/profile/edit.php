<?php
$breadcrumbs = [
    ['title' => 'Профиль', 'url' => '/profile'],
    ['title' => 'Редактирование']
];
$errors = errors();
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="profile-page">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto;">
            <h1 style="margin-bottom: var(--space-8);">Редактирование профиля</h1>
            
            <form action="/profile/edit" method="POST" enctype="multipart/form-data" class="checkout-form-section">
                <?= csrf() ?>
                
                <!-- Avatar -->
                <div class="form-group" style="text-align: center; margin-bottom: var(--space-8);">
                    <?php if ($user['avatar_path']): ?>
                        <img src="<?= upload($user['avatar_path']) ?>" alt="" class="profile-avatar" style="margin: 0 auto var(--space-4);">
                    <?php else: ?>
                        <span class="profile-avatar-placeholder" style="margin: 0 auto var(--space-4);">
                            <?= mb_substr($user['full_name'], 0, 1) ?>
                        </span>
                    <?php endif; ?>
                    
                    <label for="avatar" class="btn btn-outline btn-sm" style="cursor: pointer;">
                        Изменить фото
                    </label>
                    <input 
                        type="file" 
                        id="avatar" 
                        name="avatar" 
                        accept="image/jpeg,image/png,image/gif,image/webp"
                        style="display: none;"
                    >
                    <div class="form-hint">JPG, PNG, GIF или WebP. Максимум 5 МБ.</div>
                </div>
                
                <div class="form-group">
                    <label for="full_name" class="form-label form-label-required">ФИО</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        class="form-input <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old('full_name', $user['full_name'])) ?>"
                        required
                    >
                    <?php if (isset($errors['full_name'])): ?>
                        <div class="form-error"><?= e($errors['full_name']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label form-label-required">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old('email', $user['email'])) ?>"
                        required
                    >
                    <?php if (isset($errors['email'])): ?>
                        <div class="form-error"><?= e($errors['email']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Логин</label>
                    <input 
                        type="text" 
                        class="form-input"
                        value="<?= e($user['username']) ?>"
                        disabled
                    >
                    <div class="form-hint">Логин изменить нельзя</div>
                </div>
                
                <hr style="border: none; border-top: 1px solid var(--bg-muted); margin: var(--space-8) 0;">
                
                <h3 style="margin-bottom: var(--space-4);">Изменить пароль</h3>
                <p class="text-muted text-small" style="margin-bottom: var(--space-4);">
                    Оставьте поля пустыми, если не хотите менять пароль
                </p>
                
                <div class="form-group">
                    <label for="current_password" class="form-label">Текущий пароль</label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        class="form-input <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>"
                    >
                    <?php if (isset($errors['current_password'])): ?>
                        <div class="form-error"><?= e($errors['current_password']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="new_password" class="form-label">Новый пароль</label>
                    <input 
                        type="password" 
                        id="new_password" 
                        name="new_password" 
                        class="form-input <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>"
                        minlength="6"
                    >
                    <?php if (isset($errors['new_password'])): ?>
                        <div class="form-error"><?= e($errors['new_password']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div style="display: flex; gap: var(--space-4); margin-top: var(--space-8);">
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                    <a href="/profile" class="btn btn-ghost">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php clearOld(); ?>
