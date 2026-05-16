<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../db_config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_item'])) {
        $stmt = $pdo->prepare("INSERT INTO menu_items (name, description, price, category, image_url, is_available) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['description'],
            $_POST['price'],
            $_POST['category'],
            $_POST['image_url'],
            isset($_POST['is_available']) ? 1 : 0
        ]);
        $message = 'Товар добавлен';
    } elseif (isset($_POST['delete_item'])) {
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$_POST['item_id']]);
        $message = 'Товар удален';
    } elseif (isset($_POST['toggle_item'])) {
        $stmt = $pdo->prepare("UPDATE menu_items SET is_available = NOT is_available WHERE id = ?");
        $stmt->execute([$_POST['item_id']]);
    } elseif (isset($_POST['approve_review'])) {
        $stmt = $pdo->prepare("UPDATE reviews SET is_approved = TRUE WHERE id = ?");
        $stmt->execute([$_POST['review_id']]);
        $message = 'Отзыв одобрен';
    } elseif (isset($_POST['delete_review'])) {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$_POST['review_id']]);
        $message = 'Отзыв удален';
    }
}

$stmt = $pdo->query("SELECT * FROM menu_items ORDER BY category, name");
$menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC");
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель — PIKMICOFFE</title>
    <link rel="stylesheet" href="../adelko1.css">
    <style>
        .admin-container { max-width: 1200px; margin: 20px auto; padding: 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .admin-header h1 { margin: 0; }
        .btn-logout { padding: 10px 20px; background: #c00; color: white; text-decoration: none; border-radius: 5px; }
        .message { padding: 10px; background: #d4edda; color: #155724; margin-bottom: 20px; border-radius: 5px; }
        .admin-panel { display: grid; grid-template-columns: 300px 1fr; gap: 30px; }
        .add-form { background: #f8f8f8; padding: 20px; border-radius: 5px; }
        .add-form h2 { margin-top: 0; }
        .add-form input, .add-form select, .add-form textarea { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .add-form button { width: 100%; padding: 10px; background: #2c1810; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .menu-list { background: #f8f8f8; padding: 20px; border-radius: 5px; }
        .menu-list table { width: 100%; border-collapse: collapse; }
        .menu-list th, .menu-list td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        .menu-list th { background: #2c1810; color: white; }
        .btn-edit { padding: 5px 10px; background: #007bff; color: white; border: none; border-radius: 3px; cursor: pointer; margin-right: 5px; }
        .btn-delete { padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer; }
        .status-available { color: green; }
        .status-unavailable { color: red; }
        .checkbox-label { display: flex; align-items: center; gap: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Админ-панель PIKMICOFFE</h1>
            <a href="login.php" class="btn-logout">Выйти (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</a>
        </div>
        
        <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div class="admin-panel">
            <div class="add-form">
                <h2>Добавить товар</h2>
                <form method="POST">
                    <input type="text" name="name" placeholder="Название" required>
                    <textarea name="description" placeholder="Описание" rows="3"></textarea>
                    <input type="number" name="price" placeholder="Цена" step="0.01" required>
                    <select name="category" required>
                        <option value="">Выберите категорию</option>
                        <option value="Кофе">Кофе</option>
                        <option value="Напитки">Напитки</option>
                        <option value="Выпечка">Выпечка</option>
                        <option value="Десерты">Десерты</option>
                        <option value="Завтраки">Завтраки</option>
                    </select>
                    <input type="text" name="image_url" placeholder="URL изображения (напр. images/coffee.jpg)">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_available" checked>
                        Доступен
                    </label>
                    <button type="submit" name="add_item">Добавить</button>
                </form>
            </div>
            
            <div class="menu-list">
                <h2>Список товаров</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Категория</th>
                            <th>Цена</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menu_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars($item['category']); ?></td>
                            <td><?php echo number_format($item['price'], 0, '.', ' '); ?> ₽</td>
                            <td class="<?php echo $item['is_available'] ? 'status-available' : 'status-unavailable'; ?>">
                                <?php echo $item['is_available'] ? 'Доступен' : 'Недоступен'; ?>
                            </td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="toggle_item" class="btn-edit"><?php echo $item['is_available'] ? 'Скрыть' : 'Показать'; ?></button>
                                </form>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Удалить товар?')">
                                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="delete_item" class="btn-delete">Удалить</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>