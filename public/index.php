<?php

if (file_exists(dirname(__DIR__) . '/.env')) {
    foreach (file(dirname(__DIR__) . '/.env') as $line) {
        if (preg_match('/^([A-Z0-9_]+)=(.*)$/', trim($line), $matches)) {
            $_ENV[$matches[1]] = $_SERVER[$matches[1]] = trim($matches[2], "\"'");
        }
    }
}

if ((isset($_SERVER['MAINTENANCE_MODE']) && $_SERVER['MAINTENANCE_MODE'] === '1') ||
    (isset($_ENV['MAINTENANCE_MODE']) && $_ENV['MAINTENANCE_MODE'] === '1')
) {
    echo "<span style=\"font-size:5em;\">Its a Prank, this is not the real page</span>";
    exit;
}

use App\Kernel;

require_once dirname(__DIR__) . '/vendor/autoload_runtime.php';

return static function (array $context) {
    return new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
};
