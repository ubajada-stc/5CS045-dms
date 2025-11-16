<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

use App\Models\User;
use App\Repositories\UserRepository;

echo "=== Testing UserRepository ===\n\n";

$userRepo = new UserRepository();

// Test 1: Find existing user by email
echo "Test 1: Find user by email\n";
$user = $userRepo->findByEmail('customer1@email.com');
if ($user) {
    echo "✓ Found: " . $user->getFullName() . " (" . $user->getEmail() . ")\n";
    echo "  Role: " . $user->getRole() . "\n";
    echo "  GUID: " . $user->getGuid() . "\n";
} else {
    echo "✗ User not found\n";
}

echo "\n";

// Test 2: Find user by GUID
echo "Test 2: Find user by GUID\n";
if ($user) {
    $foundByGuid = $userRepo->findByGuid($user->getGuid());
    if ($foundByGuid) {
        echo "✓ Found same user by GUID: " . $foundByGuid->getFullName() . "\n";
    }
}

echo "\n";

// Test 3: Get all customers
echo "Test 3: Get all customers\n";
$customers = $userRepo->findAll('customer');
echo "✓ Found " . count($customers) . " customers\n";
foreach ($customers as $customer) {
    echo "  - " . $customer->getFullName() . " (" . $customer->getEmail() . ")\n";
}

echo "\n";

// Test 4: Check if email exists
echo "Test 4: Check email existence\n";
$exists = $userRepo->emailExists('customer1@email.com');
echo $exists ? "✓ Email exists\n" : "✗ Email does not exist\n";

$notExists = $userRepo->emailExists('nonexistent@email.com');
echo !$notExists ? "✓ Non-existent email correctly returns false\n" : "✗ Error checking non-existent email\n";

echo "\n=== All Tests Complete ===\n";