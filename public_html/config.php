<?php
declare(strict_types=1);

// Read the single private settings file beside public_html, not beside a subdomain root.
function websitePrivateConfigLocation(): ?array
{
    $appRoot = realpath(__DIR__);
    $webRoot = $appRoot;
    while ($webRoot !== false && basename($webRoot) !== 'public_html') {
        $parent = dirname($webRoot);
        $webRoot = $parent === $webRoot ? false : $parent;
    }
    $docInput = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $docRoot = is_string($docInput) && $docInput !== '' ? realpath($docInput) : false;
    if (!$docRoot && PHP_SAPI === 'cli') {
        $docRoot = $webRoot;
    }
    if (!$appRoot || !$webRoot || !$docRoot || !is_dir($docRoot)) {
        return null;
    }
    $inside = static fn(string $path, string $root): bool =>
        $path === $root || str_starts_with($path, rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR);
    if (!$inside($appRoot, $docRoot)) {
        return null;
    }
    $privateRoot = realpath(dirname($webRoot) . '/horses-private');
    $config = $privateRoot ? realpath($privateRoot . '/config.php') : false;
    if (!$privateRoot || !$config || !is_file($config) || !is_readable($config)
        || !$inside($config, $privateRoot) || $inside($config, $webRoot)
        || $inside($config, $docRoot)) {
        return null;
    }
    return [$config, $appRoot, $docRoot];
}

function websiteConfigUnavailable(): never
{
    http_response_code(503);
    exit('إعدادات النظام الخاصة غير متاحة.');
}

if (!function_exists('appConfigValue')) {
    function appConfigValue(string $key, mixed $default = null): mixed
    {
        static $local = null;
        if ($local === null) {
            $location = websitePrivateConfigLocation();
            if ($location === null) websiteConfigUnavailable();
            [$path] = $location;
            $loaded = require $path;
            if (!is_array($loaded) || !isset($loaded['db']) || !is_array($loaded['db'])) {
                websiteConfigUnavailable();
            }
            $db = $loaded['db'];
            foreach (['host', 'name', 'user', 'password'] as $field) {
                if (!isset($db[$field]) || !is_string($db[$field]) || $db[$field] === ''
                    || str_contains($db[$field], 'CHANGE_ME')) websiteConfigUnavailable();
            }
            $port = filter_var($db['port'] ?? 3306, FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 65535]]);
            if ($port === false || preg_match('/[;\x00-\x1f]/', $db['host'] . $db['name'])) {
                websiteConfigUnavailable();
            }
            // Keep existing website constants; derive all DB values from the same nested array.
            $local = array_replace($loaded, [
                'DB_HOST' => $db['host'], 'DB_PORT' => $port,
                'DB_NAME' => $db['name'], 'DB_USER' => $db['user'], 'DB_PASS' => $db['password'],
            ]);
        }
        return array_key_exists($key, $local) ? $local[$key] : $default;
    }
}

if (!function_exists('appConfigBool')) {
    function appConfigBool(string $key, bool $default = false): bool
    {
        $value = appConfigValue($key, $default ? '1' : '0');

        if (is_bool($value)) {
            return $value;
        }

        return filter_var((string)$value, FILTER_VALIDATE_BOOLEAN);
    }
}

// Keep the existing project path as a default so current redirects continue to work.
define('BASE_URL', rtrim((string)appConfigValue('BASE_URL', ''), '/'));
define('APP_URL', rtrim((string)appConfigValue('APP_URL', 'https://sy-horses.orca-apps.digital'), '/'));
define('APP_ENV', (string)appConfigValue('APP_ENV', 'production'));
define('APP_DEBUG', appConfigBool('APP_DEBUG', false));
define('TRUST_PROXY_HEADERS', appConfigBool('TRUST_PROXY_HEADERS', false));

// Database secrets are intentionally not stored under public_html.
define('DB_HOST', (string)appConfigValue('DB_HOST', 'localhost'));
define('DB_PORT', (int)appConfigValue('DB_PORT', 3306));
define('DB_NAME', (string)appConfigValue('DB_NAME', ''));
define('DB_USER', (string)appConfigValue('DB_USER', ''));
define('DB_PASS', (string)appConfigValue('DB_PASS', ''));
define('DB_CHARSET', 'utf8mb4');

// Public self-registration is disabled by default. If enabled, the role is
// chosen only by server configuration; user-submitted role_id is ignored.
define('PUBLIC_REGISTRATION_ENABLED', appConfigBool('PUBLIC_REGISTRATION_ENABLED', false));
define('PUBLIC_REGISTRATION_ROLE_ID', (int)appConfigValue('PUBLIC_REGISTRATION_ROLE_ID', 0));

define('LOGIN_MAX_ATTEMPTS', max(3, (int)appConfigValue('LOGIN_MAX_ATTEMPTS', 5)));
define('LOGIN_WINDOW_SECONDS', max(60, (int)appConfigValue('LOGIN_WINDOW_SECONDS', 900)));
define('SESSION_IDLE_TIMEOUT', max(300, (int)appConfigValue('SESSION_IDLE_TIMEOUT', 1800)));

define('DASHBOARD_URL', (string)appConfigValue('DASHBOARD_URL', BASE_URL . '/dashboard.php'));
define('SECURITY_STORAGE_PATH', (string)appConfigValue('SECURITY_STORAGE_PATH', dirname(__DIR__, 2) . '/horses-private/storage/security'));

// Current public catalogue visibility rule, centralized so every public endpoint
// applies the same range instead of leaking records through related views.
define('PUBLIC_HORSE_TATTOO_MIN', (int)appConfigValue('PUBLIC_HORSE_TATTOO_MIN', 1001));
define('PUBLIC_HORSE_TATTOO_MAX', (int)appConfigValue('PUBLIC_HORSE_TATTOO_MAX', 1012));
