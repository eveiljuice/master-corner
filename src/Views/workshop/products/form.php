<?php
$isEdit = !empty($product);
$breadcrumbs = [
    ['title' => 'Мастерская', 'url' => '/workshop'],
    ['title' => 'Мои товары', 'url' => '/workshop/products'],
    ['title' => $isEdit ? 'Редактировать' : 'Добавить товар']
];
$errors = errors();
?>

<div class="container">
    <?php include __DIR__ . '/../../partials/breadcrumbs.php'; ?>
</div>

<div class="section">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <h1 style="margin-bottom: var(--space-8);">
                <?= $isEdit ? 'Редактировать товар' : 'Добавить товар' ?>
            </h1>
            
            <form 
                action="<?= $isEdit ? '/workshop/products/' . $product['id'] . '/edit' : '/workshop/products/add' ?>" 
                method="POST"
                enctype="multipart/form-data"
            >
                <?= csrf() ?>
                
                <div class="checkout-form-section">
                    <h2 class="checkout-section-title">Основная информация</h2>
                    
                    <div class="form-group">
                        <label for="name" class="form-label form-label-required">Название</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value="<?= e(old('name', $product['name'] ?? '')) ?>"
                            required
                        >
                        <?php if (isset($errors['name'])): ?>
                            <div class="form-error"><?= e($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id" class="form-label form-label-required">Категория</label>
                        <select 
                            id="category_id" 
                            name="category_id" 
                            class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>"
                            required
                        >
                            <option value="">Выберите категорию</option>
                            <?php foreach ($categories as $cat): ?>
                                <option 
                                    value="<?= $cat['id'] ?>"
                                    <?= old('category_id', $product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>
                                >
                                    <?= e($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['category_id'])): ?>
                            <div class="form-error"><?= e($errors['category_id']) ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="description" class="form-label form-label-required">Описание</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-textarea <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                            rows="5"
                            required
                        ><?= e(old('description', $product['description'] ?? '')) ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="form-error"><?= e($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                        <div class="form-group">
                            <label for="price" class="form-label form-label-required">Цена, ₽</label>
                            <input 
                                type="number" 
                                id="price" 
                                name="price" 
                                class="form-input <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                                value="<?= e(old('price', $product['price'] ?? '')) ?>"
                                min="1"
                                step="0.01"
                                required
                            >
                            <?php if (isset($errors['price'])): ?>
                                <div class="form-error"><?= e($errors['price']) ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="quantity" class="form-label form-label-required">Количество</label>
                            <input 
                                type="number" 
                                id="quantity" 
                                name="quantity" 
                                class="form-input <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>"
                                value="<?= e(old('quantity', $product['quantity'] ?? '0')) ?>"
                                min="0"
                                required
                            >
                            <?php if (isset($errors['quantity'])): ?>
                                <div class="form-error"><?= e($errors['quantity']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="checkout-form-section">
                    <h2 class="checkout-section-title">Характеристики</h2>
                    
                    <div class="form-group">
                        <label for="material" class="form-label">Материал</label>
                        <input 
                            type="text" 
                            id="material" 
                            name="material" 
                            class="form-input"
                            value="<?= e(old('material', $product['material'] ?? '')) ?>"
                            placeholder="Например: керамика, дерево, хлопок"
                        >
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4);">
                        <div class="form-group">
                            <label for="dimensions" class="form-label">Размеры</label>
                            <input 
                                type="text" 
                                id="dimensions" 
                                name="dimensions" 
                                class="form-input"
                                value="<?= e(old('dimensions', $product['dimensions'] ?? '')) ?>"
                                placeholder="Например: 20×15×10 см"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="weight" class="form-label">Вес</label>
                            <input 
                                type="text" 
                                id="weight" 
                                name="weight" 
                                class="form-input"
                                value="<?= e(old('weight', $product['weight'] ?? '')) ?>"
                                placeholder="Например: 500 г"
                            >
                        </div>
                    </div>
                </div>
                
                <div class="checkout-form-section">
                    <h2 class="checkout-section-title">Изображения</h2>
                    
                    <?php if ($isEdit && !empty($product['images'])): ?>
                        <div style="margin-bottom: var(--space-6);">
                            <p class="form-label">Текущие изображения</p>
                            <div style="display: flex; gap: var(--space-3); flex-wrap: wrap;">
                                <?php foreach ($product['images'] as $image): ?>
                                    <div style="position: relative;">
                                        <img 
                                            src="<?= upload($image['file_path']) ?>" 
                                            alt="" 
                                            style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--radius-md);"
                                        >
                                        <label style="position: absolute; top: -8px; right: -8px; background: var(--color-error); color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 12px;">
                                            <input type="checkbox" name="delete_images[]" value="<?= $image['id'] ?>" style="display: none;">
                                            ✕
                                        </label>
                                        <?php if ($image['is_main']): ?>
                                            <span style="position: absolute; bottom: 4px; left: 4px; background: var(--color-primary); color: white; padding: 2px 6px; font-size: 10px; border-radius: 4px;">
                                                Главное
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="form-hint">Отметьте изображения, которые хотите удалить</div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="images" class="form-label">
                            <?= $isEdit ? 'Добавить новые изображения' : 'Загрузить изображения' ?>
                        </label>
                        <input 
                            type="file" 
                            id="images" 
                            name="images[]" 
                            class="form-input"
                            accept="image/jpeg,image/png,image/gif,image/webp"
                            multiple
                        >
                        <div class="form-hint">JPG, PNG, GIF или WebP. Максимум 5 МБ каждый. Первое изображение будет главным.</div>
                    </div>
                </div>
                
                <div style="display: flex; gap: var(--space-4);">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <?= $isEdit ? 'Сохранить' : 'Добавить товар' ?>
                    </button>
                    <a href="/workshop/products" class="btn btn-ghost btn-lg">Отмена</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php clearOld(); ?>
