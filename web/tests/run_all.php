<?php

$phpunit = realpath(__DIR__ . '/../../vendor/bin/phpunit');
if (!$phpunit) {
    fwrite(STDERR, "PHPUnit no instalado. Ejecuta 'composer install' en la raiz del proyecto.\n");
    exit(1);
}

passthru('php ' . escapeshellarg($phpunit) . ' --testdox', $exitCode);
exit($exitCode);
