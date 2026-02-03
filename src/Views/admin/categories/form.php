<?php
$isEdit = !empty($category);
$errors = errors();
?>

<div style="max-width: 700px;">
    <div class="admin-form-section">
        <form action="<?= $isEdit ? '/admin/categories/' . $category['id'] . '/edit' : '/admin/categories/add' ?>" method="POST">
            <?= csrf() ?>
            
            <div class="form-group">
                <label for="name" class="form-label form-label-required">Название</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                    value="<?= e(old('name', $category['name'] ?? '')) ?>"
                    required
                    autofocus
                    placeholder="Например: Керамика"
                >
                <?php if (isset($errors['name'])): ?>
                    <div class="form-error"><?= e($errors['name']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="description" class="form-label">Описание</label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="form-textarea"
                    rows="4"
                    placeholder="Краткое описание категории..."
                ><?= e(old('description', $category['description'] ?? '')) ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="sort_order" class="form-label">Порядок сортировки</label>
                <input 
                    type="number" 
                    id="sort_order" 
                    name="sort_order" 
                    class="form-input"
                    value="<?= e(old('sort_order', $category['sort_order'] ?? 0)) ?>"
                    min="0"
                    style="max-width: 150px;"
                >
                <div class="form-hint">Меньшее число = выше в списке категорий</div>
            </div>
            
            <div class="admin-form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? '💾 Сохранить' : '✨ Создать' ?>
                </button>
                <a href="/admin/categories" class="btn btn-ghost">Отмена</a>
            </div>
        </form>
    </div>
</div>
<?php clearOld(); ?>
