<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас — PIKMICOFFE</title>
    <link rel="stylesheet" href="adelko1.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <section class="about-hero">
        <div class="about-hero-bg"></div>
        <div class="container">
            <div class="about-hero-content">
                <span class="about-tag">Добро пожаловать</span>
                <h1>PIKMICOFFEE</h1>
                <p class="about-hero-desc">Мы создаем не просто кофе — мы создаем атмосферу уюта, тепла и настоящего искусства в каждой чашке.</p>
                <div class="about-hero-stats">
                    <div class="stat-item">
                        <span class="stat-num">5+</span>
                        <span class="stat-label">лет опыта</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-num">50K+</span>
                        <span class="stat-label">довольных гостей</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-num">15</span>
                        <span class="stat-label">сортов кофе</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="about-values">
        <div class="container">
            <h2 class="section-title">Наши ценности</h2>
            <p class="values-desc">То, что делает нас особенными</p>
            <div class="values-text-content">
                <p>В PIKMICOFFEE мы верим, что настоящий кофе — это не просто напиток, а целое искусство. Каждая чашка готовится с любовью и вниманием к деталям. Мы выбираем только лучшие зёрна, обжаренные по уникальной технологии, которая сохраняет их насыщенный аромат и богатый вкус.</p>
                <p>Наша кофейня — это место, где время замедляется, а каждый момент становится особенным. Тёплая атмосфера, мягкий свет и аромат свежесваренного кофе создают идеальную обстановку для работы, встреч с друзьями или уединённого отдыха с книгой.</p>
                <p>Мы заботимся о каждом госте, как о члене нашей семьи. Наши бариста всегда готовы порекомендовать напиток под ваше настроение, а кондитеры ежедневно создают свежие десерты, которые идеально дополняют кофе.</p>
            </div>
            <div class="values-grid">
                <div class="value-item">
                    <div class="value-icon quality-icon"></div>
                    <h3>Качество</h3>
                    <p>Используем только лучшие зёрна и свежие продукты</p>
                </div>
                <div class="value-item">
                    <div class="value-icon heart-icon"></div>
                    <h3>Гостеприимство</h3>
                    <p>Каждый гость — важная часть нашей семьи</p>
                </div>
                <div class="value-item">
                    <div class="value-icon eco-icon"></div>
                    <h3>Экология</h3>
                    <p>Заботимся о природе: эко-упаковка и переработка</p>
                </div>
                <div class="value-item">
                    <div class="value-icon art-icon"></div>
                    <h3>Творчество</h3>
                    <p>Постоянно экспериментируем с новыми вкусами</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-features">
        <div class="container">
            <div class="features-row">
                <div class="feature-box">
                    <div class="feature-icon feature-coffee"></div>
                    <h3>Свежий помол</h3>
                    <p>Зерна класса Specialty от проверенных фермеров</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon feature-bakery"></div>
                    <h3>Своя пекарня</h3>
                    <p>Авторские круассаны и десерты каждый день</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon feature-interior"></div>
                    <h3>Уютный интерьер</h3>
                    <p>Идеальное место для работы и отдыха</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-team">
        <div class="container">
            <h2 class="section-title">Наша команда</h2>
            <p class="team-desc">Люди, которые делают ваш кофе особенным</p>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-card-image">
                        <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=400" alt="Александр">
                    </div>
                    <div class="team-card-info">
                        <h3>Александр</h3>
                        <p>Главный бариста</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-card-image">
                        <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?w=400" alt="Мария">
                    </div>
                    <div class="team-card-info">
                        <h3>Мария</h3>
                        <p>Кондитер</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-card-image">
                        <img src="https://images.unsplash.com/photo-1552058544-f2b08422138a?w=400" alt="Дмитрий">
                    </div>
                    <div class="team-card-info">
                        <h3>Дмитрий</h3>
                        <p>Управляющий</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>