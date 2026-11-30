<?php

require_once __DIR__ . '/curl.controller.php';
require_once __DIR__ . '/colegiados.controller.php';

class UsersController
{
    public static function handleLogin(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['login_email']) || empty($_POST['login_password'])) {
            return null;
        }

        $email = trim((string) $_POST['login_email']);
        $password = (string) $_POST['login_password'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['type' => 'danger', 'text' => 'Por favor ingresa un correo electrónico válido.'];
        }

        $response = CurlController::request('users?login=true&suffix=user', 'POST', [
            'email_user' => $email,
            'password_user' => $password,
        ]);

        if (isset($response->status) && (int) $response->status === 200 && !empty($response->results[0])) {
            $user = $response->results[0];
            if (isset($user->status_user) && (int) $user->status_user === 0) {
                return ['type' => 'warning', 'text' => 'Tu cuenta se encuentra inactiva. Comunícate con administración.'];
            }

            $_SESSION['academy_user'] = $user;
            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => '¡Bienvenido(a), ' . trim(($user->name_user ?? '') . ' ' . ($user->lastname_user ?? '')) . '!',
            ];

            $redirect = !empty($_GET['redirect']) ? (string) $_GET['redirect'] : '/my-courses';
            if (!str_starts_with($redirect, '/')) {
                $redirect = '/my-courses';
            }
            header('Location: ' . $redirect);
            exit;
        }

        $msg = is_string($response->results ?? null) ? $response->results : 'Credenciales incorrectas. Verifica tu correo y contraseña.';
        return ['type' => 'danger', 'text' => $msg];
    }

    public static function handleRegister(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['reg_email']) || empty($_POST['reg_password'])) {
            return null;
        }

        $firstName = trim((string) ($_POST['reg_first_name'] ?? ''));
        $lastName = trim((string) ($_POST['reg_last_name'] ?? ''));
        $email = trim((string) $_POST['reg_email']);
        $password = (string) $_POST['reg_password'];
        $cipCode = trim((string) ($_POST['reg_cip_code'] ?? ''));

        if ($firstName === '' || $lastName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['type' => 'danger', 'text' => 'Completa todos los campos con un correo electrónico válido.'];
        }

        if (strlen($password) < 6) {
            return ['type' => 'danger', 'text' => 'La contraseña debe tener al menos 6 caracteres.'];
        }

        $payload = [
            'rol_user' => 'student',
            'name_user' => $firstName,
            'lastname_user' => $lastName,
            'email_user' => $email,
            'password_user' => $password,
            'status_user' => 1,
            'date_created_user' => date('Y-m-d'),
        ];

        $cipBenefitActive = false;
        $cipValidUntil = '';
        $cipDiscountPct = 20;

        if ($cipCode !== '') {
            $col = ColegiadosController::findByCip($cipCode);
            if (!$col) {
                return [
                    'type' => 'warning',
                    'text' => 'El código CIP "' . $cipCode . '" no figura en el padrón del Colegio de Ingenieros. Verifica el número (ej. 12345678) o déjalo vacío si no eres colegiado.',
                ];
            }
            $payload['cip_code_user'] = $col->cip_code_colegiado;
            $payload['dni_user'] = $col->dni_colegiado ?? '';
            $payload['specialty_user'] = $col->chapter_colegiado ?? '';
            $cipBenefitActive = ColegiadosController::isHabilitado($col);
            $cipValidUntil = (string) ($col->valid_until_colegiado ?? '');
            $cipDiscountPct = (int) ($col->discount_percent_colegiado ?? 20);
            if ($cipDiscountPct <= 0) {
                $cipDiscountPct = 20;
            }
        }

        $response = CurlController::request('users?register=true&suffix=user', 'POST', $payload);

        if (isset($response->status) && (int) $response->status === 200) {
            unset($_SESSION['pending_cip_code']);
            ColegiadosController::clearCache();

            // Auto-login inmediato tras el registro para que el descuento CIP ya esté activo
            $loginRes = CurlController::request('users?login=true&suffix=user', 'POST', [
                'email_user' => $email,
                'password_user' => $password,
            ]);

            $redirect = !empty($_POST['redirect_to']) ? (string) $_POST['redirect_to'] : (!empty($_GET['redirect']) ? (string) $_GET['redirect'] : '');
            if (!str_starts_with($redirect, '/')) {
                $redirect = '';
            }

            if (isset($loginRes->status) && (int) $loginRes->status === 200 && !empty($loginRes->results[0])) {
                $_SESSION['academy_user'] = $loginRes->results[0];
                if ($cipBenefitActive) {
                    $_SESSION['flash_message'] = [
                        'type' => 'success',
                        'text' => "¡Bienvenido(a), {$firstName}! Tu cuenta fue creada con el código CIP {$payload['cip_code_user']} HABILITADO (vigente hasta {$cipValidUntil}). Ya tienes activo tu {$cipDiscountPct}% de descuento automático en todos los cursos.",
                    ];
                } elseif ($cipCode !== '') {
                    $_SESSION['flash_message'] = [
                        'type' => 'warning',
                        'text' => "¡Cuenta creada, {$firstName}! Tu código CIP {$cipCode} fue vinculado, pero su habilitación figura vencida/inhabilitada (no aplica el 20% de descuento hasta regularizar).",
                    ];
                } else {
                    $_SESSION['flash_message'] = [
                        'type' => 'success',
                        'text' => "¡Bienvenido(a), {$firstName}! Tu cuenta ha sido creada e iniciaste sesión automáticamente.",
                    ];
                }

                $target = $redirect !== '' ? $redirect : (!empty($_SESSION['academy_cart']) ? '/checkout' : '/courses');
                header('Location: ' . $target);
                exit;
            }

            $_SESSION['flash_message'] = [
                'type' => 'success',
                'text' => $cipBenefitActive
                    ? "¡Cuenta creada con éxito y descuento CIP (-{$cipDiscountPct}%) vinculado! Inicia sesión para empezar."
                    : '¡Cuenta creada con éxito! Ahora puedes iniciar sesión con tu correo y contraseña.',
            ];
            header('Location: /login' . ($redirect !== '' ? '?redirect=' . urlencode($redirect) : ''));
            exit;
        }

        $msg = is_string($response->results ?? null) ? $response->results : 'No se pudo registrar el usuario. Verifica si el correo ya existe.';
        return ['type' => 'danger', 'text' => $msg];
    }

    public static function handleForgotPassword(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['forgot_email'])) {
            return null;
        }

        $email = trim((string) $_POST['forgot_email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['type' => 'danger', 'text' => 'Ingresa un correo electrónico válido.'];
        }

        $check = CurlController::request('users?select=id_user,email_user&linkTo=email_user&equalTo=' . urlencode($email), 'GET');
        if (isset($check->status) && (int) $check->status === 200 && !empty($check->results)) {
            return [
                'type' => 'info',
                'text' => 'Solicitud registrada para ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '. Si requieres restablecer tu clave de inmediato, contacta al administrador de Academia CIP.',
            ];
        }

        return ['type' => 'warning', 'text' => 'No encontramos una cuenta asociada a ese correo electrónico.'];
    }

    public static function handleUpdateProfile(): ?array
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['profile_action']) || empty($_SESSION['academy_user'])) {
            return null;
        }

        $user = $_SESSION['academy_user'];
        $userId = (int) ($user->id_user ?? 0);
        $token = (string) ($user->token_user ?? '');

        if ($userId <= 0 || $token === '') {
            return ['type' => 'danger', 'text' => 'Tu sesión ha expirado. Vuelve a iniciar sesión.'];
        }

        $action = (string) $_POST['profile_action'];

        if ($action === 'link_cip') {
            $cipCode = trim((string) ($_POST['cip_code_user'] ?? ''));
            if ($cipCode === '') {
                return ['type' => 'warning', 'text' => 'Ingresa un código CIP válido para verificar tu habilitación.'];
            }

            $colegiado = ColegiadosController::findByCip($cipCode);
            if (!$colegiado) {
                return ['type' => 'danger', 'text' => 'No se encontró ningún ingeniero registrado con el código CIP ' . $cipCode . '.'];
            }

            $payload = [
                'cip_code_user' => $colegiado->cip_code_colegiado,
            ];
            if (empty($user->dni_user) && !empty($colegiado->dni_colegiado)) {
                $payload['dni_user'] = $colegiado->dni_colegiado;
            }
            if (empty($user->specialty_user) && !empty($colegiado->chapter_colegiado)) {
                $payload['specialty_user'] = $colegiado->chapter_colegiado;
            }

            $res = CurlController::request(
                'users?id=' . $userId . '&nameId=id_user&token=' . urlencode($token) . '&table=users&suffix=user',
                'PUT',
                $payload
            );

            if (isset($res->status) && (int) $res->status === 200) {
                self::refreshSessionUser($userId, $token);
                ColegiadosController::clearCache();
                if (ColegiadosController::isHabilitado($colegiado)) {
                    $pct = (int) ($colegiado->discount_percent_colegiado ?? 20);
                    return [
                        'type' => 'success',
                        'text' => "¡Código CIP {$colegiado->cip_code_colegiado} vinculado! Estás HABILITADO (pago al {$colegiado->last_payment_date_colegiado}) y cuentas con {$pct}% de descuento automático en cada curso.",
                    ];
                }
                return [
                    'type' => 'warning',
                    'text' => "Código CIP {$colegiado->cip_code_colegiado} vinculado, pero figura como INHABILITADO o con pago vencido ({$colegiado->last_payment_date_colegiado}). Actualiza tu pago en el CIP para activar el 20% de descuento.",
                ];
            }

            return ['type' => 'danger', 'text' => 'No se pudo vincular el código CIP. Verifica tu sesión e inténtalo nuevamente.'];
        }

        if ($action === 'update_profile') {
            $name = trim((string) ($_POST['name_user'] ?? ''));
            $lastname = trim((string) ($_POST['lastname_user'] ?? ''));
            $cipCode = trim((string) ($_POST['cip_code_user'] ?? ''));
            $dni = trim((string) ($_POST['dni_user'] ?? ''));
            $phone = trim((string) ($_POST['phone_user'] ?? ''));
            $specialty = trim((string) ($_POST['specialty_user'] ?? ''));
            $bio = trim((string) ($_POST['bio_user'] ?? ''));
            $newPassword = (string) ($_POST['new_password'] ?? '');
            $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

            if ($name === '' || $lastname === '') {
                return ['type' => 'danger', 'text' => 'Nombres y apellidos son obligatorios.'];
            }

            $payload = [
                'name_user' => $name,
                'lastname_user' => $lastname,
                'cip_code_user' => $cipCode,
                'dni_user' => $dni,
                'phone_user' => $phone,
                'specialty_user' => $specialty,
                'bio_user' => $bio,
            ];

            if ($newPassword !== '') {
                if (strlen($newPassword) < 6) {
                    return ['type' => 'danger', 'text' => 'La nueva contraseña debe tener al menos 6 caracteres.'];
                }
                if ($newPassword !== $confirmPassword) {
                    return ['type' => 'danger', 'text' => 'Las contraseñas no coinciden.'];
                }
                $payload['password_user'] = $newPassword;
            }

            $res = CurlController::request(
                'users?id=' . $userId . '&nameId=id_user&token=' . urlencode($token) . '&table=users&suffix=user',
                'PUT',
                $payload
            );

            if (isset($res->status) && (int) $res->status === 200) {
                self::refreshSessionUser($userId, $token);
                ColegiadosController::clearCache();
                return ['type' => 'success', 'text' => '¡Tu perfil ha sido actualizado correctamente!'];
            }

            if (isset($res->status) && (int) $res->status === 303) {
                unset($_SESSION['academy_user']);
                return ['type' => 'warning', 'text' => 'Tu token de sesión expiró. Por favor vuelve a iniciar sesión.'];
            }

            return ['type' => 'danger', 'text' => 'No se pudo actualizar tu perfil. Inténtalo nuevamente.'];
        }

        return null;
    }

    public static function refreshSessionUser(int $userId, string $token): void
    {
        $res = CurlController::request(
            'users?select=id_user,rol_user,name_user,lastname_user,email_user,cip_code_user,dni_user,phone_user,specialty_user,bio_user,status_user,date_created_user&linkTo=id_user&equalTo=' . $userId,
            'GET'
        );

        if (isset($res->status) && (int) $res->status === 200 && !empty($res->results[0])) {
            $fresh = $res->results[0];
            $fresh->token_user = $token;
            $_SESSION['academy_user'] = $fresh;
        }
    }

    public static function logout(): void
    {
        unset($_SESSION['academy_user']);
        $_SESSION['flash_message'] = ['type' => 'info', 'text' => 'Has cerrado sesión correctamente.'];
        header('Location: /');
        exit;
    }
}
