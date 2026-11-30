<?php

/*=============================================
=            Depuración de errores            =
=============================================*/
define('DIR',__DIR__);
ini_set("display_errors", 1);
ini_set("log_errors", 1);
ini_set("error_log", DIR."/php_error_log");

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
	session_start();
}

/*======================================
=            Requerimientos            =
======================================*/

require_once "controllers/template.controller.php";

/*=============================================
=            Plantilla                        =
=============================================*/

$index = new TemplateController();
$index ->index();

?>