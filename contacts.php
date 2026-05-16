<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — PIKMICOFFE</title>
    <link rel="stylesheet" href="adelko1.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Контакты</h1>
            <p>Свяжитесь с нами или забронируйте столик</p>
        </div>
    </section>

    <section class="contacts-info container">
        <div class="contacts-grid">
            <div class="contact-card">
                <div class="contact-icon">
                    <span class="icon-inner location-icon"></span>
                </div>
                <h3>Адрес</h3>
                <p>ул. Караная Муратова, д. 2</p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <span class="icon-inner phone-icon"></span>
                </div>
                <h3>Телефон</h3>
                <p>+7 (999) 123-45-67</p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <span class="icon-inner email-icon"></span>
                </div>
                <h3>Email</h3>
                <p>info@pikmicoffe.ru</p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <span class="icon-inner clock-icon"></span>
                </div>
                <h3>Время работы</h3>
                <p>Ежедневно 08:00 - 22:00</p>
            </div>
        </div>
    </section>

    <section class="contacts-map container">
        <h2 class="section-title">Как нас найти</h2>
        <div class="map-placeholder">
            <p class="address-text">ул. Караная Муратова, д. 2</p>
            <p class="address-note">Мы находимся в 5 минутах ходьбы от остановки "Караная Муратова"</p>
        </div>
    </section>

    <section class="booking-section">
        <div class="container">
            <h2 class="section-title">Забронировать столик</h2>
            <form class="booking-form">
                <div class="form-row">
                    <input type="text" placeholder="Ваше имя" required>
                    <input type="tel" placeholder="Номер телефона" required>
                </div>
                <div class="form-row">
                    <input type="date" required>
                    <input type="time" required>
                    <input type="number" placeholder="Количество гостей" min="1" max="10" required>
                </div>
                <textarea placeholder="Пожелания (необязательно)" rows="4"></textarea>
                <button type="submit" class="btn-main">Забронировать</button>
            </form>
        </div>
    </section>

    <section class="contacts-social container">
        <h2 class="section-title">Мы в социальных сетях</h2>
        <div class="social-cards">
            <a href="#" class="social-card">
                <span>VK</span>
                <p>Группа ВКонтакте</p>
            </a>
            <a href="#" class="social-card">
                <span>Telegram</span>
                <p>Новости и акции</p>
            </a>
            <a href="#" class="social-card">
                <span>Instagram</span>
                <p>@pikmicoffe</p>
            </a>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>