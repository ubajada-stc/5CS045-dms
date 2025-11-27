<?php

namespace App\Services;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\Extension\DebugExtension;

class TwigService
{
    private static ?Environment $twig = null;

    /**
     * Get Twig environment instance (singleton)
     */
    public static function getInstance(): Environment
    {
        if (self::$twig === null) {
            self::initialize();
        }

        return self::$twig;
    }

    /**
     * Initialize Twig environment
     */
    private static function initialize(): void
    {
        // Set up the template directories
        $loader = new FilesystemLoader(__DIR__ . '/../Views');

        // Create Twig environment
        self::$twig = new Environment($loader, [
            'cache' => __DIR__ . '/../../storage/cache/twig',
            'debug' => $_ENV['APP_ENV'] === 'development',
            'auto_reload' => $_ENV['APP_ENV'] === 'development',
        ]);

        // Add debug extension in development mode
        if ($_ENV['APP_ENV'] === 'development') {
            self::$twig->addExtension(new DebugExtension());
        }

        // Add global variables
        self::addGlobalVariables();

        // Add custom functions/filters if needed
        self::addCustomExtensions();
    }

    /**
     * Add global variables available in all templates
     */
    private static function addGlobalVariables(): void
    {
        self::$twig->addGlobal('app_name', $_ENV['APP_NAME'] ?? 'DMS');
        self::$twig->addGlobal('app_env', $_ENV['APP_ENV'] ?? 'production');

        // Add current user if logged in
        if (isset($_SESSION['user_id'])) {
            self::$twig->addGlobal('current_user', [
                'id' => $_SESSION['user_id'] ?? null,
                'role' => $_SESSION['user_role'] ?? null,
                'name' => $_SESSION['user_name'] ?? null,
                'email' => $_SESSION['user_email'] ?? null,
            ]);
        }

        // Add flash messages
        self::$twig->addGlobal('flash', [
            'success' => hasFlash('success') ? getFlash('success') : null,
            'error' => hasFlash('error') ? getFlash('error') : null,
            'info' => hasFlash('info') ? getFlash('info') : null,
            'warning' => hasFlash('warning') ? getFlash('warning') : null,
        ]);

        // Add POST data for forms
        self::$twig->addGlobal('_post', $_POST);
    }

    /**
     * Add custom Twig functions and filters
     */
    private static function addCustomExtensions(): void
    {
        // Add custom function for generating URLs
        $urlFunction = new \Twig\TwigFunction('url', function ($path) {
            return '/dms/' . ltrim($path, '/');
        });
        self::$twig->addFunction($urlFunction);

        // Add custom function for asset paths
        $assetFunction = new \Twig\TwigFunction('asset', function ($path) {
            return '/dms/public/assets/' . ltrim($path, '/');
        });
        self::$twig->addFunction($assetFunction);

        // Add env function for accessing environment variables
        $envFunction = new \Twig\TwigFunction('env', function ($key, $default = null) {
            return env($key, $default);
        });
        self::$twig->addFunction($envFunction);

        // Add custom filter for date formatting
        $dateFilter = new \Twig\TwigFilter('format_date', function ($date, $format = 'M d, Y') {
            if (!$date) return '';
            $dateTime = new \DateTime($date);
            return $dateTime->format($format);
        });
        self::$twig->addFilter($dateFilter);

        // Add custom filter for datetime formatting
        $datetimeFilter = new \Twig\TwigFilter('format_datetime', function ($date, $format = 'M d, Y g:i A') {
            if (!$date) return '';
            $dateTime = new \DateTime($date);
            return $dateTime->format($format);
        });
        self::$twig->addFilter($datetimeFilter);

        // Add custom filter for user initials
        $initialsFilter = new \Twig\TwigFilter('initials', function ($name) {
            if (!$name) return 'U';

            $words = explode(' ', trim($name));

            if (count($words) === 1) {
                // Single word - return first letter
                return strtoupper(substr($words[0], 0, 1));
            }

            // Multiple words - return first letter of first and last word
            $first = substr($words[0], 0, 1);
            $last = substr($words[count($words) - 1], 0, 1);
            return strtoupper($first . $last);
        });
        self::$twig->addFilter($initialsFilter);
    }

    /**
     * Render a template
     */
    public static function render(string $template, array $data = []): string
    {
        return self::getInstance()->render($template, $data);
    }

    /**
     * Display a template (render and echo)
     */
    public static function display(string $template, array $data = []): void
    {
        // Debug log (only in development)
        if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
            error_log("🎨 Rendering Twig template: {$template}");
        }

        echo self::render($template, $data);
    }
}
