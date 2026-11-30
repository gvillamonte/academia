<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('CMS_DIR', __DIR__);

require_once __DIR__ . '/config/config.php';

$isLocal = CmsConfig::get('APP_ENV', 'local') === 'local';
ini_set('display_errors', $isLocal ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', CMS_DIR . '/php_error_log');

require_once __DIR__ . '/controllers/template.controller.php';

$cms = new CmsTemplateController();
$cms->index();
