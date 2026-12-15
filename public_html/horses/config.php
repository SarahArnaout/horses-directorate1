<?php
declare(strict_types=1);

// Use the physical public_html ancestor for private config; use the actual
// document root only for detecting the management application's URL prefix.
function horsesPrivateConfigLocation(): ?array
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

$horseLocation = horsesPrivateConfigLocation();
if ($horseLocation === null) {
    http_response_code(503);
    exit('إعدادات النظام الخاصة غير متاحة.');
}
[$horseConfigReal, $horseAppRoot, $horseDocRoot] = $horseLocation;
$horseDocRoot = rtrim($horseDocRoot, DIRECTORY_SEPARATOR);

$horseSettings = require $horseConfigReal;

if (
    !is_array($horseSettings) ||
    !isset($horseSettings['db']) ||
    !is_array($horseSettings['db'])
) {
    http_response_code(503);

    exit('إعدادات النظام غير صالحة.');
}

// Auto-detect the installation path when the private config leaves base_url unset.

$horseDetectedBase = null;

if ($horseAppRoot === $horseDocRoot)
    $horseDetectedBase = '';

elseif (
    strpos(
        $horseAppRoot,
        $horseDocRoot . DIRECTORY_SEPARATOR
    ) === 0
) {
    $horseDetectedBase = str_replace(
        DIRECTORY_SEPARATOR,
        '/',
        substr($horseAppRoot, strlen($horseDocRoot))
    );
}

$horseBase = $horseSettings['base_url'] ?? $horseDetectedBase;

if (
    !is_string($horseBase) ||
    !preg_match('~^(?:/[A-Za-z0-9_-]+)*$~D', $horseBase)
) {
    http_response_code(503);

    exit('إعدادات المسار غير صالحة.');
}

if (!defined('BASE_URL'))
    define('BASE_URL', $horseBase);
