CREATE DATABASE IF NOT EXISTS belibeli_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE belibeli_db;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS website_reviews, complaints, notifications, messages, store_promos, reviews, shipments, payments, order_items, orders, wishlist_items, wishlists, cart_items, addresses, product_images, products, categories, stores, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, role ENUM('admin','penjual','pembeli') NOT NULL DEFAULT 'pembeli',
 phone VARCHAR(25), address TEXT, avatar VARCHAR(255), is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE stores (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, name VARCHAR(120) NOT NULL,
 description TEXT, address VARCHAR(255), logo VARCHAR(255), banner VARCHAR(255),
 status ENUM('menunggu','aktif','ditolak','nonaktif') NOT NULL DEFAULT 'aktif',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE, description TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY, store_id INT NOT NULL, category_id INT NULL,
 name VARCHAR(150) NOT NULL, description TEXT, price DECIMAL(12,0) NOT NULL,
 stock INT NOT NULL DEFAULT 0, image VARCHAR(255), qris_image VARCHAR(255) NULL, is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(store_id) REFERENCES stores(id) ON DELETE CASCADE,
 FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
 INDEX idx_product_name(name), INDEX idx_product_category(category_id)
) ENGINE=InnoDB;
CREATE TABLE product_images (
 id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, image_path VARCHAR(255) NOT NULL,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE addresses (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, recipient_name VARCHAR(100) NOT NULL,
 phone VARCHAR(25), address TEXT NOT NULL, city VARCHAR(100), postal_code VARCHAR(12), is_default TINYINT(1) DEFAULT 0,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE cart_items (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, product_id INT NOT NULL, qty INT NOT NULL DEFAULT 1,
 UNIQUE KEY uq_cart(user_id,product_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE wishlists (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, product_id INT NOT NULL,
 UNIQUE KEY uq_wishlist(user_id,product_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(35) NOT NULL UNIQUE, buyer_id INT NOT NULL, store_id INT NOT NULL,
 total DECIMAL(12,0) NOT NULL, shipping_address TEXT NOT NULL,
 status ENUM('menunggu_pembayaran','menunggu_verifikasi','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
 tracking_no VARCHAR(80), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(buyer_id) REFERENCES users(id), FOREIGN KEY(store_id) REFERENCES stores(id)
) ENGINE=InnoDB;
CREATE TABLE order_items (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NULL,
 product_name VARCHAR(150) NOT NULL, price DECIMAL(12,0) NOT NULL, qty INT NOT NULL,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE payments (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL UNIQUE,
 method ENUM('transfer_bank','ewallet','qris','cod') NOT NULL, amount DECIMAL(12,0) NOT NULL,
 proof VARCHAR(255), status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
 paid_at DATETIME, FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE shipments (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL UNIQUE, courier VARCHAR(60),
 tracking_number VARCHAR(80), shipping_status VARCHAR(40) DEFAULT 'diproses',
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE reviews (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, product_id INT NOT NULL, order_item_id INT NOT NULL UNIQUE,
 rating TINYINT NOT NULL, comment TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,
 FOREIGN KEY(order_item_id) REFERENCES order_items(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE store_promos (
 id INT AUTO_INCREMENT PRIMARY KEY, store_id INT NOT NULL, promo_name VARCHAR(120) NOT NULL,
 discount DECIMAL(5,2) NOT NULL, start_date DATE NOT NULL, end_date DATE NOT NULL, is_active TINYINT(1) DEFAULT 1,
 FOREIGN KEY(store_id) REFERENCES stores(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE messages (
 id INT AUTO_INCREMENT PRIMARY KEY, sender_id INT NOT NULL, receiver_id INT NOT NULL, body TEXT NOT NULL,
 is_read TINYINT(1) NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_chat(sender_id,receiver_id),
 FOREIGN KEY(sender_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(receiver_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE notifications (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, title VARCHAR(120) NOT NULL,
 body VARCHAR(255), link VARCHAR(255), is_read TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE complaints (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, user_id INT NOT NULL,
 subject VARCHAR(150) NOT NULL, description TEXT NOT NULL,
 status ENUM('baru','diproses','selesai','ditolak') DEFAULT 'baru',
 admin_note TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE website_reviews (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, rating TINYINT NOT NULL,
 comment TEXT NOT NULL, status ENUM('menunggu','ditampilkan','disembunyikan') DEFAULT 'menunggu',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
INSERT INTO categories(name,description) VALUES
('Elektronik','Perangkat elektronik dan aksesoris'),('Fashion','Pakaian dan aksesoris'),
('Makanan & Minuman','Produk makanan dan minuman'),('Rumah Tangga','Perlengkapan rumah'),
('Kecantikan','Perawatan diri dan kecantikan'),('Olahraga','Perlengkapan olahraga'),('Lainnya','Produk lainnya');
