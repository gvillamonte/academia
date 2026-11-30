<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/controllers/colegiados.controller.php';
require_once dirname(__DIR__) . '/controllers/curl.controller.php';

$cipCode = trim((string) ($_POST['cip_code'] ?? $_GET['cip_code'] ?? ''));
$action = trim((string) ($_POST['action'] ?? $_GET['action'] ?? 'validate'));

if ($cipCode === '') {
    echo json_encode([
        'ok' => false,
        'status' => 'empty',
        'is_habilitado' => false,
        'discount_pct' => 0,
        'message' => 'Ingresa un código CIP (ej. 12345678) para verificar tu beneficio.',
    ]);
    exit;
}

if (!preg_match('/^[0-9A-Za-z\-]{4,20}$/', $cipCode)) {
    echo json_encode([
        'ok' => false,
        'status' => 'invalid_format',
        'is_habilitado' => false,
        'discount_pct' => 0,
        'message' => 'Formato de código CIP inválido. Ingresa solo números (ej. 12345678).',
    ]);
    exit;
}

$col = ColegiadosController::findByCip($cipCode);

if (!$col) {
    echo json_encode([
        'ok' => false,
        'status' => 'not_found',
        'is_habilitado' => false,
        'discount_pct' => 0,
        'message' => 'No se encontró ningún ingeniero registrado con el código CIP ' . $cipCode . '.',
    ]);
    exit;
}

$habilitado = ColegiadosController::isHabilitado($col);
$pct = $habilitado ? (int) ($col->discount_percent_colegiado ?? 20) : 0;
if ($habilitado && $pct <= 0) {
    $pct = 20;
}

$name = trim((string) ($col->name_colegiado ?? ''));
$lastname = trim((string) ($col->lastname_colegiado ?? ''));
$fullname = trim($name . ' ' . $lastname);
$linked = false;

if ($action === 'apply' && $habilitado) {
    $_SESSION['pending_cip_code'] = $col->cip_code_colegiado;

    if (!empty($_SESSION['academy_user'])) {
        $user = $_SESSION['academy_user'];
        $userId = (int) ($user->id_user ?? 0);
        $token = (string) ($user->token_user ?? '');

        if ($userId > 0 && $token !== '') {
            $payload = ['cip_code_user' => $col->cip_code_colegiado];
            if (empty($user->dni_user) && !empty($col->dni_colegiado)) {
                $payload['dni_user'] = $col->dni_colegiado;
            }
            if (empty($user->specialty_user) && !empty($col->chapter_colegiado)) {
                $payload['specialty_user'] = $col->chapter_colegiado;
            }

            $put = CurlController::request(
                'users?id=' . $userId . '&nameId=id_user&token=' . urlencode($token) . '&table=users&suffix=user',
                'PUT',
                $payload
            );

            if (isset($put->status) && (int) $put->status === 200) {
                $user->cip_code_user = $col->cip_code_colegiado;
                if (isset($payload['dni_user'])) {
                    $user->dni_user = $payload['dni_user'];
                }
                if (isset($payload['specialty_user'])) {
                    $user->specialty_user = $payload['specialty_user'];
                }
                $_SESSION['academy_user'] = $user;
                ColegiadosController::clearCache();
                $linked = true;
            }
        }
    }
}

echo json_encode([
    'ok' => true,
    'status' => $habilitado ? 'habilitado' : 'inhabilitado',
    'is_habilitado' => $habilitado,
    'discount_pct' => $pct,
    'linked' => $linked,
    'cip' => $col->cip_code_colegiado,
    'name' => $name,
    'lastname' => $lastname,
    'fullname' => $fullname,
    'chapter' => $col->chapter_colegiado ?? '',
    'valid_until' => $col->valid_until_colegiado ?? '',
    'last_payment_date' => $col->last_payment_date_colegiado ?? '',
    'message' => $habilitado
        ? "¡Ingeniero CIP Habilitado! {$fullname} ({$col->chapter_colegiado}) — {$pct}% de descuento automático activado."
        : "Ingeniero encontrado ({$fullname}), pero su habilitación CIP figura vencida o inhabilitada. No aplica el 20% de descuento.",
]);
