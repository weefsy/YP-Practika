<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поддержка — PIKMICOFFE</title>
    <link rel="stylesheet" href="adelko1.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Поддержка</h1>
            <p>Мы всегда готовы помочь</p>
        </div>
    </section>

    <section class="support-section container">
        <div class="support-content">
            <h2 class="section-title">Связаться с нами</h2>
            <p>Если у вас есть вопросы, предложения или пожелания, мы будем рады услышать вас.</p>
            
            <div class="support-methods">
                <div class="support-card">
                    <div class="support-icon phone-icon"></div>
                    <h3>Телефон</h3>
                    <p>+7 (999) 123-45-67</p>
                    <p class="support-time">Ежедневно 08:00 - 22:00</p>
                </div>
                <div class="support-card">
                    <div class="support-icon email-icon"></div>
                    <h3>Email</h3>
                    <p>support@pikmicoffe.ru</p>
                    <p class="support-time">Ответим в течение 2 часов</p>
                </div>
                <div class="support-card">
                    <div class="support-icon chat-icon"></div>
                    <h3>Онлайн-чат</h3>
                    <p>Напишите нам</p>
                    <p class="support-time">Круглосуточно</p>
                </div>
            </div>
        </div>
    </section>

    <section class="faq-section container">
        <h2 class="section-title">Частые вопросы</h2>
        <div class="faq-list">
            <div class="faq-item">
                <h3>Как забронировать столик?</h3>
                <p>Вы можете забронировать столик через форму на странице Контакты или позвонив нам по телефону.</p>
            </div>
            <div class="faq-item">
                <h3>Можно ли заказать кофе с собой?</h3>
                <p>Да, мы предоставляем услугу самовыноса. Оформите заказ по телефону или лично в кофейне.</p>
            </div>
            <div class="faq-item">
                <h3>Есть ли Wi-Fi для гостей?</h3>
                <p>Да, в нашей кофейне бесплатный Wi-Fi для всех посетителей.</p>
            </div>
            <div class="faq-item">
                <h3>Можно ли заказать торт на праздник?</h3>
                <p>Да, мы принимаем заказы на индивидуальные торты и десерты. Свяжитесь с нами за 3 дня до мероприятия.</p>
            </div>
            <div class="faq-item">
                <h3>Есть ли парковка?</h3>
                <p>Рядом с к��фейней есть бесплатная парковка на 10 мест.</p>
            </div>
        </div>
    </section>

    <section class="feedback-section">
        <div class="container">
            <h2 class="section-title">Оставить отзыв</h2>
            <form class="feedback-form">
                <input type="text" placeholder="Ваше имя" required>
                <input type="email" placeholder="Email (необязательно)">
                <textarea placeholder="Ваш отзыв или предложение" rows="5" required></textarea>
                <button type="submit" class="btn-main">Отправить</button>
            </form>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>