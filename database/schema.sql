-- Skema database untuk aplikasi pemesanan tiket pesawat (tiket-prd-only)
-- Kompatibel dengan MySQL 8.0+ dan MariaDB 10.6+

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS airports (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code CHAR(3) NOT NULL UNIQUE,
  city VARCHAR(100) NOT NULL,
  name VARCHAR(150) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS flights (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  flight_code VARCHAR(16) NOT NULL,
  airline VARCHAR(100) NOT NULL,
  origin_airport_id INT UNSIGNED NOT NULL,
  destination_airport_id INT UNSIGNED NOT NULL,
  flight_date_offset TINYINT UNSIGNED NOT NULL COMMENT 'Relatif dari hari ini: 14 atau 15 (13 sengaja kosong)',
  departure_time TIME NOT NULL,
  arrival_time TIME NOT NULL,
  duration_minutes SMALLINT UNSIGNED NOT NULL,
  transit_count TINYINT UNSIGNED NOT NULL DEFAULT 1,
  base_price INT UNSIGNED NOT NULL,
  service_fee INT UNSIGNED NOT NULL DEFAULT 47993,
  seat_class VARCHAR(40) NOT NULL DEFAULT 'Ekonomi',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_flight_slot (flight_code, flight_date_offset),
  KEY idx_flights_route_offset (origin_airport_id, destination_airport_id, flight_date_offset),
  CONSTRAINT fk_flights_origin FOREIGN KEY (origin_airport_id) REFERENCES airports (id) ON DELETE RESTRICT,
  CONSTRAINT fk_flights_destination FOREIGN KEY (destination_airport_id) REFERENCES airports (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS addons (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  description VARCHAR(255) NOT NULL,
  price INT UNSIGNED NOT NULL,
  price_unit VARCHAR(80) NOT NULL,
  terms_summary TEXT NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(32) NOT NULL UNIQUE,
  session_token VARCHAR(128) NOT NULL,
  flight_id INT UNSIGNED NOT NULL,
  flight_date DATE NOT NULL,
  status ENUM('draft', 'pending_payment', 'paid', 'failed', 'expired') NOT NULL DEFAULT 'draft',
  ticket_price INT UNSIGNED NOT NULL,
  service_fee INT UNSIGNED NOT NULL,
  addons_total INT UNSIGNED NOT NULL DEFAULT 0,
  total_amount INT UNSIGNED NOT NULL,
  last_change_note VARCHAR(255) NOT NULL DEFAULT 'Belum ada perubahan layanan tambahan',
  payment_expires_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_bookings_session (session_token, status),
  CONSTRAINT fk_bookings_flight FOREIGN KEY (flight_id) REFERENCES flights (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS passengers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id BIGINT UNSIGNED NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  passenger_type VARCHAR(40) NOT NULL DEFAULT 'Dewasa',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_passenger_booking (booking_id),
  CONSTRAINT fk_passengers_booking FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS booking_addons (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id BIGINT UNSIGNED NOT NULL,
  addon_id INT UNSIGNED NOT NULL,
  decision ENUM('yes', 'no') NOT NULL,
  unit_price INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_booking_addon (booking_id, addon_id),
  CONSTRAINT fk_ba_booking FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE,
  CONSTRAINT fk_ba_addon FOREIGN KEY (addon_id) REFERENCES addons (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id BIGINT UNSIGNED NOT NULL,
  method ENUM('Virtual Account', 'Dompet Digital', 'Kartu Kredit/Debit') NOT NULL,
  amount INT UNSIGNED NOT NULL,
  status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
  simulated_failure TINYINT(1) NOT NULL DEFAULT 0,
  paid_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_payments_booking (booking_id),
  CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
