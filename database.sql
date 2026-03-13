-- Membuat database untuk sistem antrian salon.
CREATE DATABASE IF NOT EXISTS salon_queue;
USE salon_queue;

-- Tabel admin untuk autentikasi login.
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel pelanggan.
CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel antrian harian.
CREATE TABLE IF NOT EXISTS queues (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  queue_number INT NOT NULL,
  queue_date DATE NOT NULL,
  status ENUM('waiting', 'called', 'served') DEFAULT 'waiting',
  called_at DATETIME NULL,
  served_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  UNIQUE KEY unique_daily_queue (queue_date, queue_number)
);

-- Tabel riwayat pelayanan.
CREATE TABLE IF NOT EXISTS service_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  queue_id INT NOT NULL UNIQUE,
  customer_id INT NOT NULL,
  queue_number INT NOT NULL,
  service_date DATE NOT NULL,
  called_at DATETIME NULL,
  served_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (queue_id) REFERENCES queues(id) ON DELETE CASCADE,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

-- Akun admin default (username: admin, password: admin123).
INSERT INTO admins (full_name, username, password)
VALUES ('Administrator', 'admin', '$2y$12$6jBAtxpV.FvxaeJBJOj32ujx8ZMOug5sJHJTZ2PNe7HycQMdLT0ae')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);
