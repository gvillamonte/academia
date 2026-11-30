<?php

require_once __DIR__ . '/curl.controller.php';

class ColegiadosController
{
    private static array $cache = [];

    public static function clearCache(): void
    {
        self::$cache = [];
    }

    public static function findByCip(string $cipCode): ?object
    {
        $cipCode = trim($cipCode);
        if ($cipCode === '') {
            return null;
        }

        $res = CurlController::request(
            'colegiados?linkTo=cip_code_colegiado&equalTo=' . urlencode($cipCode),
            'GET'
        );

        if (isset($res->status) && (int) $res->status === 200 && !empty($res->results[0])) {
            return $res->results[0];
        }

        return null;
    }

    public static function findByEmail(string $email): ?object
    {
        $email = trim($email);
        if ($email === '') {
            return null;
        }

        $res = CurlController::request(
            'colegiados?linkTo=email_colegiado&equalTo=' . urlencode($email),
            'GET'
        );

        if (isset($res->status) && (int) $res->status === 200 && !empty($res->results[0])) {
            return $res->results[0];
        }

        return null;
    }

    public static function isHabilitado(?object $colegiado): bool
    {
        if (!$colegiado) {
            return false;
        }

        $status = strtolower(trim((string) ($colegiado->status_colegiado ?? '')));
        $validUntil = trim((string) ($colegiado->valid_until_colegiado ?? ''));
        $today = date('Y-m-d');

        return $status === 'habilitado' && $validUntil !== '' && $validUntil >= $today;
    }

    public static function getUserBenefit(?object $user): array
    {
        $default = [
            'found' => false,
            'is_habilitado' => false,
            'discount_pct' => 0,
            'colegiado' => null,
            'status_label' => 'No vinculado',
            'last_payment_date' => null,
            'valid_until' => null,
        ];

        if (!$user) {
            $pendingCip = trim((string) ($_SESSION['pending_cip_code'] ?? ''));
            if ($pendingCip === '') {
                return $default;
            }
            $user = (object) [
                'id_user' => 0,
                'cip_code_user' => $pendingCip,
                'email_user' => '',
            ];
        }

        $cip = trim((string) ($user->cip_code_user ?? ''));
        $email = trim((string) ($user->email_user ?? ''));
        $cacheKey = ((int) ($user->id_user ?? 0)) . '|' . $cip . '|' . $email;

        if (isset(self::$cache[$cacheKey])) {
            return self::$cache[$cacheKey];
        }

        $colegiado = null;
        if ($cip !== '') {
            $colegiado = self::findByCip($cip);
        }
        if (!$colegiado && $email !== '') {
            $colegiado = self::findByEmail($email);
        }

        if (!$colegiado) {
            self::$cache[$cacheKey] = $default;
            return $default;
        }

        $habilitado = self::isHabilitado($colegiado);
        $pct = $habilitado ? (int) ($colegiado->discount_percent_colegiado ?? 20) : 0;
        if ($habilitado && $pct <= 0) {
            $pct = 20;
        }

        $result = [
            'found' => true,
            'is_habilitado' => $habilitado,
            'discount_pct' => $pct,
            'colegiado' => $colegiado,
            'status_label' => $habilitado ? 'Habilitado' : 'Inhabilitado / Pago vencido',
            'last_payment_date' => $colegiado->last_payment_date_colegiado ?? null,
            'valid_until' => $colegiado->valid_until_colegiado ?? null,
        ];

        self::$cache[$cacheKey] = $result;
        return $result;
    }

    public static function getCurrentUserBenefit(): array
    {
        $user = $_SESSION['academy_user'] ?? null;
        return self::getUserBenefit(is_object($user) ? $user : null);
    }
}
