<?php

require_once __DIR__ . '/curl.controller.php';

class AdminsController
{
    public static function handleLogin(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['admin_email']) || empty($_POST['admin_password'])) {
            return null;
        }

        $email = trim((string) $_POST['admin_email']);
        $password = (string) $_POST['admin_password'];

        $res = CmsCurlController::request('users?login=true&suffix=user', 'POST', [
            'email_user' => $email,
            'password_user' => $password,
        ]);

        if (isset($res->status) && (int) $res->status === 200 && !empty($res->results[0])) {
            $user = $res->results[0];
            if (($user->rol_user ?? '') !== 'admin') {
                return ['type' => 'danger', 'text' => 'Acceso denegado. Esta cuenta no tiene permisos de administrador.'];
            }
            if (isset($user->status_user) && (int) $user->status_user === 0) {
                return ['type' => 'warning', 'text' => 'Tu cuenta de administrador está desactivada.'];
            }

            $_SESSION['cms_admin'] = $user;
            header('Location: /dashboard');
            exit;
        }

        $msg = is_string($res->results ?? null) ? $res->results : 'Correo o contraseña incorrectos.';
        return ['type' => 'danger', 'text' => $msg];
    }

    public static function logout(): void
    {
        unset($_SESSION['cms_admin']);
        header('Location: /login');
        exit;
    }

    public static function token(): string
    {
        return (string) ($_SESSION['cms_admin']->token_user ?? '');
    }
}
