-- Sample SQL data for quick import into the hotel's database
-- NOTE: replace {BCRYPT_PASSWORD_HASH} with an actual bcrypt hash for the admin password,
-- or run `php -r "echo password_hash('password', PASSWORD_BCRYPT);"` and paste the result.

-- Users (admin + customers)
INSERT INTO `users` (`name`,`email`,`password`,`role`,`created_at`,`updated_at`) VALUES
('Site Admin','admin@example.com','{BCRYPT_PASSWORD_HASH}','admin',NOW(),NOW()),
('Alice Customer','alice@example.com','{BCRYPT_PASSWORD_HASH}','customer',NOW(),NOW()),
('Bob Customer','bob@example.com','{BCRYPT_PASSWORD_HASH}','customer',NOW(),NOW());

-- Rooms
INSERT INTO `rooms` (`room_number`,`room_type`,`description`,`price_per_night`,`max_guests`,`status`,`created_at`,`updated_at`) VALUES
('R001','single','Cozy single room with queen bed',80.00,1,'available',NOW(),NOW()),
('R002','double','Spacious double room with two beds',120.00,2,'available',NOW(),NOW()),
('R003','deluxe','Deluxe room with sea view',200.00,3,'available',NOW(),NOW()),
('R004','suite','Luxurious suite with separate living area',350.00,4,'available',NOW(),NOW());

-- Example Booking (pending, unpaid)
-- Replace user_id and room_id with the correct ids from your DB if different
INSERT INTO `bookings` (`user_id`,`room_id`,`check_in_date`,`check_out_date`,`total_price`,`booking_status`,`payment_status`,`created_at`,`updated_at`) VALUES
(2,1,DATE_ADD(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), 240.00, 'pending', 'unpaid', NOW(), NOW());

-- Example Payment (if you want a paid booking)
-- Payment will normally be created after booking; this is an example record
INSERT INTO `payments` (`booking_id`,`amount`,`payment_method`,`payment_reference`,`paid_at`,`created_at`,`updated_at`) VALUES
(1,240.00,'card','SIM-EXAMPLE-REF', NOW(), NOW(), NOW());

-- Room images (optional)
INSERT INTO `room_images` (`room_id`,`image_path`,`created_at`,`updated_at`) VALUES
(1,'rooms/R001-1.jpg',NOW(),NOW()),
(2,'rooms/R002-1.jpg',NOW(),NOW());

-- Notes:
-- 1) If you imported sample users with a plain-text password placeholder, use tinker or UPDATE the password with a bcrypt hash.
--    Example: php -r "echo password_hash('password', PASSWORD_BCRYPT);"
-- 2) Prefer running the project's seeders (`php artisan db:seed`) which will create correctly hashed passwords and relationships.
