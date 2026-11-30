<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/curl.controller.php';
require_once __DIR__ . '/admins.controller.php';
require_once __DIR__ . '/crud.controller.php';

class CmsTemplateController
{
    public function index(): void
    {
        include __DIR__ . '/../views/template.php';
    }

    public static function h(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
