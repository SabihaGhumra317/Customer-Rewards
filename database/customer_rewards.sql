-- BoxRewards database: import in phpMyAdmin before launching the app.
CREATE DATABASE IF NOT EXISTS customer_rewards_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE customer_rewards_db;
CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(30) NOT NULL UNIQUE,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
 points INT UNSIGNED NOT NULL DEFAULT 0,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS products (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 sku VARCHAR(40) NOT NULL UNIQUE,
 name VARCHAR(150) NOT NULL,
 points INT UNSIGNED NOT NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS product_codes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 product_id BIGINT UNSIGNED NOT NULL,
 code_hash CHAR(64) NOT NULL UNIQUE,
 code_last4 CHAR(4) NOT NULL,
 status ENUM('unused','used') NOT NULL DEFAULT 'unused',
 claimed_by BIGINT UNSIGNED NULL,
 claimed_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_codes_product(product_id), INDEX idx_codes_claimed(claimed_by),
 FOREIGN KEY(product_id) REFERENCES products(id), FOREIGN KEY(claimed_by) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS rewards (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 description TEXT NULL,
 points_cost INT UNSIGNED NOT NULL,
 stock INT UNSIGNED NOT NULL DEFAULT 0,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reward_redemptions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 reward_id BIGINT UNSIGNED NOT NULL,
 points_spent INT UNSIGNED NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 reviewed_by BIGINT UNSIGNED NULL,
 reviewed_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_redemptions_user(user_id),
 FOREIGN KEY(user_id) REFERENCES users(id), FOREIGN KEY(reward_id) REFERENCES rewards(id), FOREIGN KEY(reviewed_by) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reward_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 points_change INT NOT NULL,
 type ENUM('earn','redeem','refund') NOT NULL,
 reference_id BIGINT UNSIGNED NOT NULL,
 description VARCHAR(200),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_transactions_user(user_id),
 FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS code_attempt_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 code_entered VARCHAR(80) NOT NULL,
 result ENUM('success','invalid','used','inactive') NOT NULL,
 ip_address VARCHAR(45) NOT NULL DEFAULT '',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_attempt_user_time(user_id,created_at),
 FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;
INSERT INTO products(sku,name,points) VALUES ('BOX100','Everyday Essentials Box',50),('BOX200','Premium Care Box',100),('BOX300','Family Value Pack',150) ON DUPLICATE KEY UPDATE sku=VALUES(sku);
INSERT INTO rewards(name,description,points_cost,stock) VALUES ('Discount Voucher','Request a voucher after admin approval',200,30),('Gift Hamper','Reward hamper subject to stock',500,10),('Shopping Coupon','Coupon delivered manually by factory admin',350,20);
-- No plaintext initial admin passwords or product codes are provided.
-- Generate codes from Admin > Generate Codes after setup.
