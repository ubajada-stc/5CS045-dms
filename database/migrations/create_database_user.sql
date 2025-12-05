
-- Create the dmsapp user if it doesn't exist

-- Replace 'YOUR_PASSWORD_HERE' with a strong password
CREATE USER IF NOT EXISTS 'dmsapp'@'localhost' IDENTIFIED BY '1MarlboroGold@Day';

-- Grant necessary privileges on the dms database
GRANT SELECT, INSERT, UPDATE, DELETE ON dms.* TO 'dmsapp'@'localhost';

-- Grant table structure privileges (needed for migrations)
GRANT CREATE, ALTER, DROP, INDEX, REFERENCES ON dms.* TO 'dmsapp'@'localhost';

-- Grant additional privileges for database operations
GRANT LOCK TABLES, EXECUTE ON dms.* TO 'dmsapp'@'localhost';

-- Apply the privilege changes
FLUSH PRIVILEGES;

-- Verify the user was created successfully
SELECT User, Host FROM mysql.user WHERE User = 'dmsapp';

-- Show granted privileges
SHOW GRANTS FOR 'dmsapp'@'localhost';
