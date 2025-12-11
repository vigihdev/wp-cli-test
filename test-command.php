<?php

use Vigihdev\WpCliTest\Commands\Test_Command;

if (! class_exists('WP_CLI')) {
    return;
}

$autoloader = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoloader)) {
    require_once $autoloader;
}

WP_CLI::add_command('test', new Test_Command());
