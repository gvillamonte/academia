<?php

class LoginController
{
    private const DEFAULT_API_BASE_URL = 'http://api.academy.com';
    private const DEFAULT_API_KEY = 'sfgfgdfhdfhdgfhrtwertwedsfasdfasde';

    /**
     * Valida los campos del formulario de inicio de sesión.
     *
     * @return array{valid: bool, errors: string[], sanitized: array{email: string, password: string}}
     */
    public static function validateCredentials(string $email, string $password): array
    {
        $cleanEmail = strtolower(trim($email));
        $errors = [];

        if ($cleanEmail === '') {
            $errors[] = 'El correo electrónico es obligatorio.';
        } elseif (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Ingresa un correo electrónico válido.';
        }

        if ($password === '') {
            $errors[] = 'La contraseña es obligatoria.';
        } elseif (strlen($password) < 6) {
            $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'sanitized' => [
                'email' => $cleanEmail,
                'password' => $password,
            ],
        ];
    }

    /**
     * Valida el correo para recuperación de contraseña.
     *
     * @return array{valid: bool, errors: string[], sanitized: array{email: string}}
     */
    public static function validateForgotPassword(string $email): array
    {
        $cleanEmail = strtolower(trim($email));
        $errors = [];

        if ($cleanEmail === '') {
            $errors[] = 'El correo electrónico es obligatorio.';
        } elseif (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Ingresa un correo electrónico válido.';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'sanitized' => [
                'email' => $cleanEmail,
            ],
        ];
    }

    /**
     * Genera u obtiene el token CSRF actual en sesión.
     */
    public static function getCsrfToken(?array &$sessionStorage = null): string
    {
        if ($sessionStorage === null) {
            if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
                session_start();
            }
            $sessionStorage = &$_SESSION;
        }

        if (empty($sessionStorage['csrf_token'])) {
            $sessionStorage['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $sessionStorage['csrf_token'];
    }

    /**
     * Verifica el token CSRF recibido en el formulario.
     */
    public static function verifyCsrfToken(?string $token, ?array $sessionStorage = null): bool
    {
        $storage = $sessionStorage ?? ($_SESSION ?? []);
        if (empty($token) || empty($storage['csrf_token'])) {
            return false;
        }

        return hash_equals((string) $storage['csrf_token'], (string) $token);
    }

    /**
     * Autentica al usuario contra el endpoint de login de api.academy.com.
     *
     * @param callable|null $httpClient Firma: fn(string $url, array $fields, array $headers): array{http_code: int, body: ?string, error: ?string}
     * @return array{status: string, message: string, errors: string[], user: ?array}
     */
    public static function authenticate(
        string $email,
        string $password,
        ?callable $httpClient = null,
        string $apiBaseUrl = self::DEFAULT_API_BASE_URL,
        string $apiKey = self::DEFAULT_API_KEY
    ): array {
        $validation = self::validateCredentials($email, $password);

        if (!$validation['valid']) {
            return [
                'status' => 'error',
                'message' => 'Por favor corrige los errores del formulario.',
                'errors' => $validation['errors'],
                'user' => null,
            ];
        }

        $url = rtrim($apiBaseUrl, '/') . '/users?login=true&suffix=user';
        $payload = [
            'email_user' => $validation['sanitized']['email'],
            'password_user' => $validation['sanitized']['password'],
        ];
        $headers = [
            'Authorization: ' . $apiKey,
        ];

        $client = $httpClient ?? [self::class, 'defaultHttpPost'];
        $response = $client($url, $payload, $headers);

        if (!empty($response['error']) || empty($response['body'])) {
            return [
                'status' => 'error',
                'message' => 'No se pudo conectar con el servidor de autenticación (api.academy.com).',
                'errors' => [],
                'user' => null,
            ];
        }

        $decoded = json_decode($response['body'], true);

        if (!is_array($decoded)) {
            return [
                'status' => 'error',
                'message' => 'Respuesta inválida del servidor de autenticación.',
                'errors' => [],
                'user' => null,
            ];
        }

        $apiStatus = (int) ($decoded['status'] ?? $response['http_code'] ?? 500);

        if ($apiStatus === 200 && !empty($decoded['results'][0])) {
            return [
                'status' => 'success',
                'message' => 'Inicio de sesión exitoso. Bienvenido a la plataforma.',
                'errors' => [],
                'user' => $decoded['results'][0],
            ];
        }

        $apiError = is_string($decoded['results'] ?? null) ? $decoded['results'] : '';

        if ($apiError === 'Wrong password') {
            $friendlyMessage = 'Contraseña incorrecta. Verifica tus credenciales.';
        } elseif ($apiError === 'Wrong email') {
            $friendlyMessage = 'No existe una cuenta registrada con ese correo electrónico.';
        } else {
            $friendlyMessage = 'No fue posible iniciar sesión. Verifica tus credenciales.';
        }

        return [
            'status' => 'error',
            'message' => $friendlyMessage,
            'errors' => [],
            'user' => null,
        ];
    }

    /**
     * Procesa el envío POST de los formularios de la página de login.
     *
     * @return array{status: string, message: string, errors: string[], email: string, activeForm: string, user: ?array}
     */
    public static function handleRequest(
        array $postData,
        ?callable $httpClient = null,
        ?array $sessionStorage = null
    ): array {
        $actionType = (string) ($postData['action_type'] ?? 'login');
        $email = trim((string) ($postData['email'] ?? ''));

        if ($sessionStorage !== null && !self::verifyCsrfToken($postData['csrf_token'] ?? null, $sessionStorage)) {
            return [
                'status' => 'error',
                'message' => 'La sesión del formulario expiró. Recarga la página e intenta nuevamente.',
                'errors' => [],
                'email' => $email,
                'activeForm' => $actionType === 'forgot_password' ? 'forgot_password' : 'login',
                'user' => null,
            ];
        }

        if ($actionType === 'forgot_password') {
            $validation = self::validateForgotPassword($email);
            if (!$validation['valid']) {
                return [
                    'status' => 'error',
                    'message' => 'Por favor corrige el correo electrónico.',
                    'errors' => $validation['errors'],
                    'email' => $email,
                    'activeForm' => 'forgot_password',
                    'user' => null,
                ];
            }

            return [
                'status' => 'success',
                'message' => 'Si el correo está registrado, recibirás instrucciones para restablecer tu contraseña.',
                'errors' => [],
                'email' => $validation['sanitized']['email'],
                'activeForm' => 'forgot_password',
                'user' => null,
            ];
        }

        $password = (string) ($postData['password'] ?? '');
        $authResult = self::authenticate($email, $password, $httpClient);

        return [
            'status' => $authResult['status'],
            'message' => $authResult['message'],
            'errors' => $authResult['errors'],
            'email' => $email,
            'activeForm' => 'login',
            'user' => $authResult['user'],
        ];
    }

    /**
     * Cliente HTTP POST por defecto usando cURL.
     *
     * @return array{http_code: int, body: ?string, error: ?string}
     */
    private static function defaultHttpPost(string $url, array $fields, array $headers): array
    {
        if (!function_exists('curl_init')) {
            return [
                'http_code' => 0,
                'body' => null,
                'error' => 'La extensión cURL de PHP no está habilitada.',
            ];
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($fields),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 3,
        ]);

        $body = curl_exec($curl);
        $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_errno($curl) ? curl_error($curl) : null;
        curl_close($curl);

        return [
            'http_code' => $httpCode,
            'body' => $body === false ? null : (string) $body,
            'error' => $error,
        ];
    }
}
