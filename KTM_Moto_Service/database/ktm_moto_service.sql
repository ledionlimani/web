CREATE DATABASE IF NOT EXISTS ktm_moto_service CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ktm_moto_service;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL UNIQUE,
 phone VARCHAR(40) DEFAULT NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','client') NOT NULL DEFAULT 'client',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 icon VARCHAR(80) NOT NULL DEFAULT 'bi-wrench-adjustable',
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 service_id INT NOT NULL,
 appointment_date DATE NOT NULL,
 appointment_time TIME NOT NULL,
 notes TEXT,
 status ENUM('pending','approved','completed','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_appointment_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_appointment_service FOREIGN KEY(service_id) REFERENCES services(id)
);

INSERT INTO services(name,description,price,icon) VALUES
('Servis periodik','Ndërrimi i vajit, filtrave dhe kontrolli bazë i motoçikletës.',35.00,'bi-tools'),
('Diagnostikim','Kontroll i sistemit dhe identifikim i problemeve teknike.',25.00,'bi-cpu'),
('Frena dhe goma','Kontroll dhe mirëmbajtje e sistemit të frenimit dhe gomave.',30.00,'bi-disc'),
('Kontroll para sezonit','Kontroll i përgjithshëm për përgatitjen e motorit për sezon.',40.00,'bi-shield-check'),
('Transmisioni','Kontroll dhe mirëmbajtje e zinxhirit dhe transmisionit.',20.00,'bi-gear'),
('Riparime mekanike','Kontroll dhe riparime sipas nevojës së motoçikletës.',0.00,'bi-wrench-adjustable');

-- Krijo administratorin fillestar përmes setup_admin.php dhe pastaj fshije atë file.
