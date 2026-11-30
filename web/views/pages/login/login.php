<?php

require_once __DIR__ . "/../../../controllers/login.controller.php";

$csrfToken = LoginController::getCsrfToken();
$loginResult = null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $loginResult = LoginController::handleRequest($_POST, null, $_SESSION ?? []);

    if ($loginResult['status'] === 'success' && !empty($loginResult['user'])) {
        $_SESSION['user'] = $loginResult['user'];
    }
}

include "modules/breadcrump/breadcrump.php";
include "modules/form/form.php";

?>
