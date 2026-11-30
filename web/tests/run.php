<?php

require_once __DIR__ . '/LoginControllerTest.php';
require_once __DIR__ . '/TemplateControllerTest.php';

$suites = [
    new LoginControllerTest(),
    new TemplateControllerTest(),
];

$exitCode = 0;
foreach ($suites as $suite) {
    if ($suite->runAll() !== 0) {
        $exitCode = 1;
    }
}

exit($exitCode);
