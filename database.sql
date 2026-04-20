CREATE DATABASE IF NOT EXISTS koskita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE koskita;

DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS due_periods;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    role ENUM('ADMIN', 'MEMBER') NOT NULL DEFAULT 'MEMBER',
    phone_number VARCHAR(30) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE due_periods (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    month INT NOT NULL,
    year INT NOT NULL,
    total_amount DECIMAL(15,2) NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('OPEN', 'CLOSED') NOT NULL DEFAULT 'OPEN',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_period (month, year)
) ENGINE=InnoDB;

CREATE TABLE transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    period_id INT UNSIGNED NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    proof_image VARCHAR(255) NOT NULL,
    status ENUM('PENDING', 'VERIFIED', 'REJECTED') NOT NULL DEFAULT 'PENDING',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_transactions_status (status),
    KEY idx_transactions_user (user_id),
    KEY idx_transactions_period (period_id),
    CONSTRAINT fk_transactions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_transactions_period FOREIGN KEY (period_id) REFERENCES due_periods(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE expenses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    proof_image VARCHAR(255) NOT NULL,
    recorded_by INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_expenses_recorded_by (recorded_by),
    CONSTRAINT fk_expenses_user FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (name, email, role, phone_number) VALUES
('Admin KosKita', 'admin@koskita.local', 'ADMIN', '081234567890'),
('Member Satu', 'member1@koskita.local', 'MEMBER', '081222233344'),
('Member Dua', 'member2@koskita.local', 'MEMBER', '081355566677');
('Java Maulana', 'javamaulana200@gmail.com', 'ADMIN', '081370592039')

INSERT INTO due_periods (month, year, total_amount, due_date, status) VALUES
(1, 2026, 750000.00, '2026-01-10', 'OPEN'),
(2, 2026, 750000.00, '2026-02-10', 'OPEN');

