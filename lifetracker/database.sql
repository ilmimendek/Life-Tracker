CREATE DATABASE IF NOT EXISTS life_tracker
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE life_tracker;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS app_data (
    user_id BIGINT UNSIGNED NOT NULL,
    store_name VARCHAR(80) NOT NULL,
    data JSON NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, store_name),
    CONSTRAINT app_data_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO users (name, email, password_hash) VALUES
    ('Ilmi', 'ilmi@example.com', '$2y$10$8/u6WcUrAqSCPOeMGjrKI.RU3MKFLMmrgu2NOCYzit9T1sRkUq23O'),
    ('Fuad', 'fuad@example.com', '$2y$10$8/u6WcUrAqSCPOeMGjrKI.RU3MKFLMmrgu2NOCYzit9T1sRkUq23O'),
    ('Andi', 'andi@example.com', '$2y$10$8/u6WcUrAqSCPOeMGjrKI.RU3MKFLMmrgu2NOCYzit9T1sRkUq23O');

UPDATE users
SET password_hash = '$2y$10$8/u6WcUrAqSCPOeMGjrKI.RU3MKFLMmrgu2NOCYzit9T1sRkUq23O'
WHERE email IN ('ilmi@example.com', 'fuad@example.com', 'andi@example.com')
  AND password_hash = '$2a$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy';
