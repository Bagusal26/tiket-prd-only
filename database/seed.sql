-- Data ilustrasi awal untuk aplikasi pemesanan tiket pesawat (bukan data resmi)

SET NAMES utf8mb4;

INSERT INTO airports (code, city, name) VALUES
  ('SUB', 'Surabaya', 'Bandar Udara Internasional Juanda'),
  ('DPS', 'Denpasar', 'Bandar Udara Internasional I Gusti Ngurah Rai')
ON DUPLICATE KEY UPDATE
  city = VALUES(city),
  name = VALUES(name);

-- Jadwal penerbangan untuk +14 dan +15 hari (tanggal +13 sengaja tidak diisi)
INSERT INTO flights (
  flight_code,
  airline,
  origin_airport_id,
  destination_airport_id,
  flight_date_offset,
  departure_time,
  arrival_time,
  duration_minutes,
  transit_count,
  base_price,
  service_fee,
  seat_class
)
SELECT
  f.flight_code,
  f.airline,
  orig.id,
  dest.id,
  f.flight_date_offset,
  f.departure_time,
  f.arrival_time,
  f.duration_minutes,
  f.transit_count,
  f.base_price,
  47993,
  'Ekonomi'
FROM (
  SELECT 'JT-920' AS flight_code, 'Lion Air' AS airline, 14 AS flight_date_offset, '09:05:00' AS departure_time, '12:45:00' AS arrival_time, 160 AS duration_minutes, 1 AS transit_count, 2035215 AS base_price
  UNION ALL SELECT 'IU-712', 'Super Air Jet', 14, '07:00:00', '10:35:00', 155, 1, 2240280
  UNION ALL SELECT 'ID-638', 'Batik Air', 14, '07:40:00', '11:10:00', 150, 1, 2306400
  UNION ALL SELECT 'JT-924', 'Lion Air', 14, '11:05:00', '14:50:00', 165, 1, 2359700
  UNION ALL SELECT 'JT-920', 'Lion Air', 15, '09:05:00', '12:45:00', 160, 1, 2035215
  UNION ALL SELECT 'IU-712', 'Super Air Jet', 15, '07:00:00', '10:35:00', 155, 1, 2240280
  UNION ALL SELECT 'ID-638', 'Batik Air', 15, '07:40:00', '11:10:00', 150, 1, 2306400
  UNION ALL SELECT 'JT-924', 'Lion Air', 15, '11:05:00', '14:50:00', 165, 1, 2359700
) AS f
JOIN airports orig ON orig.code = 'SUB'
JOIN airports dest ON dest.code = 'DPS'
ON DUPLICATE KEY UPDATE
  airline = VALUES(airline),
  departure_time = VALUES(departure_time),
  arrival_time = VALUES(arrival_time),
  duration_minutes = VALUES(duration_minutes),
  transit_count = VALUES(transit_count),
  base_price = VALUES(base_price),
  service_fee = VALUES(service_fee);

INSERT INTO addons (code, name, description, price, price_unit, terms_summary, is_active) VALUES
  (
    'delay_insurance',
    'Asuransi Keterlambatan',
    'Kompensasi hingga Rp600.000 jika penerbangan ditunda minimal 90 menit.',
    250000,
    'per penumpang',
    'Perlindungan keterlambatan jadwal penerbangan hingga Rp600.000 untuk penundaan >= 90 menit (ilustrasi). Memilih Tidak tidak memengaruhi tiket penerbangan Anda.',
    1
  ),
  (
    'airport_car',
    'Pesan Mobil Bandara',
    'Satu mobil muat hingga 4 orang untuk antar-jemput bandara.',
    100000,
    'mulai Rp100.000 (1 mobil)',
    'Layanan penjemputan mobil pribadi di area kedatangan bandara tujuan dengan kapasitas maksimal 4 penumpang (ilustrasi). Memilih Tidak tidak memengaruhi tiket penerbangan Anda.',
    1
  )
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  description = VALUES(description),
  price = VALUES(price),
  price_unit = VALUES(price_unit),
  terms_summary = VALUES(terms_summary),
  is_active = VALUES(is_active);
