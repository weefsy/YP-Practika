-- Database structure for PIKMICOFFE
CREATE DATABASE IF NOT EXISTS pikmicoffe CHARACTER SET utf8 COLLATE utf8_general_ci;
USE pikmicoffe;

-- Menu items table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image_url VARCHAR(255),
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Sample menu items
INSERT INTO menu_items (name, description, price, category, image_url, is_available) VALUES
('Эспрессо', 'Крепкий черный кофе', 120.00, 'Напитки', 'images/espresso.jpg', TRUE),
('Капучино', 'Кофе с молочной пенкой', 150.00, 'Напитки', 'images/cappuccino.jpg', TRUE),
('Латте', 'Кофе с большим количеством молока', 160.00, 'Напитки', 'images/latte.jpg', TRUE),
('Американо', 'Долгий эспрессо', 130.00, 'Напитки', 'images/americano.jpg', TRUE),
('Круассан', 'Слоеное изделие с маслом', 80.00, 'Выпечка', 'images/croissant.jpg', TRUE),
('Маффин', 'Пышный кекс с ягодами', 90.00, 'Выпечка', 'images/muffin.jpg', TRUE),
('Чизкейк', 'Нежный творожный десерт', 180.00, 'Десерты', 'images/cheesecake.jpg', TRUE),
('Тирамису', 'Кофейный десерт', 200.00, 'Десерты', 'images/tiramisu.jpg', TRUE);

-- Admin users table (for future admin panel)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Default admin user (password: admin123)
INSERT INTO admin_users (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@pikmicoffe.com');

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    message TEXT NOT NULL,
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Sample approved reviews
INSERT INTO reviews (name, email, rating, message, is_approved, created_at) VALUES
('Анна', 'anna@example.com', 5, 'Прекрасная кофейня! Очень уютная атмосфера, бариста делают потрясающий латте с красивым рисунком. Обязательно приду снова.', TRUE, '2026-03-15 14:30:00'),
('Сергей', 'sergey@example.com', 4, 'Хорошее место для работы. Wi-Fi стабильный, много розеток. Кофе отличный, круассаны свежие. Единственное - иногда многовато народу.', TRUE, '2026-03-12 10:15:00'),
('Мария', 'maria@example.com', 5, 'Заказывали торт на день рождения - просто бомба! Все гости были в восторге. Персонал очень внимательный и дружелюбный. Рекомендую!', TRUE, '2026-03-08 18:45:00'),
('Дмитрий', NULL, 5, 'Лучший кофе в районе! Пробовал разные сорта - все на высоте. Особенно понравился раф с ванилью. Цены тоже радуют.', TRUE, '2026-03-05 09:20:00'),
('Елена', 'elena@example.com', 4, 'Часто забегаю на завтрак. Авокадо-тост - объедение! Очень нравится интерьер, всё продумано и красиво. Единственное - хотелось бы больше веганских опций.', TRUE, '2026-02-28 07:50:00'),
('Игорь', NULL, 5, 'Отличное место для встреч с друзьями. Удобные диваны, приятная музыка, вкусный кофе. Персонал всегда улыбается и создаёт хорошее настроение!', TRUE, '2026-02-20 16:30:00');