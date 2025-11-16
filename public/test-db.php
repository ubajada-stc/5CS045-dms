<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Test database connection
use App\Config\Database;

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    echo "✓ Database connection successful!\n";
    
    // Test query - count users
    $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    
    echo "✓ Query successful! Users in database: " . $result['count'] . "\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}