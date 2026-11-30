<?php

require_once __DIR__ . '/TestSupport.php';

/**
 * 4.2.5 Pruebas de Aceptación (UAT — Criterios de aceptación del usuario final)
 */
class AcceptanceTest
{
    public function testUat01UserNavigatesFromHomeToLoginWithClearSpanishTitles(): string
    {
        $home = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/');
        TestSupport::assertSame(200, $home['http_code'], 'Portada debe estar disponible');
        TestSupport::assertTrue(str_contains($home['body'], 'href="/login"'), 'Portada debe mostrar botón hacia /login');
        TestSupport::assertTrue(str_contains($home['body'], 'href="/register"'), 'Portada debe mostrar botón hacia /register');

        $login = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
        TestSupport::assertTrue(str_contains($login['body'], '<title>Iniciar Sesión | Academia Online</title>'), 'Título de pestaña en español requerido');
        TestSupport::assertTrue(str_contains($login['body'], 'Iniciar Sesión — Usuarios Registrados'), 'Encabezado principal en español requerido');

        return 'UAT-01 Aceptado';
    }

    public function testUat02UserReceivesClearValidationFeedbackPreservingEmail(): string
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

            TestSupport::assertTrue(
                str_contains($post['body'], 'La contraseña debe tener al menos 6 caracteres.'),
                'Debe mostrar feedback claro de contraseña corta'
            );
            TestSupport::assertTrue(
                str_contains($post['body'], 'value="alumno.prueba@academy.com"'),
                'Debe conservar el correo ingresado por el usuario'
            );

            return 'UAT-02 Aceptado';
        } finally {
            @unlink($cookieFile);
        }
    }

    public function testUat03RegisteredStudentLogsInSuccessfully(): string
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

            TestSupport::assertTrue(
                str_contains($post['body'], 'alert-success') && str_contains($post['body'], 'Inicio de sesión exitoso'),
                'El usuario registrado debe ver confirmación visual de inicio de sesión exitoso'
            );

            return 'UAT-03 Aceptado';
        } finally {
            @unlink($cookieFile);
        }
    }
}
