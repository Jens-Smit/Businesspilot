<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$varDir = $root . '/var';
if (!is_dir($varDir)) {
    @mkdir($varDir, 0777, true);
}

$lock = fopen($varDir . '/migrate.lock', 'c');

if ($lock === false || !flock($lock, LOCK_EX)) {
    fwrite(STDERR, "[migrate] Lock auf var/migrate.lock nicht erfolgreich.\n");
    exit(1);
}

passthru(
    sprintf(
        '%s %s doctrine:migrations:migrate --no-interaction --no-debug',
        escapeshellarg(PHP_BINARY),
        escapeshellarg($root . '/bin/console')
    ),
    $exitCode
);

flock($lock, LOCK_UN);
fclose($lock);

exit($exitCode);
