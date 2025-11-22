-- ----------------------------------------
-- BAGIAN 1: SETUP DATABASE
-- ----------------------------------------
DROP DATABASE IF EXISTS q_lite_pro_db;
CREATE DATABASE q_lite_pro_db;
USE q_lite_pro_db;

-- ----------------------------------------
-- BAGIAN 2: CREATE TABLES
-- ----------------------------------------

-- 1. Tabel Pengguna (users)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('ADMIN', 'OPERATOR') NOT NULL DEFAULT 'OPERATOR',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Loket/Layanan (counters)
CREATE TABLE counters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    prefix VARCHAR(5) UNIQUE NOT NULL,
    description TEXT,
    last_called_number INT NOT NULL DEFAULT 0,
    last_issued_number INT NOT NULL DEFAULT 0,
    current_status ENUM('SERVING', 'IDLE', 'BREAK') NOT NULL DEFAULT 'IDLE' 
);

-- 3. Tabel Prioritas (priorities)
CREATE TABLE priorities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    level INT UNIQUE NOT NULL, -- 1 is highest
    color_code VARCHAR(10)
);

-- 4. Tabel Penugasan Operator (operator_assignments)
CREATE TABLE operator_assignments (
    operator_id INT UNIQUE NOT NULL,
    counter_id INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (operator_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (counter_id) REFERENCES counters(id) ON DELETE RESTRICT
);

-- 5. Tabel Antrean Utama (queue_entries)
CREATE TABLE queue_entries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    counter_id INT NOT NULL,
    queue_number_full VARCHAR(20) UNIQUE NOT NULL,
    number_sequence INT NOT NULL,
    priority_id INT NOT NULL,
    issue_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    call_time TIMESTAMP NULL,
    service_start_time TIMESTAMP NULL,
    service_end_time TIMESTAMP NULL,
    status ENUM('WAITING', 'CALLED', 'SERVING', 'HOLD', 'DONE', 'SKIPPED') NOT NULL DEFAULT 'WAITING',
    FOREIGN KEY (counter_id) REFERENCES counters(id) ON DELETE RESTRICT,
    FOREIGN KEY (priority_id) REFERENCES priorities(id) ON DELETE RESTRICT
);

-- 6. Tabel Panggilan Publik (public_call_status)
-- Used for Long Polling to check if there's an update
CREATE TABLE public_call_status (
    id INT PRIMARY KEY AUTO_INCREMENT,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    trigger_event VARCHAR(50) NULL
);

-- Initialize public_call_status
INSERT INTO public_call_status (id, trigger_event) VALUES (1, 'INIT');

-- 7. Tabel Log Panggilan (call_logs)
CREATE TABLE call_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    queue_entry_id INT NOT NULL,
    operator_id INT NOT NULL,
    action_type ENUM('CALL', 'RECALL', 'HOLD', 'RESUME', 'TRANSFER', 'SKIP', 'DONE') NOT NULL,
    action_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (queue_entry_id) REFERENCES queue_entries(id) ON DELETE RESTRICT,
    FOREIGN KEY (operator_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- ----------------------------------------
-- BAGIAN 3: INSERT SAMPLE DATA
-- ----------------------------------------

-- PRIORITIES
INSERT INTO priorities (id, name, level, color_code) VALUES
(1, 'VIP', 1, '#FFD700'),     -- Gold
(2, 'Prioritas', 2, '#FF4500'), -- Orange Red
(3, 'Reguler', 3, '#28A745');   -- Green

-- USERS
-- Password: password123
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@qlite.com', '$2y$10$wT2B.0rF6g5pP2f2t7g7u.q8wM6yB4d9n.L0k.V0q0u0s5xX6c1a1', 'Super Admin', 'ADMIN'),
('op1', 'op1@qlite.com', '$2y$10$wT2B.0rF6g5pP2f2t7g7u.q8wM6yB4d9n.L0k.V0q0u0s5xX6c1a1', 'Operator 1', 'OPERATOR'),
('op2', 'op2@qlite.com', '$2y$10$wT2B.0rF6g5pP2f2t7g7u.q8wM6yB4d9n.L0k.V0q0u0s5xX6c1a1', 'Operator 2', 'OPERATOR');

-- COUNTERS
INSERT INTO counters (id, name, prefix, current_status) VALUES
(1, 'Customer Service', 'A', 'IDLE'),
(2, 'Teller 1', 'B', 'IDLE'),
(3, 'Teller 2', 'C', 'IDLE');

-- ASSIGNMENTS
INSERT INTO operator_assignments (operator_id, counter_id) VALUES
(2, 1), -- Operator 1 -> CS
(3, 2); -- Operator 2 -> Teller 1
