<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Книга отзывов — PIKMICOFFE</title>
    <link rel="stylesheet" href="adelko1.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>
    <?php
require_once 'db_config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $rating = (int)($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($name && $rating >= 1 && $rating <= 5 && $message) {
        try {
            $stmt = $pdo->prepare("INSERT INTO reviews (name, email, rating, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $rating, $message]);
            $message = 'Спасибо! Ваш отзыв отправлен на модерацию и появится после проверки.';
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Ошибка при отправке отзыва. Попробуйте позже.';
            $messageType = 'error';
        }
    } else {
        $message = 'Пожалуйста, заполните все обязательные поля и выберите оценку.';
        $messageType = 'error';
    }
}

$reviews = [];
try {
    $stmt = $pdo->query("SELECT * FROM reviews WHERE is_approved = TRUE ORDER BY created_at DESC");
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $reviews = [];
}
?>

    <section class="page-header">
        <div class="container">
            <h1>Книга отзывов</h1>
            <p>Отзывы наших гостей</p>
        </div>
    </section>

    <section class="reviews-section container">
        <h2 class="section-title">Отзывы гостей</h2>
        <?php if (empty($reviews)): ?>
            <p class="no-reviews">Отзывов пока нет. Будьте первым!</p>
        <?php else: ?>
        <div class="reviews-grid">
            <?php foreach ($reviews as $review): ?>
            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar"><?php echo mb_substr(htmlspecialchars($review['name']), 0, 1); ?></div>
                    <div class="review-info">
                        <h3><?php echo htmlspecialchars($review['name']); ?></h3>
                        <span class="review-date"><?php echo date('d m Y', strtotime($review['created_at'])); ?></span>
                    </div>
                </div>
                <div class="review-rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <span class="star <?php echo $i <= $review['rating'] ? 'filled' : ''; ?>"></span>
                    <?php endfor; ?>
                </div>
                <p class="review-text"><?php echo htmlspecialchars($review['message']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <section class="add-review-section">
        <div class="container">
            <h2 class="section-title">Оставить свой отзыв</h2>
            <p class="add-review-desc">Поделитесь впечатлениями о нашей кофейне</p>
            <form class="review-form" method="POST" action="">
                <?php if ($message): ?>
                    <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
                <?php endif; ?>
                <div class="form-row">
                    <input type="text" name="name" placeholder="Ваше имя" required>
                    <input type="email" name="email" placeholder="Email (необязательно)">
                </div>
                <div class="rating-select">
                    <span>Оценка:</span>
                    <div class="stars-input">
                        <input type="radio" name="rating" value="5" id="star5" required><label for="star5"></label>
                        <input type="radio" name="rating" value="4" id="star4"><label for="star4"></label>
                        <input type="radio" name="rating" value="3" id="star3"><label for="star3"></label>
                        <input type="radio" name="rating" value="2" id="star2"><label for="star2"></label>
                        <input type="radio" name="rating" value="1" id="star1"><label for="star1"></label>
                    </div>
                </div>
                <textarea name="message" placeholder="Ваш отзыв" rows="5" required></textarea>
                <button type="submit" class="btn-main">Опубликовать отзыв</button>
            </form>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>