- =====================================================
-- SAMPLE DATA FOR TESTING
-- =====================================================

-- Sample Users (Password for all: 'password123')
-- Password hash generated using: password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO users (guid, email, password_hash, full_name, phone, role, status) VALUES
('d1e2f3g4-h5i6-j7k8-l9m0-n1o2p3q4r5s6', 'dispatcher@delivery.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Dispatcher', '+1234567890', 'dispatcher', 'active'),
('a1b2c3d4-e5f6-g7h8-i9j0-k1l2m3n4o5p6', 'driver1@delivery.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mike Driver', '+1234567891', 'driver', 'active'),
('b2c3d4e5-f6g7-h8i9-j0k1-l2m3n4o5p6q7', 'driver2@delivery.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sarah Wheeler', '+1234567892', 'driver', 'active'),
('c3d4e5f6-g7h8-i9j0-k1l2-m3n4o5p6q7r8', 'customer1@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Alice Customer', '+1234567893', 'customer', 'active'),
('d4e5f6g7-h8i9-j0k1-l2m3-n4o5p6q7r8s9', 'customer2@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bob Smith', '+1234567894', 'customer', 'active');

-- Sample Drivers (linked to driver users)
INSERT INTO drivers (guid, user_id, vehicle_type, vehicle_plate, license_number, availability_status, current_location_lat, current_location_lng, rating, total_deliveries) VALUES
('e5f6g7h8-i9j0-k1l2-m3n4-o5p6q7r8s9t0', 2, 'car', 'ABC-1234', 'DL123456', 'available', 40.7128, -74.0060, 4.75, 142),
('f6g7h8i9-j0k1-l2m3-n4o5-p6q7r8s9t0u1', 3, 'motorcycle', 'XYZ-5678', 'DL789012', 'available', 40.7580, -73.9855, 4.92, 203);

-- Sample Customer Addresses
INSERT INTO customer_addresses (guid, user_id, label, address, lat, lng, contact_name, contact_phone, is_default) VALUES
('g7h8i9j0-k1l2-m3n4-o5p6-q7r8s9t0u1v2', 4, 'Home', '123 Main Street, New York, NY 10001', 40.7506, -73.9935, 'Alice Customer', '+1234567893', TRUE),
('h8i9j0k1-l2m3-n4o5-p6q7-r8s9t0u1v2w3', 4, 'Office', '456 Business Ave, New York, NY 10002', 40.7142, -73.9936, 'Alice Customer', '+1234567893', FALSE),
('i9j0k1l2-m3n4-o5p6-q7r8-s9t0u1v2w3x4', 5, 'Home', '789 Oak Street, Brooklyn, NY 11201', 40.6944, -73.9865, 'Bob Smith', '+1234567894', TRUE);

-- Sample Orders
INSERT INTO orders (guid, order_number, customer_id, driver_id, dispatcher_id, 
    pickup_address, pickup_lat, pickup_lng, pickup_contact_name, pickup_contact_phone,
    delivery_address, delivery_lat, delivery_lng, delivery_contact_name, delivery_contact_phone,
    package_description, package_weight, package_size, special_instructions, 
    scheduled_pickup_time, estimated_delivery_time, status, price) VALUES
    
('j0k1l2m3-n4o5-p6q7-r8s9-t0u1v2w3x4y5', 'ORD-20250116-001', 4, 2, 1,
    '123 Main Street, New York, NY 10001', 40.7506, -73.9935, 'Alice Customer', '+1234567893',
    '321 Park Ave, New York, NY 10022', 40.7614, -73.9776, 'Jane Recipient', '+1234567895',
    'Important documents', 0.5, 'small', 'Handle with care - fragile',
    '2025-11-16 14:00:00', '2025-11-16 15:30:00', 'in_transit', 15.50),
    
('k1l2m3n4-o5p6-q7r8-s9t0-u1v2w3x4y5z6', 'ORD-20250116-002', 5, NULL, NULL,
    '789 Oak Street, Brooklyn, NY 11201', 40.6944, -73.9865, 'Bob Smith', '+1234567894',
    '100 Broadway, New York, NY 10005', 40.7074, -74.0113, 'Mike Johnson', '+1234567896',
    'Electronics package', 2.5, 'medium', 'Signature required',
    '2025-11-16 16:00:00', NULL, 'pending', 25.00),
    
('l2m3n4o5-p6q7-r8s9-t0u1-v2w3x4y5z6a7', 'ORD-20250115-003', 4, 3, 1,
    '456 Business Ave, New York, NY 10002', 40.7142, -73.9936, 'Alice Customer', '+1234567893',
    '555 Fashion District, New York, NY 10018', 40.7540, -73.9910, 'Store Manager', '+1234567897',
    'Clothing samples', 5.0, 'large', NULL,
    '2025-11-15 10:00:00', '2025-11-15 12:00:00', 'delivered', 35.75);

-- Sample Order Status History
INSERT INTO order_status_history (guid, order_id, status, changed_by, notes, location_lat, location_lng) VALUES
('m3n4o5p6-q7r8-s9t0-u1v2-w3x4y5z6a7b8', 1, 'pending', 4, 'Order created by customer', NULL, NULL),
('n4o5p6q7-r8s9-t0u1-v2w3-x4y5z6a7b8c9', 1, 'assigned', 1, 'Assigned to Mike Driver', NULL, NULL),
('o5p6q7r8-s9t0-u1v2-w3x4-y5z6a7b8c9d0', 1, 'picked_up', 2, 'Package picked up', 40.7506, -73.9935),
('p6q7r8s9-t0u1-v2w3-x4y5-z6a7b8c9d0e1', 1, 'in_transit', 2, 'On the way to destination', 40.7560, -73.9855),

('q7r8s9t0-u1v2-w3x4-y5z6-a7b8c9d0e1f2', 2, 'pending', 5, 'Order created by customer', NULL, NULL),

('r8s9t0u1-v2w3-x4y5-z6a7-b8c9d0e1f2g3', 3, 'pending', 4, 'Order created by customer', NULL, NULL),
('s9t0u1v2-w3x4-y5z6-a7b8-c9d0e1f2g3h4', 3, 'assigned', 1, 'Assigned to Sarah Wheeler', NULL, NULL),
('t0u1v2w3-x4y5-z6a7-b8c9-d0e1f2g3h4i5', 3, 'picked_up', 3, 'Package picked up', 40.7142, -73.9936),
('u1v2w3x4-y5z6-a7b8-c9d0-e1f2g3h4i5j6', 3, 'in_transit', 3, 'Heading to delivery location', 40.7340, -73.9860),
('v2w3x4y5-z6a7-b8c9-d0e1-f2g3h4i5j6k7', 3, 'delivered', 3, 'Package delivered successfully', 40.7540, -73.9910);

-- Sample Notifications
INSERT INTO notifications (guid, user_id, order_id, type, title, message, is_read) VALUES
('w3x4y5z6-a7b8-c9d0-e1f2-g3h4i5j6k7l8', 4, 1, 'order_assigned', 'Driver Assigned', 'Mike Driver has been assigned to your order ORD-20250116-001', TRUE),
('x4y5z6a7-b8c9-d0e1-f2g3-h4i5j6k7l8m9', 4, 1, 'status_changed', 'Order Picked Up', 'Your order ORD-20250116-001 has been picked up', TRUE),
('y5z6a7b8-c9d0-e1f2-g3h4-i5j6k7l8m9n0', 4, 1, 'status_changed', 'Order In Transit', 'Your order ORD-20250116-001 is on the way', FALSE),
('z6a7b8c9-d0e1-f2g3-h4i5-j6k7l8m9n0o1', 2, 1, 'order_assigned', 'New Delivery Assigned', 'You have been assigned order ORD-20250116-001', TRUE),
('a7b8c9d0-e1f2-g3h4-i5j6-k7l8m9n0o1p2', 1, 2, 'order_created', 'New Order Created', 'New order ORD-20250116-002 waiting for assignment', FALSE);

-- =====================================================
-- USEFUL QUERIES FOR TESTING
-- =====================================================

-- View all users with their roles
-- SELECT guid, email, full_name, role, status FROM users;

-- View all available drivers
-- SELECT u.full_name, d.vehicle_type, d.vehicle_plate, d.availability_status, d.rating 
-- FROM drivers d JOIN users u ON d.user_id = u.id 
-- WHERE d.availability_status = 'available';

-- View all orders with customer and driver info
-- SELECT o.order_number, o.status, 
--        c.full_name as customer_name, 
--        d.full_name as driver_name,
--        o.pickup_address, o.delivery_address, o.price
-- FROM orders o
-- JOIN users c ON o.customer_id = c.id
-- LEFT JOIN users d ON o.driver_id = d.id;

-- View order history for a specific order
-- SELECT osh.status, osh.notes, osh.created_at, u.full_name as changed_by_user
-- FROM order_status_history osh
-- LEFT JOIN users u ON osh.changed_by = u.id
-- WHERE osh.order_id = 1
-- ORDER BY osh.created_at;

-- View pending orders (not yet assigned)
-- SELECT o.guid, o.order_number, u.full_name as customer, o.pickup_address, o.delivery_address
-- FROM orders o
-- JOIN users u ON o.customer_id = u.id
-- WHERE o.status = 'pending';

-- =====================================================
-- END OF SCHEMA
-- =====================================================