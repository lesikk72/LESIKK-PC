SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price INT UNSIGNED NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    supplier VARCHAR(120) NOT NULL DEFAULT '',
    image VARCHAR(50) NOT NULL DEFAULT 'product01.webp',
    description VARCHAR(500) NOT NULL DEFAULT '',
    active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    CONSTRAINT fk_order_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
    customer_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL DEFAULT '',
    address VARCHAR(255) NOT NULL,
    total INT UNSIGNED NOT NULL,
    status ENUM('new','done','cancelled') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NULL,
    product_name VARCHAR(150) NOT NULL,
    price INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    CONSTRAINT fk_item_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_item_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Добавляем только если таблица ещё пустая, чтобы повторный импорт не дублировал товары.
INSERT INTO products (id,name,category,price,stock,supplier,image,description,active) VALUES
(1,'Игровой компьютер Lesikk Core G5','Компьютеры',109990,8,'Lesikk Systems','product01.webp','Шестиядерный процессор, видеокарта 8 ГБ, 32 ГБ памяти и SSD 1 ТБ.',1),
(2,'Офисный компьютер Lesikk Desk D3','Компьютеры',48990,14,'Lesikk Systems','product02.webp','Компактный компьютер со встроенной графикой, 16 ГБ памяти и SSD 512 ГБ.',1),
(3,'Монитор Lesikk View 27Q','Мониторы',24990,18,'View Grid','product03.webp','27 дюймов, IPS, разрешение 2560×1440 и частота 165 Гц.',1),
(4,'Механическая клавиатура Lesikk Key TKL','Периферия',6990,35,'Key Signal','product04.webp','Компактная раскладка без цифрового блока, линейные переключатели, USB-C.',1),
(5,'Игровая мышь Lesikk Pulse M2','Периферия',3490,28,'Key Signal','product05.webp','Проводная мышь весом 62 г, оптический сенсор и две боковые кнопки.',1),
(6,'Гарнитура Lesikk Voice H5','Периферия',7490,16,'Sound Circuit','product06.webp','Закрытые наушники, мягкие амбушюры и съёмный микрофон.',1),
(7,'USB-микрофон Lesikk Cast M1','Периферия',8990,9,'Sound Circuit','product07.webp','Направленный настольный микрофон с подставкой и кнопкой отключения звука.',1),
(8,'Видеокарта Lesikk Graphics G8','Комплектующие',49990,7,'Lesikk Components','product08.webp','8 ГБ видеопамяти, три вентилятора, выходы HDMI и DisplayPort.',1),
(9,'Ноутбук Lesikk Air 15','Ноутбуки',72990,11,'Lesikk Systems','product09.webp','Экран 15,6 дюйма, 16 ГБ памяти, SSD 512 ГБ и зарядка USB-C.',1),
(10,'SSD Lesikk Flash NVMe 1 ТБ','Комплектующие',7290,23,'Lesikk Components','product10.webp','Накопитель формата M.2 2280 с интерфейсом PCIe 4.0.',1),
(11,'Память Lesikk Memory DDR5 32 ГБ','Комплектующие',10990,19,'Lesikk Components','product11.webp','Два модуля по 16 ГБ, DDR5-5600, низкопрофильные радиаторы.',1),
(12,'Коврик Lesikk Glide XL','Аксессуары',1590,43,'Key Signal','product12.webp','Тканевая поверхность 900×400 мм, резиновое основание и прошитый край.',1)
ON DUPLICATE KEY UPDATE id=id;

CREATE TABLE IF NOT EXISTS pages (
 slug VARCHAR(30) NOT NULL PRIMARY KEY,
 title VARCHAR(120) NOT NULL,
 description VARCHAR(220) NOT NULL,
 body TEXT NOT NULL,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO pages (slug,title,description,body) VALUES (
 'about','О магазине','Что есть в lesikk pc и как работает учебный интернет-магазин.',
 'lesikk pc — учебный магазин компьютеров и периферии. В каталоге есть системные блоки, ноутбуки, мониторы, комплектующие и техника для рабочего места.\n\nТовары можно искать по названию, отбирать по категориям и сортировать по цене. В карточках отображаются остатки из базы данных.\n\nКорзина сохраняется в браузере. После входа оформленный заказ появляется в личном кабинете. Учебные заказы не оплачиваются и не доставляются: используйте вымышленные контакты.'
) ON DUPLICATE KEY UPDATE slug=slug;
CREATE TABLE IF NOT EXISTS page_views (
 day DATE NOT NULL,
 page VARCHAR(30) NOT NULL,
 views INT UNSIGNED NOT NULL DEFAULT 0,
 PRIMARY KEY(day,page)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
