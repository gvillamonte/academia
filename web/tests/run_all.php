<?php

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/LoginControllerTest.php';
require_once __DIR__ . '/ApiUnitTest.php';
require_once __DIR__ . '/IntegrationTest.php';
require_once __DIR__ . '/FunctionalSystemTest.php';
require_once __DIR__ . '/RegressionTest.php';
require_once __DIR__ . '/AcceptanceTest.php';
require_once __DIR__ . '/NonFunctionalTest.php';
require_once __DIR__ . '/SecurityTest.php';

echo "=================================================================\n";
echo " SUITE INTEGRAL DE PRUEBAS (4.2.1 - 4.2.7) — PROYECTO ACADEMY\n";
echo "=================================================================\n";

$suites = [
    ['4.2.1 Pruebas Unitarias (Web — LoginController y Template)', new LoginControllerTest()],
    ['4.2.1 Pruebas Unitarias (API — Connection y JWT)', new ApiUnitTest()],
    ['4.2.2 Pruebas de Integracion (Web <-> API <-> MySQL <-> CMS)', new IntegrationTest()],
    ['4.2.3 Pruebas Funcionales o de Sistema (Flujos E2E)', new FunctionalSystemTest()],
    ['4.2.4 Pruebas de Regresion (Sintaxis, Rutas y Enlaces)', new RegressionTest()],
    ['4.2.5 Pruebas de Aceptacion (UAT)', new AcceptanceTest()],
    ['4.2.6 Pruebas No Funcionales (Rendimiento, Carga y Peso)', new NonFunctionalTest()],
    ['4.2.7 Pruebas de Seguridad y Vulnerabilidades', new SecurityTest()],
];

$totalPassed = 0;
$totalFailed = 0;

foreach ($suites as [$title, $instance]) {
    $res = TestSupport::runSuite($instance, $title);
    $totalPassed += $res['passed'];
    $totalFailed += $res['failed'];
}

echo "\n=================================================================\n";
echo " RESUMEN GLOBAL: {$totalPassed} aprobadas, {$totalFailed} fallidas.\n";
echo "=================================================================\n";

exit($totalFailed === 0 ? 0 : 1);
