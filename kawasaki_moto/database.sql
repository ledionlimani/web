CREATE DATABASE IF NOT EXISTS kawasaki_moto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kawasaki_moto;

CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(40) NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','client','employee') NOT NULL DEFAULT 'client',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS motorcycles (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 category VARCHAR(60) NOT NULL DEFAULT 'Sport',
 model_year SMALLINT UNSIGNED NOT NULL,
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 engine_cc INT UNSIGNED NOT NULL DEFAULT 0,
 horsepower DECIMAL(6,1) NOT NULL DEFAULT 0,
 top_speed SMALLINT UNSIGNED NOT NULL DEFAULT 0,
 brakes VARCHAR(120) NOT NULL DEFAULT 'ABS',
 transmission VARCHAR(100) NOT NULL DEFAULT '6-speed',
 short_description VARCHAR(255) NULL,
 description TEXT NULL,
 image_url VARCHAR(500) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS employees (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL UNIQUE,
 position VARCHAR(120) NOT NULL,
 hire_date DATE NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_employee_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 motorcycle_id INT UNSIGNED NOT NULL,
 reservation_date DATE NOT NULL,
 note TEXT NULL,
 status ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_reservation_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_reservation_motorcycle FOREIGN KEY(motorcycle_id) REFERENCES motorcycles(id)
) ENGINE=InnoDB;

-- Demo administrator. Email: admin@kawasakimoto.test | Password: password
-- Change this password immediately after first login.
INSERT INTO users(name,email,phone,password,role)
SELECT 'System Administrator','admin@kawasakimoto.test','', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='admin@kawasakimoto.test');

INSERT INTO motorcycles(name,category,model_year,price,engine_cc,horsepower,top_speed,brakes,transmission,short_description,description,image_url) VALUES
('Ninja ZX-6R','Sport',2025,12990,636,124,250,'Dual radial-mount ABS','6-speed','Supersport i ndërtuar për precizion dhe performancë.','Ninja ZX-6R kombinon motorin me performancë të lartë, shasi të shkathët dhe teknologji moderne për përvojë sportive. Specifikat janë shembullore për projektin dhe duhen verifikuar me specifikimet zyrtare sipas tregut.','https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1100&q=85'),
('Ninja 650','Sport',2025,8290,649,67,200,'ABS','6-speed','Sport-touring i përshtatshëm për përdorim të përditshëm.','Ninja 650 ofron pozicion më praktik të vozitjes dhe performancë të balancuar. Specifikat e paraqitura janë për demonstrim dhe nuk përbëjnë ofertë zyrtare.','https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=1100&q=85'),
('Z900','Naked',2025,9990,948,125,240,'ABS','6-speed','Streetfighter me motor katërcilindërsh.','Z900 është model naked me karakter sportiv, dizajn agresiv dhe pajisje moderne. Specifikat janë shembullore për projektin dhe duhet të konfirmohen para shitjes.','https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=1100&q=85'),
('Versys 650','Adventure',2025,8990,649,67,190,'ABS','6-speed','Komoditet për udhëtime të gjata dhe aventura.','Versys 650 është projektuar për fleksibilitet në udhëtime, me ergonomi komode dhe karakter praktik. Specifikat janë shembullore.','https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1100&q=85'),
('Ninja H2','Sport',2025,34000,998,228,300,'Brembo ABS','6-speed','Teknologji supercharged dhe performancë premium.','Ninja H2 përfaqëson teknologjinë dhe performancën e nivelit të lartë. Shpejtësia dhe fuqia mund të ndryshojnë sipas versionit dhe tregut; verifiko të dhënat zyrtare.','https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=1100&q=85');
