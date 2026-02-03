<?php
$breadcrumbs = [
    ['title' => 'Корзина', 'url' => '/cart'],
    ['title' => 'Оформление заказа']
];
$errors = errors();
?>

<div class="container">
    <?php include __DIR__ . '/../partials/breadcrumbs.php'; ?>
</div>

<div class="checkout-page">
    <div class="container">
        <h1 style="margin-bottom: var(--space-8);">Оформление заказа</h1>
        
        <form action="/checkout" method="POST">
            <?= csrf() ?>
            
            <div class="checkout-layout">
                <!-- Checkout Form -->
                <div class="checkout-form">
                    <div class="checkout-form-section">
                        <h2 class="checkout-section-title">Контактные данные</h2>
                        
                        <div class="form-group">
                            <label class="form-label">Имя</label>
                            <input 
                                type="text" 
                                class="form-input" 
                                value="<?= e($user['full_name']) ?>"
                                disabled
                            >
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input 
                                type="email" 
                                class="form-input" 
                                value="<?= e($user['email']) ?>"
                                disabled
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_phone" class="form-label form-label-required">Телефон</label>
                            <input 
                                type="tel" 
                                id="contact_phone" 
                                name="contact_phone" 
                                class="form-input <?= isset($errors['contact_phone']) ? 'is-invalid' : '' ?>"
                                value="<?= e(old('contact_phone')) ?>"
                                placeholder="+7 (999) 123-45-67"
                                required
                            >
                            <?php if (isset($errors['contact_phone'])): ?>
                                <div class="form-error"><?= e($errors['contact_phone']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="checkout-form-section">
                        <h2 class="checkout-section-title">Доставка</h2>
                        
                        <div class="form-group">
                            <label for="delivery_address" class="form-label form-label-required">Адрес доставки</label>
                            <textarea 
                                id="delivery_address" 
                                name="delivery_address" 
                                class="form-textarea <?= isset($errors['delivery_address']) ? 'is-invalid' : '' ?>"
                                placeholder="Город, улица, дом, квартира, индекс"
                                required
                            ><?= e(old('delivery_address')) ?></textarea>
                            <?php if (isset($errors['delivery_address'])): ?>
                                <div class="form-error"><?= e($errors['delivery_address']) ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes" class="form-label">Комментарий к заказу</label>
                            <textarea 
                                id="notes" 
                                name="notes" 
                                class="form-textarea"
                                placeholder="Дополнительные пожелания..."
                                style="min-height: 80px;"
                            ><?= e(old('notes')) ?></textarea>
                        </div>
                    </div>
                    
                    <div class="checkout-form-section">
                        <h2 class="checkout-section-title">Подтверждение</h2>
                        
                        <div class="form-group">
                            <label for="confirm_password" class="form-label form-label-required">
                                Введите пароль для подтверждения заказа
                            </label>
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                class="form-input <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                required
                            >
                            <?php if (isset($errors['confirm_password'])): ?>
                                <div class="form-error"><?= e($errors['confirm_password']) ?></div>
                            <?php endif; ?>
                            <div class="form-hint">Это необходимо для защиты вашего заказа</div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="cart-summary">
                    <h2 class="cart-summary-title">Ваш заказ</h2>
                    
                    <div style="margin-bottom: var(--space-4); max-height: 300px; overflow-y: auto;">
                        <?php foreach ($cart['items'] as $item): ?>
                            <div style="display: flex; gap: var(--space-3); padding: var(--space-3) 0; border-bottom: 1px solid var(--bg-muted);">
                                <?php if ($item['product_image']): ?>
                                    <img src="<?= upload($item['product_image']) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: var(--radius-sm);">
                                <?php endif; ?>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-size: var(--text-sm); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= e($item['product_name']) ?>
                                    </div>
                                    <div style="font-size: var(--text-xs); color: var(--text-muted);">
                                        <?= $item['quantity'] ?> × <?= price($item['price']) ?>
                                    </div>
                                </div>
                                <div style="font-weight: 500; white-space: nowrap;">
                                    <?= price($item['price'] * $item['quantity']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-summary-row">
                        <span>Товары (<?= $cart['count'] ?> шт.)</span>
                        <span><?= price($cart['subtotal']) ?></span>
                    </div>
                    
                    <div class="cart-summary-row cart-summary-total">
                        <span>К оплате</span>
                        <span><?= price($cart['subtotal']) ?></span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top: var(--space-6);">
                        Подтвердить заказ
                    </button>
                    
                    <a href="/cart" class="btn btn-ghost btn-block" style="margin-top: var(--space-2);">
                        ← Вернуться в корзину
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php clearOld(); ?>
