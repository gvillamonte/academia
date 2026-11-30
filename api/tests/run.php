<?php

require_once __DIR__ . '/ConnectionTest.php';

$suite = new ConnectionTest();
exit($suite->runAll());
