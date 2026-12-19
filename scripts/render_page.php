<?php
declare(strict_types=1);

$page = $argv[1] ?? 'index';
$lang = $argv[2] ?? 'bn';

putenv('LDC_STATIC_EXPORT=1');
putenv('LDC_EXPORT_LANG=' . $lang);
define('STATIC_EXPORT', true);
$_GET['lang'] = $lang;
$_SERVER['SCRIPT_NAME'] = $page . '.php';

$target = dirname(__DIR__) . DIRECTORY_SEPARATOR . $page . '.php';
if (!file_exists($target)) {
    fwrite(STDERR, "Page not found: {$target}\n");
    exit(1);
}

require $target;
