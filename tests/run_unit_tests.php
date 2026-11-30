<?php

require_once __DIR__ . '/../web/tests/LoginControllerTest.php';
require_once __DIR__ . '/../web/tests/TemplateControllerTest.php';
require_once __DIR__ . '/../api/tests/ConnectionTest.php';

$startTime = microtime(true);

echo "===========================================================================\n";
echo "  EJECUCION DE PRUEBAS UNITARIAS EN AISLAMIENTO — ACADEMIA CIP (Academy)\n";
echo "  Entorno: PHP " . PHP_VERSION . " CLI | Red: Deshabilitada (Mocks) | BD: Sin conexion\n";
echo "===========================================================================\n\n";

$suites = [
    new LoginControllerTest(),
    new TemplateControllerTest(),
    new ConnectionTest(),
];

$totalPassed = 0;
$totalFailed = 0;
$totalAssertions = 0;
$exitCode = 0;

foreach ($suites as $suite) {
    $code = $suite->runAll();
    if ($code !== 0) {
        $exitCode = 1;
    }
    $summary = $suite->getSummary();
    $totalPassed += $summary['passed'];
    $totalFailed += $summary['failed'];
    $totalAssertions += $summary['assertions'];
}

$elapsedMs = round((microtime(true) - $startTime) * 1000, 2);
$totalTests = $totalPassed + $totalFailed;
$statusLabel = $exitCode === 0 ? 'OK (100% APROBADAS)' : 'CON FALLOS';

echo "===========================================================================\n";
echo "  RESUMEN FINAL: {$statusLabel}\n";
echo "  Pruebas ejecutadas: {$totalTests} | Aprobadas: {$totalPassed} | Fallidas: {$totalFailed}\n";
echo "  Aserciones totales: {$totalAssertions} | Tiempo: {$elapsedMs} ms\n";
echo "===========================================================================\n";

exit($exitCode);
