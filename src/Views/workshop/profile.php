<?php
$breadcrumbs = [
    ['title' => 'Мастерская', 'url' => '/workshop'],
    ['title' => 'Профиль мастерской']
];
$errors = errors();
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
                    <a href="/workshop" class="workshop-nav-link">📊 Обзор</a>
                    <a href="/workshop/products" class="workshop-nav-link">📦 Мои товары</a>
                    <a href="/workshop/orders" class="workshop-nav-link">🛒 Заказы</a>
                    <a href="/workshop/reviews" class="workshop-nav-link">⭐ Отзывы</a>
                    <a href="/workshop/profile" class="workshop-nav-link active">⚙️ Профиль мастерской</a>
                </nav>
            </aside>
            
            <!-- Content -->
            <div class="workshop-content">
                <h1 style="margin-bottom: var(--space-8);">Профиль мастерской</h1>
                
                <form action="/workshop/profile" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
                    <?= csrf() ?>
                    
                    <div class="checkout-form-section">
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
                            <label for="workshop_name" class="form-label form-label-required">Название мастерской</label>
                            <input 
                                type="text" 
                                id="workshop_name" 
                                name="workshop_name" 
                                class="form-input <?= isset($errors['workshop_name']) ? 'is-invalid' : '' ?>"
                                value="<?= e(old('workshop_name', $user['workshop_name'])) ?>"
                                placeholder="Например: Мастерская керамики"
                                required
                            >
                            <?php if (isset($errors['workshop_name'])): ?>
                                <div class="form-error"><?= e($errors['workshop_name']) ?></div>
                            <?php endif; ?>
                            <div class="form-hint">Это имя будет отображаться на ваших товарах и в профиле</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="workshop_description" class="form-label">О мастерской</label>
                            <textarea 
                                id="workshop_description" 
                                name="workshop_description" 
                                class="form-textarea"
                                rows="5"
                                placeholder="Расскажите о своей мастерской, опыте работы, используемых материалах..."
                            ><?= e(old('workshop_description', $user['workshop_description'])) ?></textarea>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: var(--space-4);">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="/artisan/<?= \App\Core\Auth::id() ?>" class="btn btn-ghost" target="_blank">Посмотреть профиль →</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php clearOld(); ?>
