<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1 class="auth-title">Регистрация</h1>
                <p class="auth-subtitle">Создайте аккаунт на Уголке Мастера</p>
            </div>
            
            <?php $errors = errors(); ?>
            
            <form action="/register" method="POST">
                <?= csrf() ?>
                
                <div class="form-group">
                    <label for="full_name" class="form-label form-label-required">ФИО</label>
                    <input 
                        type="text" 
                        id="full_name" 
                        name="full_name" 
                        class="form-input <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old('full_name')) ?>"
                        placeholder="Иванов Иван Иванович"
                        required
                        autofocus
                    >
                    <?php if (isset($errors['full_name'])): ?>
                        <div class="form-error"><?= e($errors['full_name']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="username" class="form-label form-label-required">Логин</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="form-input <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old('username')) ?>"
                        placeholder="ivan123"
                        pattern="[a-zA-Z0-9]{3,50}"
                        required
                    >
                    <div class="form-hint">3-50 символов, только латиница и цифры</div>
                    <?php if (isset($errors['username'])): ?>
                        <div class="form-error"><?= e($errors['username']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label form-label-required">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old('email')) ?>"
                        placeholder="ivan@example.com"
                        required
                    >
                    <?php if (isset($errors['email'])): ?>
                        <div class="form-error"><?= e($errors['email']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label form-label-required">Пароль</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                        placeholder="Минимум 6 символов"
                        minlength="6"
                        required
                    >
                    <?php if (isset($errors['password'])): ?>
                        <div class="form-error"><?= e($errors['password']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="password_confirm" class="form-label form-label-required">Подтвердите пароль</label>
                    <input 
                        type="password" 
                        id="password_confirm" 
                        name="password_confirm" 
                        class="form-input <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>"
                        placeholder="Повторите пароль"
                        required
                    >
                    <?php if (isset($errors['password_confirm'])): ?>
                        <div class="form-error"><?= e($errors['password_confirm']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label class="form-label form-label-required">Я хочу</label>
                    <div class="role-selection">
                        <div class="role-option">
                            <input 
                                type="radio" 
                                id="role_buyer" 
                                name="role" 
                                value="buyer"
                                <?= old('role', 'buyer') === 'buyer' ? 'checked' : '' ?>
                                required
                            >
                            <label for="role_buyer">
                                <span class="role-icon">🛒</span>
                                <span class="role-title">Покупать</span>
                                <span class="role-desc">Искать уникальные изделия ручной работы</span>
                            </label>
                        </div>
                        <div class="role-option">
                            <input 
                                type="radio" 
                                id="role_artisan" 
                                name="role" 
                                value="artisan"
                                <?= old('role') === 'artisan' ? 'checked' : '' ?>
                            >
                            <label for="role_artisan">
                                <span class="role-icon">🎨</span>
                                <span class="role-title">Продавать</span>
                                <span class="role-desc">Продавать свои изделия на маркетплейсе</span>
                            </label>
                        </div>
                    </div>
                    <?php if (isset($errors['role'])): ?>
                        <div class="form-error"><?= e($errors['role']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label class="form-checkbox">
                        <input 
                            type="checkbox" 
                            name="agree" 
                            value="1"
                            <?= old('agree') ? 'checked' : '' ?>
                            required
                        >
                        <span>Я согласен с условиями использования</span>
                    </label>
                    <?php if (isset($errors['agree'])): ?>
                        <div class="form-error"><?= e($errors['agree']) ?></div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Зарегистрироваться
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Уже есть аккаунт? <a href="/login">Войдите</a></p>
            </div>
        </div>
    </div>
</div>
<?php clearOld(); ?>
