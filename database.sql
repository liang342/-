CREATE DATABASE IF NOT EXISTS personal_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE personal_site;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    excerpt VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    author_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 先在命令行执行：php -r "echo password_hash('你的强密码', PASSWORD_DEFAULT), PHP_EOL;"
-- 将生成结果替换下面的 <PASSWORD_HASH>
INSERT INTO users (username, password_hash)
VALUES ('admin', '<PASSWORD_HASH>');
