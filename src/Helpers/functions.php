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
    // Prepend /dms if not already present (for WAMP subdirectory installations)
    if (strpos($url, '/dms') !== 0 && strpos($url, 'http') !== 0) {
        $url = '/dms' . $url;
    }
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
    // FORCE TWIG - For testing to ensure all .twig files exist
    $twigPath = $viewPath . '.twig';
    $twigFullPath = __DIR__ . '/../Views/' . $twigPath;

    if (file_exists($twigFullPath)) {
        // Use Twig rendering
        \App\Services\TwigService::display($twigPath, $data);
        return;
    }

    // If Twig file doesn't exist, throw error to catch missing conversions
    throw new Exception("Twig template not found: {$twigPath}");

    // COMMENTED OUT - PHP fallback disabled for testing
    // // Fall back to PHP templates
    // // Extract data array to variables
    // extract($data);

    // // Build full path
    // $filePath = __DIR__ . '/../Views/' . $viewPath . '.php';

    // // Check if view exists
    // if (!file_exists($filePath)) {
    //     throw new Exception("View not found: {$viewPath}");
    // }

    // // Include the view
    // require $filePath;
}

/**
 * Set flash message
 * 
 * @param string $type (success, error, warning, info)
 * @param string $message
 * @return void
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

/**
 * Get flash message and clear it
 * 
 * @param string $type
 * @return string|null
 */
function getFlash(string $type): ?string
{
    if (isset($_SESSION['flash'][$type])) {
        $message = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    return null;
}

/**
 * Check if flash message exists
 * 
 * @param string $type
 * @return bool
 */
function hasFlash(string $type): bool
{
    return isset($_SESSION['flash'][$type]);
}

/**
 * Require user to be logged in (redirect to login if not)
 * 
 * @return void
 */
function requireAuth(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please login to access this page.');
        redirect('/login');
        exit;
    }
}

/**
 * Require user to have a specific role (redirect to dashboard if not)
 *
 * @param string $role
 * @return void
 */
function requireRole(string $role): void
{
    if (!hasRole($role)) {
        setFlash('error', 'Access denied. You do not have permission to access this page.');
        redirect('/dashboard');
        exit;
    }
}

/**
 * Get environment variable value
 *
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function env(string $key, $default = null)
{
    return $_ENV[$key] ?? $default;
}

/**
 * Verify Google reCAPTCHA v2 response
 *
 * @param string $response The reCAPTCHA response token
 * @return bool
 */
function verifyRecaptcha(string $response): bool
{
    $secretKey = env('RECAPTCHA_SECRET_KEY');

    // Validate that reCAPTCHA is properly configured
    if (empty($secretKey) || $secretKey === 'your_recaptcha_secret_key_here') {
        error_log('reCAPTCHA is not configured. Please set RECAPTCHA_SECRET_KEY in .env file');
        return false;
    }

    // Validate that a response was provided
    if (empty($response)) {
        error_log('reCAPTCHA response is empty');
        return false;
    }

    // Make request to Google's verification endpoint
    $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';

    $data = [
        'secret' => $secretKey,
        'response' => $response,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
    ];

    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];

    $context = stream_context_create($options);
    $result = @file_get_contents($verifyUrl, false, $context);

    if ($result === false) {
        error_log('reCAPTCHA verification failed: Unable to contact Google servers');
        return false;
    }

    $resultJson = json_decode($result, true);

    return isset($resultJson['success']) && $resultJson['success'] === true;
}
