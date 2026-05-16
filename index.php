<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIKMICOFFE — Кофейня на Караная Муратова</title>
    <link rel="stylesheet" href="adelko1.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <section class="hero">
        <div class="hero-content">
            <h1>PIKMICOFFE: <br>Вкус, который вдохновляет</h1>
            <p>Лучшие сорта кофе, свежая выпечка и уютная атмосфера в самом сердце района.</p>
            <div class="hero-btns">
                <a href="menu.php" class="btn-main">Смотреть меню</a>
                <a href="contacts.php" class="btn-secondary">Забронировать стол</a>
            </div>
            <a href="about.php" class="hero-link">Узнать больше о нас →</a>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>

    <script>
        function spawnEmojis() {
            const emojis = ['🙄', '❤️', '🖕'];
            for (let i = 0; i < 20; i++) {
                setTimeout(() => {
                    const emoji = document.createElement('div');
                    emoji.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                    emoji.style.cssText = `
                        position: fixed;
                        left: ${Math.random() * 100}vw;
                        top: 100vh;
                        font-size: ${20 + Math.random() * 30}px;
                        pointer-events: none;
                        animation: fall ${2 + Math.random() * 2}s linear forwards;
                        z-index: 9999;
                        transform: rotate(${Math.random() * 360}deg);
                    `;
                    document.body.appendChild(emoji);
                    setTimeout(() => emoji.remove(), 4000);
                }, i * 100);
            }
        }
        function shakeSite() {
            document.body.classList.add('shake');
            setTimeout(() => document.body.classList.remove('shake'), 1500);
        }
        document.head.appendChild(document.createElement('style')).textContent = `
            @keyframes fall { to { top: -100px; } }
        `;
        const style = document.createElement('style');
        style.textContent = `
            .secret-btns { display: flex; gap: 10px; margin-top: 10px; justify-content: center; }
            .emoji-btn, .shake-btn {
                background: #ff69b4;
                border: none;
                padding: 10px 20px;
                font-size: 16px;
                font-weight: bold;
                color: white;
                cursor: pointer;
                border-radius: 20px;
                font-family: 'Montserrat', sans-serif;
                transition: transform 0.2s, background 0.2s;
            }
            .emoji-btn:hover, .shake-btn:hover {
                transform: scale(1.1);
                background: #ff1493;
            }
            @keyframes shake {
                0%, 100% { transform: rotate(0deg); }
                25% { transform: rotate(2deg); }
                75% { transform: rotate(-2deg); }
            }
            .shake { animation: shake 0.6s infinite; }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>