<?php include BASE_PATH . '/src/Views/partials/breadcrumbs.php'; ?>

<div class="page-contacts">
    <section class="contacts-hero">
        <h1>Контакты</h1>
        <p>Мы всегда рады помочь и ответить на ваши вопросы</p>
    </section>
    
    <div class="contacts-grid">
        <!-- Contact Info -->
        <div class="contacts-info">
            <div class="contact-card">
                <span class="contact-icon">📧</span>
                <h3>Email</h3>
                <p><a href="mailto:info@ugolok-mastera.ru">info@ugolok-mastera.ru</a></p>
                <p class="text-muted">Ответим в течение 24 часов</p>
            </div>
            
            <div class="contact-card">
                <span class="contact-icon">📱</span>
                <h3>Телефон</h3>
                <p><a href="tel:+78001234567">8 (800) 123-45-67</a></p>
                <p class="text-muted">Пн-Пт: 9:00 - 18:00</p>
            </div>
            
            <div class="contact-card">
                <span class="contact-icon">💬</span>
                <h3>Telegram</h3>
                <p><a href="https://t.me/ugolok_mastera" target="_blank">@ugolok_mastera</a></p>
                <p class="text-muted">Быстрые ответы</p>
            </div>
            
            <div class="contact-card">
                <span class="contact-icon">📍</span>
                <h3>Адрес</h3>
                <p>Москва, ул. Мастеровая, 1</p>
                <p class="text-muted">Для корреспонденции</p>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="contact-form-section">
            <h2>Напишите нам</h2>
            <form action="/contacts" method="POST" class="contact-form">
                <?= csrf() ?>
                
                <div class="form-group">
                    <label for="name" class="form-label form-label-required">Ваше имя</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input"
                        value="<?= e(old('name', auth() ? user()['full_name'] : '')) ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label form-label-required">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input"
                        value="<?= e(old('email', auth() ? user()['email'] : '')) ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="subject" class="form-label">Тема</label>
                    <select id="subject" name="subject" class="form-select">
                        <option value="general">Общий вопрос</option>
                        <option value="order">Вопрос по заказу</option>
                        <option value="partnership">Сотрудничество</option>
                        <option value="artisan">Стать мастером</option>
                        <option value="other">Другое</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="message" class="form-label form-label-required">Сообщение</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        class="form-textarea"
                        rows="5"
                        required
                    ><?= e(old('message')) ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg">Отправить</button>
            </form>
        </div>
    </div>
    
    <!-- FAQ Preview -->
    <section class="contacts-faq">
        <h2>Частые вопросы</h2>
        <div class="faq-list">
            <details class="faq-item">
                <summary class="faq-question">Как сделать заказ?</summary>
                <div class="faq-answer">
                    <p>Выберите понравившийся товар, добавьте его в корзину и перейдите к оформлению заказа. Вам нужно будет указать адрес доставки и контактную информацию.</p>
                </div>
            </details>
            
            <details class="faq-item">
                <summary class="faq-question">Как долго ждать изготовление?</summary>
                <div class="faq-answer">
                    <p>Сроки изготовления зависят от мастера и типа изделия. Обычно это от 3 до 14 дней. Точные сроки указаны в описании каждого товара.</p>
                </div>
            </details>
            
            <details class="faq-item">
                <summary class="faq-question">Можно ли заказать индивидуальное изделие?</summary>
                <div class="faq-answer">
                    <p>Да! Многие наши мастера принимают индивидуальные заказы. Напишите напрямую мастеру через его профиль или свяжитесь с нами.</p>
                </div>
            </details>
            
            <details class="faq-item">
                <summary class="faq-question">Как стать мастером на площадке?</summary>
                <div class="faq-answer">
                    <p>Зарегистрируйтесь на сайте, выбрав роль "Мастер". После регистрации вы получите доступ к личному кабинету, где сможете добавлять товары и управлять заказами.</p>
                </div>
            </details>
        </div>
        
        <div style="text-align: center; margin-top: var(--space-8);">
            <a href="/faq" class="btn btn-outline">Все вопросы и ответы</a>
        </div>
    </section>
</div>

<?php clearOld(); ?>
