<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Уголок Мастера') ?> — Изделия ручной работы</title>
    <meta name="description" content="<?= e($description ?? 'Маркетплейс уникальных изделий ручной работы от талантливых мастеров') ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/styles.css') ?>">
</head>
<body>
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

    <!-- Header -->
    <header class="header">
        <div class="container header-inner">
            <!-- Mobile Menu Toggle -->
            <input type="checkbox" id="mobile-menu-toggle" class="mobile-menu-checkbox">
            <label for="mobile-menu-toggle" class="mobile-menu-btn">
                <span></span>
                <span></span>
                <span></span>
            </label>
            
            <!-- Logo -->
            <a href="/" class="logo">
                <span class="logo-icon">✦</span>
                <span class="logo-text">Уголок Мастера</span>
            </a>
            
            <!-- Navigation -->
            <nav class="nav">
                <a href="/catalog" class="nav-link <?= isActive('/catalog') ? 'active' : '' ?>">Каталог</a>
                <a href="/artisans" class="nav-link <?= isActive('/artisans') ? 'active' : '' ?>">Мастера</a>
                <a href="/about" class="nav-link <?= isActive('/about') ? 'active' : '' ?>">О проекте</a>
            </nav>
            
            <!-- User Actions -->
            <div class="header-actions">
                <?php if (auth()): ?>
                    <!-- Cart -->
                    <a href="/cart" class="header-icon cart-icon" title="Корзина">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <?php 
                        $cartCount = \App\Core\Session::get('cart_count', 0);
                        if ($cartCount > 0): 
                        ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <!-- User Dropdown -->
                    <div class="user-dropdown">
                        <button class="user-dropdown-btn">
                            <?php if (user()['avatar_path']): ?>
                                <img src="<?= upload(user()['avatar_path']) ?>" alt="" class="user-avatar-small">
                            <?php else: ?>
                                <span class="user-avatar-placeholder"><?= mb_substr(user()['full_name'], 0, 1) ?></span>
                            <?php endif; ?>
                            <span class="user-name"><?= e(user()['full_name']) ?></span>
                        </button>
                        <div class="user-dropdown-menu">
                            <a href="/profile" class="dropdown-item">Мой профиль</a>
                            <a href="/orders" class="dropdown-item">Мои заказы</a>
                            <?php if (\App\Core\Auth::isArtisan()): ?>
                                <div class="dropdown-divider"></div>
                                <a href="/workshop" class="dropdown-item">Моя мастерская</a>
                            <?php endif; ?>
                            <?php if (\App\Core\Auth::isAdmin()): ?>
                                <div class="dropdown-divider"></div>
                                <a href="/admin" class="dropdown-item">Админ-панель</a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <form action="/logout" method="POST" class="dropdown-form">
                                <?= csrf() ?>
                                <button type="submit" class="dropdown-item dropdown-item-danger">Выйти</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/login" class="btn btn-outline btn-sm">Войти</a>
                    <a href="/register" class="btn btn-primary btn-sm">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="/" class="logo footer-logo">
                        <span class="logo-icon">✦</span>
                        <span class="logo-text">Уголок Мастера</span>
                    </a>
                    <p class="footer-tagline">Маркетплейс уникальных изделий ручной работы от талантливых мастеров России</p>
                </div>
                
                <div class="footer-links">
                    <h4 class="footer-title">Покупателям</h4>
                    <a href="/catalog">Каталог</a>
                    <a href="/artisans">Наши мастера</a>
                    <a href="/about">О проекте</a>
                </div>
                
                <div class="footer-links">
                    <h4 class="footer-title">Мастерам</h4>
                    <a href="/register">Стать продавцом</a>
                    <a href="/workshop">Панель мастера</a>
                </div>
                
                <div class="footer-links">
                    <h4 class="footer-title">Информация</h4>
                    <a href="/delivery">Доставка и оплата</a>
                    <a href="/faq">Вопросы и ответы</a>
                    <a href="/contacts">Контакты</a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Уголок Мастера. Все права защищены.</p>
            </div>
        </div>
    </footer>
</body>
</html>
