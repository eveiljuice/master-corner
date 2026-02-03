<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1 class="auth-title">Вход</h1>
                <p class="auth-subtitle">Войдите в свой аккаунт</p>
            </div>
            
            <?php $errors = errors(); ?>
            
            <form action="/login" method="POST">
                <?= csrf() ?>
                
                <div class="form-group">
                    <label for="identifier" class="form-label">Email или логин</label>
                    <input 
                        type="text" 
                        id="identifier" 
                        name="identifier" 
                        class="form-input <?= isset($errors['identifier']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old('identifier')) ?>"
                        placeholder="Введите email или логин"
                        required
                        autofocus
                    >
                    <?php if (isset($errors['identifier'])): ?>
                        <div class="form-error"><?= e($errors['identifier']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                        placeholder="Введите пароль"
                        required
                    >
                    <?php if (isset($errors['password'])): ?>
                        <div class="form-error"><?= e($errors['password']) ?></div>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Войти
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Нет аккаунта? <a href="/register">Зарегистрируйтесь</a></p>
            </div>
        </div>
    </div>
</div>
<?php clearOld(); ?>
