CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(120) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 phone VARCHAR(30),
 address TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 price DECIMAL(12,2) NOT NULL,
 duration_days INT NOT NULL DEFAULT 2,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_code VARCHAR(40) NOT NULL UNIQUE,
 customer_id INT NOT NULL,
 service_id INT NOT NULL,
 weight DECIMAL(8,2) NOT NULL,
 total_price DECIMAL(12,2) NOT NULL,
 status ENUM('Menunggu','Diproses','Siap Diambil','Selesai') NOT NULL DEFAULT 'Menunggu',
 payment_status ENUM('Belum Lunas','Lunas') NOT NULL DEFAULT 'Belum Lunas',
 notes TEXT,
 estimated_finish DATE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_orders_service FOREIGN KEY(service_id) REFERENCES services(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO services(name,price,duration_days)
SELECT 'Cuci Kering',7000,2 WHERE NOT EXISTS (SELECT 1 FROM services WHERE name='Cuci Kering');
INSERT INTO services(name,price,duration_days)
SELECT 'Cuci Setrika',9000,3 WHERE NOT EXISTS (SELECT 1 FROM services WHERE name='Cuci Setrika');
INSERT INTO services(name,price,duration_days)
SELECT 'Setrika Saja',5000,2 WHERE NOT EXISTS (SELECT 1 FROM services WHERE name='Setrika Saja');
