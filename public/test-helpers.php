<?php

require_once __DIR__ . '/../vendor/autoload.php';

echo "=== Testing Helper Functions ===\n\n";

// Test GUID generation
echo "Test 1: Generate GUID\n";
$guid = generateGuid();
echo "✓ Generated GUID: $guid\n";
echo "  Length: " . strlen($guid) . " characters\n\n";

// Test sanitization
echo "Test 2: Sanitize input\n";
$dirty = "<script>alert('xss')</script>  Test  ";
$clean = sanitize($dirty);
echo "✓ Original: $dirty\n";
echo "✓ Sanitized: $clean\n\n";

// Test order number generation
echo "Test 3: Generate order number\n";
$orderNum = generateOrderNumber();
echo "✓ Order number: $orderNum\n\n";

// Test date formatting
echo "Test 4: Format date\n";
$formatted = formatDate('2025-11-16 14:30:00');
echo "✓ Formatted date: $formatted\n\n";

// Test multiple GUIDs are unique
echo "Test 5: GUID uniqueness\n";
$guids = [];
for ($i = 0; $i < 5; $i++) {
    $guids[] = generateGuid();
}
$unique = count($guids) === count(array_unique($guids));
echo $unique ? "✓ All 5 GUIDs are unique\n" : "✗ Duplicate GUIDs found\n";
foreach ($guids as $g) {
    echo "  - $g\n";
}

echo "\n=== All Tests Complete ===\n";