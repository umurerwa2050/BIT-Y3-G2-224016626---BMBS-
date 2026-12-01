
-- ==========================================
-- BRIDAL MAKEUP BOOKING SYSTEM
-- File: seed.sql
-- Sample data from existing database dump
-- ==========================================

USE bridal_beauty;

START TRANSACTION;

-- USERS
INSERT INTO users
(user_id, full_name, email, password, role, created_at)
VALUES
(1, 'Test Bride', 'testbride@gmail.com',
'$2y$10$8aooItU3uJf60bMVjldjTOuE1lhOKS.vd6OskUJ/9031G0.a9Xe8K',
'bride', '2026-11-24 08:40:09'),

(4, 'Keza Lucie', 'kezalicie@123gmail.com',
'$2y$10$rWBGJKs94gLaH/jLmBWJUuVqawcCoyivEv8qAPym2bs2WqK9oOppW',
'bride', '2026-11-24 10:22:32'),

(5, 'Test Makeup Artist', 'artist@gmail.com',
'$2y$10$.PNRsIQN8na1iXZpyVfz8.jHG89aXKwOA6ChOj5qnNjwQNxKeDpTa',
'admin', '2026-11-24 11:48:48'),

(6, 'Keza Alice', 'karine50@gmail.com',
'$2y$10$0ik4xln08VuoDJ6E1PRqz.K2LThHjqkooHF2gLJG4W1r38YgC8xyG',
'bride', '2026-11-24 16:35:17'),

(7, 'Test Bride', 'bride2@gmail.com',
'$2y$10$sKLVwIMihTVRH5rq8qRDU.UMQdFOqZ3z/PCYUrdpukOirp5fW9hqm',
'bride', '2026-11-24 16:47:52');

-- ARTISTS
INSERT INTO artists
(artist_id, user_id, business_name, phone, location, description)
VALUES
(1, 1, 'Elegant Bridal Makeup', '0780000000',
'Huye', 'Professional bridal makeup services');

-- SERVICES
INSERT INTO services
(service_id, artist_id, service_name, description, price)
VALUES
(1, 1, 'Bridal Makeup',
'Professional makeup for the bride on her wedding day',
50000.00),

(2, 1, 'Traditional Bridal Makeup',
'Traditional bridal makeup for wedding ceremonies',
40000.00);

-- BOOKINGS
INSERT INTO bookings
(booking_id, user_id, artist_id, service_id,
booking_date, booking_status, created_at)
VALUES
(1, 4, 1, 1, '2026-11-28', 'cancelled', '2026-11-24 12:43:08'),
(2, 4, 1, 1, '2026-11-28', 'pending', '2026-11-24 12:43:54'),
(3, 4, 1, 1, '2026-11-28', 'pending', '2026-11-24 12:44:09'),
(4, 4, 1, 1, '2026-11-28', 'pending', '2026-11-24 12:44:09'),
(5, 4, 1, 1, '2026-11-28', 'pending', '2026-11-24 12:44:09'),
(6, 4, 1, 1, '2026-11-28', 'pending', '2026-11-24 12:44:15'),
(7, 4, 1, 1, '2027-02-04', 'pending', '2026-11-24 12:44:37'),
(8, 4, 1, 1, '2026-12-25', 'pending', '2026-11-24 12:47:23'),
(9, 4, 1, 1, '2026-12-20', 'confirmed', '2026-11-24 12:48:41'),
(10, 5, 1, 1, '2026-12-21', 'cancelled', '2026-11-24 15:31:39'),
(11, 5, 1, 1, '2026-11-30', 'confirmed', '2026-11-24 15:32:12'),
(12, 7, 1, 1, '2027-02-01', 'pending', '2026-11-24 16:52:45'),
(13, 7, 1, 1, '2027-12-01', 'confirmed', '2026-11-24 16:55:28'),
(14, 7, 1, 1, '2027-12-02', 'confirmed', '2026-11-24 17:05:59'),
(15, 5, 1, 1, '2026-12-05', 'pending', '2026-11-24 17:38:34'),
(16, 5, 1, 1, '2027-02-15', 'pending', '2026-11-24 17:47:17');

-- Update AUTO_INCREMENT values
ALTER TABLE users AUTO_INCREMENT = 8;
ALTER TABLE artists AUTO_INCREMENT = 2;
ALTER TABLE services AUTO_INCREMENT = 3;
ALTER TABLE bookings AUTO_INCREMENT = 17;

COMMIT;
