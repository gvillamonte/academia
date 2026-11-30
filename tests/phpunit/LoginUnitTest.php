<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../web/controllers/login.controller.php';

final class LoginUnitTest extends TestCase
{
    public function testValidacionCredencialesYTokenCsrf(): void
    {
        // 1. Validación y normalización de correo (trim/strtolower)
        $valido = LoginController::validateCredentials('  Alumno@Academy.COM  ', 'claveSegura2026');
        $this->assertTrue($valido['valid']);
        $this->assertSame('alumno@academy.com', $valido['sanitized']['email']);

        // 2. Rechazo de contraseña corta (< 6 caracteres)
        $invalido = LoginController::validateCredentials('alumno@academy.com', '12345');
        $this->assertFalse($invalido['valid']);

        // 3. Generación y verificación estricta de token CSRF (hash_equals)
        $session = [];
        $token = LoginController::getCsrfToken($session);
        $this->assertSame(64, strlen($token));
        $this->assertTrue(LoginController::verifyCsrfToken($token, $session));
        $this->assertFalse(LoginController::verifyCsrfToken('token-falso', $session));
    }
}
