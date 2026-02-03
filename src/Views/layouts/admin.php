<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Админ-панель') ?> — Уголок Мастера</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/styles.css') ?>">
</head>
<body class="admin-body">
    <!-- Flash Messages -->
    <?php if ($successMsg = flash('success')): ?>
    <div class="alert alert-success">
        <span><?= e($successMsg) ?></span>
        <a href="<?= $_SERVER['REQUEST_URI'] ?>" class="alert-close">&times;</a>
    </div>
    <?php endif; ?>
    
    <?php if ($errorMsg = flash('error')): ?>
    <div class="alert alert-error">
        <span><?= e($errorMsg) ?></span>
        <a href="<?= $_SERVER['REQUEST_URI'] ?>" class="alert-close">&times;</a>
    </div>
    <?php endif; ?>

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <a href="/" class="logo">
                    <span class="logo-icon">✦</span>
                    <span class="logo-text">Уголок Мастера</span>
                </a>
            </div>
            
            <nav class="admin-nav">
                <a href="/admin" class="admin-nav-link <?= $_SERVER['REQUEST_URI'] === '/admin' ? 'active' : '' ?>">
                    <span class="admin-nav-icon">📊</span>
                    Дашборд
                </a>
                <a href="/admin/users" class="admin-nav-link <?= isActive('/admin/users') ? 'active' : '' ?>">
                    <span class="admin-nav-icon">👥</span>
                    Пользователи
                </a>
                <a href="/admin/categories" class="admin-nav-link <?= isActive('/admin/categories') ? 'active' : '' ?>">
                    <span class="admin-nav-icon">📁</span>
                    Категории
                </a>
                <a href="/admin/products" class="admin-nav-link <?= isActive('/admin/products') ? 'active' : '' ?>">
                    <span class="admin-nav-icon">🛍️</span>
                    Товары
                </a>
                <a href="/admin/orders" class="admin-nav-link <?= isActive('/admin/orders') ? 'active' : '' ?>">
                    <span class="admin-nav-icon">📦</span>
                    Заказы
                </a>
                <a href="/admin/reviews" class="admin-nav-link <?= isActive('/admin/reviews') ? 'active' : '' ?>">
                    <span class="admin-nav-icon">⭐</span>
                    Отзывы
                </a>
            </nav>
            
            <div class="admin-sidebar-footer">
                <a href="/" class="admin-nav-link">
                    <span class="admin-nav-icon">🏠</span>
                    На сайт
                </a>
                <form action="/logout" method="POST">
                    <?= csrf() ?>
                    <button type="submit" class="admin-nav-link admin-logout-btn">
                        <span class="admin-nav-icon">🚪</span>
                        Выйти
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <h1 class="admin-page-title"><?= e($pageTitle ?? 'Админ-панель') ?></h1>
                <div class="admin-header-user">
                    <span>👤 <?= e(user()['full_name']) ?></span>
                </div>
            </header>
            
            <div class="admin-content">
                <?= $content ?>
            </div>
        </main>
    </div>
</body>
</html>
