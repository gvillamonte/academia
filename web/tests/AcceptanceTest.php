<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/TestSupport.php';

/**
 * 4.2.5 Pruebas de Aceptación (UAT — Criterios de aceptación del usuario final)
 */
class AcceptanceTest extends TestCase
{
    public function testUat01UserNavigatesFromHomeToLoginWithClearSpanishTitles(): void
    {
        $home = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/');
        $this->assertSame(200, $home['http_code']);
        $this->assertStringContainsString('href="/login"', $home['body']);
        $this->assertStringContainsString('href="/register"', $home['body']);

        $login = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
        $this->assertStringContainsString('<title>Iniciar Sesión | Academia Online</title>', $login['body']);
        $this->assertStringContainsString('Iniciar Sesión — Usuarios Registrados', $login['body']);
    }

    public function testUat02UserReceivesClearValidationFeedbackPreservingEmail(): void
    {
        $cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'academy_uat02_' . uniqid() . '.txt';

        try {
            $get = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login', [], null, $cookieFile);
            preg_match('/name="csrf_token"\s+value="([a-f0-9]+)"/i', $get['body'], $m);

            $post = TestSupport::httpRequest(
                'POST',
                TestSupport::WEB_URL . '/login',
                [],
                [
                    'action_type' => 'login',
                    'csrf_token' => $m[1] ?? '',
                    'email' => 'alumno.prueba@academy.com',
                    'password' => '123',
                ],
                $cookieFile
            );

            $this->assertStringContainsString('La contraseña debe tener al menos 6 caracteres.', $post['body']);
            $this->assertStringContainsString('value="alumno.prueba@academy.com"', $post['body']);
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testUat03RegisteredStudentLogsInSuccessfully(): void
    {
        $cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'academy_uat03_' . uniqid() . '.txt';

        try {
            $get = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login', [], null, $cookieFile);
            preg_match('/name="csrf_token"\s+value="([a-f0-9]+)"/i', $get['body'], $m);

            $post = TestSupport::httpRequest(
                'POST',
                TestSupport::WEB_URL . '/login',
                [],
                [
                    'action_type' => 'login',
                    'csrf_token' => $m[1] ?? '',
                    'email' => 'editor@user.com',
                    'password' => '123456',
                ],
                $cookieFile
            );

            $this->assertStringContainsString('alert-success', $post['body']);
            $this->assertStringContainsString('Inicio de sesión exitoso', $post['body']);
        } finally {
            @unlink($cookieFile);
        }
    }
}
