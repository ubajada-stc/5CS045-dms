-- Migration: Create missing driver profiles for existing driver users
-- This fixes the issue where users registered as drivers but don't have driver profiles

INSERT INTO drivers (guid, user_id, vehicle_type, vehicle_plate, license_number, availability_status, rating, total_deliveries, created_at)
SELECT
    UUID() as guid,
    u.id as user_id,
    'Not specified' as vehicle_type,
    'Not specified' as vehicle_plate,
    'Not specified' as license_number,
    'offline' as availability_status,
    0.00 as rating,
    0 as total_deliveries,
    NOW() as created_at
FROM users u
LEFT JOIN drivers d ON u.id = d.user_id
WHERE u.role = 'driver' AND d.id IS NULL;
