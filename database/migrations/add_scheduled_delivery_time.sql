-- Add scheduled_delivery_time field to orders table
-- This allows customers to specify when they want the package delivered

ALTER TABLE orders
ADD COLUMN scheduled_delivery_time DATETIME NULL AFTER scheduled_pickup_time;
