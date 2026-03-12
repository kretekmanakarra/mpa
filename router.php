<?php
/**
 * Simple router for PHP built-in server and URL rewriting.
 *
 * Usage:
 *   php -S localhost:8080 router.php
 *
 * This router maps clean URLs like /login and /register to the actual
 * implementation files in the `pages/` directory, while still allowing
 * direct access to static assets and existing PHP script names.
 */

// Build lookup table for clean route names.
$cleanRoutes = [
    'login' => 'pages/login_user.php',
    'register' => 'pages/register_user.php',
    'logout' => 'pages/logout_user.php',
    'dashboard' => 'pages/dashboard_casis.php',
    'home' => 'index.php',
];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = ltrim($uri, '/');

// Default to index.php when requesting root
if ($path === '' || $path === 'index.php') {
    return false; // let built-in server serve index.php
}

// If a clean route exists, route to it
if (isset($cleanRoutes[$path])) {
    $target = $cleanRoutes[$path];
    if (file_exists(__DIR__ . '/' . $target)) {
        require __DIR__ . '/' . $target;
        return true;
    }
}

// If requested file exists directly, let built-in server serve it.
$filePath = __DIR__ . '/' . $path;
if (file_exists($filePath) && !is_dir($filePath)) {
    return false;
}

// Try common folders
$candidates = [
    "pages/$path",
    "process/$path",
    "admin/$path",
    "api/$path",
    "game/$path",
];

foreach ($candidates as $candidate) {
    if (file_exists(__DIR__ . '/' . $candidate)) {
        require __DIR__ . '/' . $candidate;
        return true;
    }
}

// No match: return 404
http_response_code(404);
echo "<h1>404 Not Found</h1>\n";
echo "<p>Path not found: " . htmlspecialchars($uri, ENT_QUOTES, 'UTF-8') . "</p>";
return true;
