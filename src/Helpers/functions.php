<?php

/**
 * Generate a GUID (UUID v4)
 */
function generateGuid(): string
{
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff)
    );
}

/**
 * Sanitize input string
 */
function sanitize(string $input): string
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a URL
 */
function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

/**
 * Check if user is logged in
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Get current logged in user ID
 */
function getCurrentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current logged in user GUID
 */
function getCurrentUserGuid(): ?string
{
    return $_SESSION['user_guid'] ?? null;
}

/**
 * Get current logged in user role
 */
function getCurrentUserRole(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

/**
 * Check if current user has a specific role
 */
function hasRole(string $role): bool
{
    return getCurrentUserRole() === $role;
}

/**
 * Set flash message in session
 */
function setFlashMessage(string $type, string $message): void
{
    $_SESSION['flash_message'] = [
        'type' => $type,  // success, error, warning, info
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 */
function getFlashMessage(): ?array
{
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Generate a random order number
 */
function generateOrderNumber(): string
{
    $date = date('Ymd');
    $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    return "ORD-{$date}-{$random}";
}

/**
 * Format date for display
 */
function formatDate(string $date, string $format = 'M d, Y g:i A'): string
{
    return date($format, strtotime($date));
}

/**
 * Debug helper - pretty print variable
 */
function dd($var): void
{
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    die();
}

function view(string $viewPath, array $data = []): void
{
    // Extract data array to variables
    extract($data);
    
    // Build full path
    $filePath = __DIR__ . '/../Views/' . $viewPath . '.php';
    
    // Check if view exists
    if (!file_exists($filePath)) {
        throw new Exception("View not found: {$viewPath}");
    }
    
    // Include the view
    require $filePath;
}