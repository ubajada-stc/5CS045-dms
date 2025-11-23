-- Make coordinate and contact columns nullable in orders and customer_addresses tables
USE dms;

-- Fix orders table - make coordinates nullable
ALTER TABLE orders
MODIFY COLUMN pickup_lat DECIMAL(10, 8) NULL,
MODIFY COLUMN pickup_lng DECIMAL(11, 8) NULL,
MODIFY COLUMN delivery_lat DECIMAL(10, 8) NULL,
MODIFY COLUMN delivery_lng DECIMAL(11, 8) NULL;

-- Fix customer_addresses table - make coordinates and contact info nullable
ALTER TABLE customer_addresses
MODIFY COLUMN lat DECIMAL(10, 8) NULL,
MODIFY COLUMN lng DECIMAL(11, 8) NULL,
MODIFY COLUMN contact_name VARCHAR(191) NULL,
MODIFY COLUMN contact_phone VARCHAR(20) NULL;