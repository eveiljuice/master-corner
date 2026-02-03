<?php include BASE_PATH . '/src/Views/partials/breadcrumbs.php'; ?>

<div class="page-faq">
    <section class="page-hero">
        <h1>Вопросы и ответы</h1>
        <p>Ответы на часто задаваемые вопросы</p>
    </section>
    
    <div class="faq-content">
        <!-- For Buyers -->
        <section class="faq-section">
            <h2>Для покупателей</h2>
            
            <div class="faq-list">
                <details class="faq-item">
                    <summary class="faq-question">Как сделать заказ?</summary>
                    <div class="faq-answer">
                        <p>Чтобы сделать заказ:</p>
                        <ol>
                            <li>Выберите понравившееся изделие в каталоге</li>
                            <li>Нажмите "В корзину"</li>
                            <li>Перейдите в корзину и нажмите "Оформить заказ"</li>
                            <li>Укажите адрес доставки и контактные данные</li>
                            <li>Подтвердите заказ</li>
                        </ol>
                        <p>После оформления мастер получит уведомление и начнёт работу над вашим заказом.</p>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Как отследить заказ?</summary>
                    <div class="faq-answer">
                        <p>В разделе <a href="/orders">"Мои заказы"</a> вы можете видеть текущий статус каждого заказа:</p>
                        <ul>
                            <li><strong>Новый</strong> — заказ принят, ожидает обработки мастером</li>
                            <li><strong>В работе</strong> — мастер работает над изделием</li>
                            <li><strong>Отправлен</strong> — заказ передан в доставку</li>
                            <li><strong>Доставлен</strong> — вы получили заказ</li>
                        </ul>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Можно ли отменить заказ?</summary>
                    <div class="faq-answer">
                        <p>Да, вы можете отменить заказ, пока он имеет статус "Новый". Для этого:</p>
                        <ol>
                            <li>Перейдите в раздел "Мои заказы"</li>
                            <li>Откройте нужный заказ</li>
                            <li>Нажмите "Отменить заказ"</li>
                        </ol>
                        <p>Если мастер уже начал работу, отмена возможна только по согласованию.</p>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Как долго ждать изготовление?</summary>
                    <div class="faq-answer">
                        <p>Сроки зависят от типа изделия и загруженности мастера. Обычно:</p>
                        <ul>
                            <li>Простые изделия — 3-5 дней</li>
                            <li>Средней сложности — 7-10 дней</li>
                            <li>Сложные изделия — до 14 дней</li>
                        </ul>
                        <p>Точные сроки указаны в описании каждого товара.</p>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Как оставить отзыв?</summary>
                    <div class="faq-answer">
                        <p>После получения заказа (статус "Доставлен") вы можете оставить отзыв:</p>
                        <ol>
                            <li>Откройте страницу заказа в разделе "Мои заказы"</li>
                            <li>У каждого доставленного товара появится кнопка "Оставить отзыв"</li>
                            <li>Оцените товар от 1 до 5 звёзд и напишите комментарий</li>
                        </ol>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Можно ли заказать индивидуальное изделие?</summary>
                    <div class="faq-answer">
                        <p>Да, многие мастера принимают индивидуальные заказы. Свяжитесь с мастером через его профиль или напишите нам, и мы подберём исполнителя для вашей идеи.</p>
                    </div>
                </details>
            </div>
        </section>
        
        <!-- For Artisans -->
        <section class="faq-section">
            <h2>Для мастеров</h2>
            
            <div class="faq-list">
                <details class="faq-item">
                    <summary class="faq-question">Как стать мастером на площадке?</summary>
                    <div class="faq-answer">
                        <p>Присоединиться очень просто:</p>
                        <ol>
                            <li><a href="/register">Зарегистрируйтесь</a> на сайте, выбрав роль "Мастер"</li>
                            <li>Заполните профиль мастерской</li>
                            <li>Добавьте свои товары с фотографиями и описанием</li>
                            <li>Начните принимать заказы!</li>
                        </ol>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Какая комиссия площадки?</summary>
                    <div class="faq-answer">
                        <p>Мы не берём комиссию с продаж. Площадка бесплатна для мастеров. В будущем могут появиться платные услуги продвижения, но базовый функционал останется бесплатным.</p>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Как добавить товар?</summary>
                    <div class="faq-answer">
                        <p>В разделе <a href="/workshop">"Мастерская"</a>:</p>
                        <ol>
                            <li>Перейдите в раздел "Мои товары"</li>
                            <li>Нажмите "Добавить товар"</li>
                            <li>Заполните название, описание, цену</li>
                            <li>Загрузите фотографии (первая будет главной)</li>
                            <li>Укажите количество в наличии</li>
                            <li>Сохраните товар</li>
                        </ol>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Как обработать заказ?</summary>
                    <div class="faq-answer">
                        <p>Когда поступает заказ:</p>
                        <ol>
                            <li>Вы увидите его в разделе "Заказы" в мастерской</li>
                            <li>Измените статус на "В работе" когда начнёте</li>
                            <li>После отправки — статус "Отправлен"</li>
                            <li>Когда покупатель получит — "Доставлен"</li>
                        </ol>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Как получить оплату?</summary>
                    <div class="faq-answer">
                        <p>Оплата происходит напрямую от покупателя. Вы договариваетесь с покупателем о удобном способе: наличные при самовывозе, перевод на карту и т.д.</p>
                    </div>
                </details>
            </div>
        </section>
        
        <!-- General -->
        <section class="faq-section">
            <h2>Общие вопросы</h2>
            
            <div class="faq-list">
                <details class="faq-item">
                    <summary class="faq-question">Что такое "Уголок Мастера"?</summary>
                    <div class="faq-answer">
                        <p>"Уголок Мастера" — это маркетплейс изделий ручной работы. Мы объединяем талантливых мастеров и ценителей уникальных handmade-товаров.</p>
                        <p>У нас вы найдёте керамику, текстиль, украшения, изделия из дерева, кожи и многое другое — всё создано вручную с любовью.</p>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Как связаться с поддержкой?</summary>
                    <div class="faq-answer">
                        <p>Вы можете связаться с нами:</p>
                        <ul>
                            <li>Email: <a href="mailto:info@ugolok-mastera.ru">info@ugolok-mastera.ru</a></li>
                            <li>Telegram: <a href="https://t.me/ugolok_mastera">@ugolok_mastera</a></li>
                            <li>Через форму на странице <a href="/contacts">контактов</a></li>
                        </ul>
                    </div>
                </details>
                
                <details class="faq-item">
                    <summary class="faq-question">Безопасно ли покупать на площадке?</summary>
                    <div class="faq-answer">
                        <p>Да, мы заботимся о безопасности:</p>
                        <ul>
                            <li>Все мастера проходят проверку</li>
                            <li>Рейтинговая система отзывов помогает выбрать надёжного мастера</li>
                            <li>Мы помогаем решить споры между покупателями и мастерами</li>
                            <li>Личные данные защищены</li>
                        </ul>
                    </div>
                </details>
            </div>
        </section>
    </div>
    
    <!-- CTA -->
    <section class="faq-cta">
        <h2>Не нашли ответ?</h2>
        <p>Напишите нам, и мы обязательно поможем</p>
        <a href="/contacts" class="btn btn-primary btn-lg">Связаться с нами</a>
    </section>
</div>
