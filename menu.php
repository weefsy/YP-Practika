<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Меню — PIKMICOFFE</title>
    <link rel="stylesheet" href="adelko1.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Наше меню</h1>
            <p>Избранные блюда и напитки</p>
        </div>
    </section>

    <section class="menu-full-section">
        <div class="container">
            <?php
            require_once 'db_config.php';
            
            if ($pdo === null) {
            ?>
            <h2 class="section-title">Кофе</h2>
            <div class="menu-grid">
                <div class="menu-card">
                    <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="Эспрессо">
                    <div class="card-info">
                        <div class="price">150 ₽</div>
                        <h3>Эспрессо</h3>
                        <p>Крепкий и насыщенный классический кофе.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="Американо">
                    <div class="card-info">
                        <div class="price">180 ₽</div>
                        <h3>Американо</h3>
                        <p>Эспрессо с горячей водой, мягкий вкус.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="Капучино">
                    <div class="card-info">
                        <div class="price">250 ₽</div>
                        <h3>Капучино</h3>
                        <p>Классический вкус с густой молочной пенкой.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="Латте">
                    <div class="card-info">
                        <div class="price">280 ₽</div>
                        <h3>Латте</h3>
                        <p>Нежное сочетание кофе и молока с пенкой.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="Раф">
                    <div class="card-info">
                        <div class="price">320 ₽</div>
                        <h3>Раф-кофе</h3>
                        <p>С ванильным сиропом и взбитыми сливками.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="Матча">
                    <div class="card-info">
                        <div class="price">350 ₽</div>
                        <h3>Матча латте</h3>
                        <p>Японский чай с молоком.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="Мокко">
                    <div class="card-info">
                        <div class="price">320 ₽</div>
                        <h3>Мокко</h3>
                        <p>Шоколадный кофейный напиток.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="Флэт">
                    <div class="card-info">
                        <div class="price">280 ₽</div>
                        <h3>Флэт уайт</h3>
                        <p>Двойной эспрессо с молочной пенкой.</p>
                    </div>
                </div>
            </div>

            <h2 class="section-title">Лимонады и напитки</h2>
            <div class="menu-grid">
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=400" alt="Лимонад">
                    <div class="card-info">
                        <div class="price">250 ₽</div>
                        <h3>Лимонад</h3>
                        <p>Домашний лимонный лимонад.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=400" alt="Матча">
                    <div class="card-info">
                        <div class="price">280 ₽</div>
                        <h3>Матча</h3>
                        <p>Зелёный чай с молоком.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?w=400" alt="Какао">
                    <div class="card-info">
                        <div class="price">220 ₽</div>
                        <h3>Какао</h3>
                        <p>Горячий шоколад с молоком.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=400" alt="Милкшейк">
                    <div class="card-info">
                        <div class="price">350 ₽</div>
                        <h3>Милкшейк</h3>
                        <p>С мморожным на выбор.</p>
                    </div>
                </div>
            </div>

            <h2 class="section-title">Выпечка</h2>
            <div class="menu-grid">
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400" alt="Круассан">
                    <div class="card-info">
                        <div class="price">120 ₽</div>
                        <h3>Круассан</h3>
                        <p>Слоёное тесто с маслом, классический.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400" alt="Круассан">
                    <div class="card-info">
                        <div class="price">150 ₽</div>
                        <h3>Круассан с шоколадом</h3>
                        <p>С шоколадной начинкой.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1517433670267-08bbd4beadef?w=400" alt="Маффин">
                    <div class="card-info">
                        <div class="price">100 ₽</div>
                        <h3>Маффин</h3>
                        <p>Шоколадный или черничный.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=400" alt="Синнамон">
                    <div class="card-info">
                        <div class="price">130 ₽</div>
                        <h3>Cinnamon Roll</h3>
                        <p>С корицей и глазурью.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400" alt="Хлеб">
                    <div class="card-info">
                        <div class="price">80 ₽</div>
                        <h3>Бриошь</h3>
                        <p>Французская сдоба.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400" alt="Кекс">
                    <div class="card-info">
                        <div class="price">110 ₽</div>
                        <h3>Кекс</h3>
                        <p>С орехами и изюмом.</p>
                    </div>
                </div>
            </div>

            <h2 class="section-title">Десерты</h2>
            <div class="menu-grid">
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1524351199678-941a58a3df50?w=400" alt="Чизкейк">
                    <div class="card-info">
                        <div class="price">280 ₽</div>
                        <h3>Чизкейк</h3>
                        <p>Нью-Йорк классический.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1524351199678-941a58a3df50?w=400" alt="Чизкейк">
                    <div class="card-info">
                        <div class="price">300 ₽</div>
                        <h3>Чизкейк клубничный</h3>
                        <p>С клубничным топпингом.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400" alt="Тирамису">
                    <div class="card-info">
                        <div class="price">350 ₽</div>
                        <h3>Тирамису</h3>
                        <p>Итальянский кофейный десерт.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1464305795204-6f5bbfc7fb68?w=400" alt="Наполеон">
                    <div class="card-info">
                        <div class="price">280 ₽</div>
                        <h3>Наполеон</h3>
                        <p>Слоёный торт с кремом.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=400" alt="Торт">
                    <div class="card-info">
                        <div class="price">320 ₽</div>
                        <h3>Торт “Прага”</h3>
                        <p>Шоколадный торт.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1517433670267-08bbd4beadef?w=400" alt="Панчо">
                    <div class="card-info">
                        <div class="price">280 ₽</div>
                        <h3>Панчо</h3>
                        <p>Торт с орехами.</p>
                    </div>
                </div>
            </div>

            <h2 class="section-title">Завтраки</h2>
            <div class="menu-grid">
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?w=400" alt="Омлет">
                    <div class="card-info">
                        <div class="price">350 ₽</div>
                        <h3>Омлет</h3>
                        <p>С сыром и зеленью.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1541519227354-08fa5d50c44d?w=400" alt="Скрип">
                    <div class="card-info">
                        <div class="price">420 ₽</div>
                        <h3>Скримблз</h3>
                        <p>Яичница с тостом.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1525351484163-7529414344d8?w=400" alt="Сэндвич">
                    <div class="card-info">
                        <div class="price">380 ₽</div>
                        <h3>Сэндвич</h3>
                        <p>С курицей и овощами.</p>
                    </div>
                </div>
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400" alt="Каша">
                    <div class="card-info">
                        <div class="price">280 ₽</div>
                        <h3>Овсянка</h3>
                        <p>С ягодами и мёдом.</p>
                    </div>
                </div>
            </div>
            <?php
            } else {
                $stmt = $pdo->query("SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category, name");
                $menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (empty($menu_items)) {
                    echo '<p style="text-align:center; padding: 40px;">Меню пусто. Добавьте товары через админ-панель.</p>';
                } else {
                    $menu_by_category = [];
                    foreach ($menu_items as $item) {
                        $menu_by_category[$item['category']][] = $item;
                    }
                    
                    foreach ($menu_by_category as $category => $items):
                    ?>
                    <h2 class="section-title"><?php echo htmlspecialchars($category); ?></h2>
                    <div class="menu-grid">
                        <?php foreach ($items as $item): ?>
                        <div class="menu-card">
                            <?php if (!empty($item['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                            <img src="https://avatars.mds.yandex.net/get-sprav-products/5236693/2a0000018bf8e874a756c0b599f24322a84f/XXL" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php endif; ?>
                            <div class="card-info">
                                <div class="price"><?php echo number_format($item['price'], 0, '.', ' '); ?> ₽</div>
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <?php if (!empty($item['description'])): ?>
                                <p><?php echo htmlspecialchars($item['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach;
                }
            }
            ?>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>