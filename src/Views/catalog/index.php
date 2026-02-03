<?php
$breadcrumbs = [['title' => 'Каталог', 'url' => '/catalog']];
if ($currentCategory) {
    $breadcrumbs[] = ['title' => $currentCategory['name']];
}
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="container">
    <div class="catalog-layout">
        <!-- Sidebar Filters -->
        <aside class="catalog-sidebar">
            <form action="/catalog" method="GET">
                <!-- Preserve sort -->
                <?php if (!empty($filters['sort'])): ?>
                    <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">
                <?php endif; ?>
                
                <!-- Categories -->
                <div class="filter-section">
                    <h3 class="filter-title">Категории</h3>
                    <div class="filter-list">
                        <div class="filter-item">
                            <input 
                                type="radio" 
                                name="category" 
                                value="" 
                                id="cat_all"
                                <?= empty($filters['category']) ? 'checked' : '' ?>
                                onchange="this.form.submit()"
                            >
                            <label for="cat_all">Все категории</label>
                        </div>
                        <?php foreach ($categories as $cat): ?>
                            <div class="filter-item">
                                <input 
                                    type="radio" 
                                    name="category" 
                                    value="<?= $cat['id'] ?>" 
                                    id="cat_<?= $cat['id'] ?>"
                                    <?= $filters['category'] == $cat['id'] ? 'checked' : '' ?>
                                    onchange="this.form.submit()"
                                >
                                <label for="cat_<?= $cat['id'] ?>">
                                    <?= e($cat['name']) ?>
                                    <span class="text-muted">(<?= $cat['products_count'] ?>)</span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Price -->
                <div class="filter-section">
                    <h3 class="filter-title">Цена, ₽</h3>
                    <div class="filter-price-inputs">
                        <input 
                            type="number" 
                            name="price_min" 
                            placeholder="От"
                            value="<?= e($filters['price_min'] ?? '') ?>"
                            min="0"
                        >
                        <span>—</span>
                        <input 
                            type="number" 
                            name="price_max" 
                            placeholder="До"
                            value="<?= e($filters['price_max'] ?? '') ?>"
                            min="0"
                        >
                    </div>
                    <button type="submit" class="btn btn-outline btn-sm" style="width: 100%; margin-top: var(--space-3);">
                        Применить
                    </button>
                </div>
                
                <!-- Reset -->
                <?php if (!empty($filters['category']) || !empty($filters['price_min']) || !empty($filters['price_max'])): ?>
                    <a href="/catalog" class="btn btn-ghost btn-sm" style="width: 100%;">
                        Сбросить фильтры
                    </a>
                <?php endif; ?>
            </form>
        </aside>
        
        <!-- Products -->
        <div class="catalog-main">
            <div class="catalog-header">
                <h1 style="font-size: var(--text-2xl);">
                    <?= $currentCategory ? e($currentCategory['name']) : 'Каталог' ?>
                </h1>
                
                <div style="display: flex; align-items: center; gap: var(--space-4);">
                    <span class="catalog-count">
                        <?= $products['total'] ?> <?= plural($products['total'], 'товар', 'товара', 'товаров') ?>
                    </span>
                    
                    <form action="/catalog" method="GET" class="catalog-sort">
                        <?php if (!empty($filters['category'])): ?>
                            <input type="hidden" name="category" value="<?= e($filters['category']) ?>">
                        <?php endif; ?>
                        <?php if (!empty($filters['price_min'])): ?>
                            <input type="hidden" name="price_min" value="<?= e($filters['price_min']) ?>">
                        <?php endif; ?>
                        <?php if (!empty($filters['price_max'])): ?>
                            <input type="hidden" name="price_max" value="<?= e($filters['price_max']) ?>">
                        <?php endif; ?>
                        
                        <label for="sort">Сортировка:</label>
                        <select name="sort" id="sort" onchange="this.form.submit()">
                            <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Сначала новые</option>
                            <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Цена: по возрастанию</option>
                            <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Цена: по убыванию</option>
                            <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>По рейтингу</option>
                            <option value="name" <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>По названию</option>
                        </select>
                    </form>
                </div>
            </div>
            
            <?php if (empty($products['items'])): ?>
                <div style="text-align: center; padding: var(--space-16) 0;">
                    <p style="font-size: 4rem; margin-bottom: var(--space-4);">🔍</p>
                    <h2 style="margin-bottom: var(--space-4);">Товары не найдены</h2>
                    <p class="text-muted" style="margin-bottom: var(--space-6);">
                        Попробуйте изменить параметры поиска или сбросить фильтры
                    </p>
                    <a href="/catalog" class="btn btn-primary">Показать все товары</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products['items'] as $product): ?>
                        <?php include __DIR__ . '/../partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                
                <?php 
                // Prepare query params for pagination
                $queryParams = array_filter([
                    'category'  => $filters['category'],
                    'price_min' => $filters['price_min'],
                    'price_max' => $filters['price_max'],
                    'sort'      => $filters['sort'],
                ]);
                
                echo pagination(
                    $products['page'], 
                    $products['total_pages'], 
                    '/catalog',
                    $queryParams
                ); 
                ?>
            <?php endif; ?>
        </div>
    </div>
</div>
