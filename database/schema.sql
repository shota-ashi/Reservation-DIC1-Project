-- ============================================================
--  HOTEL RESERVATION - Schéma de base de données (MySQL/MariaDB)
--  Projet DIC1 - Technologie Web (Backend PHP)
--
--  Usage :  C:\xampp\mysql\bin\mysql.exe -u root < database/schema.sql
--    ou  :  php database/init-db.php
-- ============================================================

DROP DATABASE IF EXISTS hotel_reservation;
CREATE DATABASE hotel_reservation
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE hotel_reservation;
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- ------------------------------------------------------------
-- Table : users
-- Rôles : 'client' (utilisateur connecté) | 'admin'
-- Nom et prénom stockés séparément.
-- ------------------------------------------------------------
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    last_name     VARCHAR(60)         NOT NULL,           -- Nom
    first_name    VARCHAR(60)         NOT NULL,           -- Prénom
    email         VARCHAR(190)        NOT NULL UNIQUE,
    password_hash VARCHAR(255)        NOT NULL,           -- password_hash() PHP (bcrypt)
    role          ENUM('client','admin') NOT NULL DEFAULT 'client',
    created_at    TIMESTAMP           NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : rooms
-- Types : simple | double | suite
-- base_price = prix par nuit HORS saison (multiplicateur 1.0)
-- amenities  = clés d'équipements séparées par des virgules
--              (traduites côté client : wifi, clim, tv, ...)
-- ------------------------------------------------------------
CREATE TABLE rooms (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10)   NOT NULL UNIQUE,
    name        VARCHAR(100)  NOT NULL,
    type        ENUM('simple','double','suite') NOT NULL,
    capacity    TINYINT UNSIGNED NOT NULL DEFAULT 1,      -- nombre de personnes
    base_price  DECIMAL(10,2) NOT NULL,                   -- prix / nuit (FCFA)
    description TEXT          NULL,
    amenities   VARCHAR(500)  NULL,
    image_url   VARCHAR(500)  NULL,                       -- image principale (cartes)
    is_active   BOOLEAN       NOT NULL DEFAULT TRUE,      -- soft delete côté admin
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_rooms_type (type),
    INDEX idx_rooms_capacity (capacity),
    INDEX idx_rooms_price (base_price)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : room_images
-- Galerie photo de chaque chambre (carousel de la page détails).
-- ------------------------------------------------------------
CREATE TABLE room_images (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    room_id  INT UNSIGNED NOT NULL,
    url      VARCHAR(500) NOT NULL,
    position TINYINT UNSIGNED NOT NULL DEFAULT 0,         -- ordre d'affichage
    CONSTRAINT fk_images_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    INDEX idx_images_room (room_id, position)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : seasons_pricing
-- Multiplicateur appliqué au prix de base pour chaque nuit
-- comprise dans [start_date, end_date].
-- Ex : haute saison = 1.50 (+50%), basse saison = 0.80 (-20%)
-- Une nuit hors de toute saison => multiplicateur 1.00
-- ------------------------------------------------------------
CREATE TABLE seasons_pricing (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    start_date DATE          NOT NULL,
    end_date   DATE          NOT NULL,
    multiplier DECIMAL(4,2)  NOT NULL DEFAULT 1.00,
    created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_season_dates CHECK (end_date >= start_date),
    CONSTRAINT chk_multiplier   CHECK (multiplier > 0),
    INDEX idx_seasons_dates (start_date, end_date)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : bookings
-- check_out exclusif : une réservation [10, 12) occupe les
-- nuits du 10 et du 11. Chevauchement si :
--   existing.check_in < new.check_out AND existing.check_out > new.check_in
-- total_price calculé côté serveur (prorata saisonnier).
-- ------------------------------------------------------------
CREATE TABLE bookings (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED  NOT NULL,
    room_id     INT UNSIGNED  NOT NULL,
    check_in    DATE          NOT NULL,
    check_out   DATE          NOT NULL,
    guests      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    status      ENUM('confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    CONSTRAINT chk_booking_dates CHECK (check_out > check_in),
    INDEX idx_bookings_room_dates (room_id, check_in, check_out),
    INDEX idx_bookings_user (user_id)
) ENGINE=InnoDB;

-- ============================================================
--  DONNÉES DE TEST (SEED)
-- ============================================================

-- Mots de passe (hachés avec password_hash PHP, bcrypt) :
--   admin@hotel.sn   -> Admin@123
--   client@test.sn   -> Client@123
INSERT INTO users (last_name, first_name, email, password_hash, role) VALUES
('Diop', 'Ben', 'admin@hotel.sn', '$2y$10$VR.Fq.CPoB3WbsZWqjR3tOdBQ83TCQBdsDeijsJWjuWKvcYkhi3Pu', 'admin'),
('Faye',   'Cécile', 'client@test.sn', '$2y$10$GD/v5bdVZwneeZ07cZQVI.4HXsx0ZV//UTRXgXnhdu7TWH5mxutHi', 'client');

INSERT INTO rooms (room_number, name, type, capacity, base_price, description, amenities, image_url) VALUES
('101', 'Chambre Simple Vue Jardin',  'simple', 1, 25000.00,
 'Chambre cosy avec lit simple, bureau et vue sur le jardin. Wifi et climatisation.',
 'wifi,clim,bureau,coffre',
 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800'),
('102', 'Chambre Simple Standard',    'simple', 1, 20000.00,
 'Chambre simple fonctionnelle, idéale pour les voyageurs d''affaires.',
 'wifi,clim,tv',
 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800'),
('201', 'Chambre Double Confort',     'double', 2, 40000.00,
 'Lit double queen size, balcon privé, petit-déjeuner inclus.',
 'wifi,clim,tv,balcon,petitdej',
 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800'),
('202', 'Chambre Double Vue Mer',     'double', 3, 55000.00,
 'Grande chambre double avec vue imprenable sur l''océan et lit d''appoint.',
 'wifi,clim,tv,vuemer,minibar',
 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800'),
('301', 'Suite Junior',               'suite',  3, 75000.00,
 'Suite avec salon séparé, minibar et baignoire balnéo.',
 'wifi,clim,tv,minibar,salon,balneo',
 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800'),
('302', 'Suite Présidentielle',       'suite',  5, 150000.00,
 'Notre plus belle suite : 120m², terrasse panoramique, service majordome.',
 'wifi,clim,tv,minibar,salon,terrasse,majordome',
 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800');

-- Galerie photo (3 images par chambre pour le carousel)
INSERT INTO room_images (room_id, url, position) VALUES
(1, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200', 0),
(1, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200', 1),
(1, 'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?w=1200', 2),
(2, 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=1200', 0),
(2, 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=1200', 1),
(2, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1200', 2),
(3, 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1200', 0),
(3, 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1200', 1),
(3, 'https://images.unsplash.com/photo-1587985064135-0366536eab42?w=1200', 2),
(4, 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200', 0),
(4, 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=1200', 1),
(4, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200', 2),
(5, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200', 0),
(5, 'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=1200', 1),
(5, 'https://images.unsplash.com/photo-1601565415267-724db0e9fbdf?w=1200', 2),
(6, 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1200', 0),
(6, 'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=1200', 1),
(6, 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=1200', 2);

-- Saisons tarifaires (dates absolues, à renouveler chaque année par l'admin)
INSERT INTO seasons_pricing (name, start_date, end_date, multiplier) VALUES
('Haute saison été 2026',     '2026-06-15', '2026-09-15', 1.50),  -- +50%
('Fêtes de fin d''année 2026','2026-12-20', '2027-01-05', 1.75),  -- +75%
('Basse saison hiver 2026',   '2026-11-01', '2026-12-19', 0.80);  -- -20%

-- Une réservation d'exemple (chambre 201 occupée du 20 au 23 juillet 2026)
INSERT INTO bookings (user_id, room_id, check_in, check_out, guests, total_price, status) VALUES
(2, 3, '2026-07-20', '2026-07-23', 2, 180000.00, 'confirmed'); -- 3 nuits x 40000 x 1.5
