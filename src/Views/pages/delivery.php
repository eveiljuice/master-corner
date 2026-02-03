<?php include BASE_PATH . '/src/Views/partials/breadcrumbs.php'; ?>

<div class="page-delivery">
    <section class="page-hero">
        <h1>Доставка и оплата</h1>
        <p>Информация о способах доставки и оплаты заказов</p>
    </section>
    
    <!-- Delivery Methods -->
    <section class="delivery-section">
        <h2>Способы доставки</h2>
        <div class="delivery-methods">
            <div class="delivery-card">
                <span class="delivery-icon">🚚</span>
                <h3>Курьерская доставка</h3>
                <p class="delivery-price">от 350 ₽</p>
                <ul class="delivery-details">
                    <li>По Москве — 1-2 дня</li>
                    <li>По России — 3-7 дней</li>
                    <li>До двери или пункта выдачи</li>
                </ul>
            </div>
            
            <div class="delivery-card">
                <span class="delivery-icon">📦</span>
                <h3>Почта России</h3>
                <p class="delivery-price">от 250 ₽</p>
                <ul class="delivery-details">
                    <li>По России — 5-14 дней</li>
                    <li>Отслеживание посылки</li>
                    <li>Получение в отделении</li>
                </ul>
            </div>
            
            <div class="delivery-card delivery-card-featured">
                <span class="delivery-icon">🏃</span>
                <h3>Самовывоз</h3>
                <p class="delivery-price">Бесплатно</p>
                <ul class="delivery-details">
                    <li>По договорённости с мастером</li>
                    <li>Осмотр изделия на месте</li>
                    <li>Без дополнительных расходов</li>
                </ul>
            </div>
        </div>
        
        <div class="delivery-note">
            <strong>Обратите внимание:</strong> Способ доставки и точную стоимость уточняйте при оформлении заказа. Для хрупких изделий может потребоваться специальная упаковка.
        </div>
    </section>
    
    <!-- Payment Methods -->
    <section class="delivery-section">
        <h2>Способы оплаты</h2>
        <div class="payment-methods">
            <div class="payment-card">
                <span class="payment-icon">💳</span>
                <h3>Банковская карта</h3>
                <p>Visa, Mastercard, МИР — безопасная оплата онлайн</p>
            </div>
            
            <div class="payment-card">
                <span class="payment-icon">📱</span>
                <h3>СБП</h3>
                <p>Быстрые платежи по QR-коду или номеру телефона</p>
            </div>
            
            <div class="payment-card">
                <span class="payment-icon">💰</span>
                <h3>Наличные</h3>
                <p>При получении курьеру или мастеру при самовывозе</p>
            </div>
        </div>
    </section>
    
    <!-- Important Info -->
    <section class="delivery-section">
        <h2>Важная информация</h2>
        <div class="info-cards">
            <div class="info-card">
                <h3>Сроки изготовления</h3>
                <p>Большинство изделий создаются вручную после заказа. Срок изготовления указан в описании товара и обычно составляет 3-14 дней.</p>
            </div>
            
            <div class="info-card">
                <h3>Отмена заказа</h3>
                <p>Заказ можно отменить, пока мастер не начал работу над изделием. После начала работы отмена возможна по согласованию.</p>
            </div>
            
            <div class="info-card">
                <h3>Возврат и обмен</h3>
                <p>Изделия ручной работы обмену и возврату не подлежат, кроме случаев брака или повреждения при доставке. Проверяйте товар при получении.</p>
            </div>
            
            <div class="info-card">
                <h3>Гарантия качества</h3>
                <p>Все мастера на нашей площадке проверены. Если возникли проблемы с товаром, мы поможем решить вопрос с мастером.</p>
            </div>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="delivery-cta">
        <h2>Остались вопросы?</h2>
        <p>Мы с удовольствием ответим на любые вопросы о доставке и оплате</p>
        <a href="/contacts" class="btn btn-primary btn-lg">Связаться с нами</a>
    </section>
</div>
