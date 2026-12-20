<?php
declare(strict_types=1);

$rootDir = dirname(__DIR__);
$outDir  = $argv[1] ?? ($rootDir . DIRECTORY_SEPARATOR . 'dist');

if (!is_dir($outDir)) {
    mkdir($outDir, 0755, true);
}
if (!is_dir($outDir . DIRECTORY_SEPARATOR . 'en')) {
    mkdir($outDir . DIRECTORY_SEPARATOR . 'en', 0755, true);
}

$pages = ['index', 'services', 'appointment', 'track', 'contact'];
$renderer = __DIR__ . DIRECTORY_SEPARATOR . 'render_page.php';

foreach (['bn', 'en'] as $lang) {
    foreach ($pages as $page) {
        $destFile = ($lang === 'bn')
            ? $outDir . DIRECTORY_SEPARATOR . $page . '.html'
            : $outDir . DIRECTORY_SEPARATOR . 'en' . DIRECTORY_SEPARATOR . $page . '.html';

        $cmd = sprintf('php %s %s %s', escapeshellarg($renderer), escapeshellarg($page), escapeshellarg($lang));
        $html = shell_exec($cmd);
        if ($html === null || trim($html) === '' || str_contains($html, 'Fatal error') || str_contains($html, 'Uncaught Error')) {
            fwrite(STDERR, "Failed to render {$page}.php ({$lang})\n");
            exit(1);
        }
        file_put_contents($destFile, $html);
        echo "Rendered: {$destFile}\n";
    }
}

function copy_dir(string $src, string $dst): void
{
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    $items = scandir($src);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $s = $src . DIRECTORY_SEPARATOR . $item;
        $d = $dst . DIRECTORY_SEPARATOR . $item;
        if (is_dir($s)) {
            copy_dir($s, $d);
        } else {
            copy($s, $d);
        }
    }
}

copy_dir($rootDir . DIRECTORY_SEPARATOR . 'assets', $outDir . DIRECTORY_SEPARATOR . 'assets');
if (is_dir($rootDir . DIRECTORY_SEPARATOR . 'uploads')) {
    copy_dir($rootDir . DIRECTORY_SEPARATOR . 'uploads', $outDir . DIRECTORY_SEPARATOR . 'uploads');
}
file_put_contents($outDir . DIRECTORY_SEPARATOR . '.nojekyll', '');
echo "Static export complete in {$outDir}\n";
