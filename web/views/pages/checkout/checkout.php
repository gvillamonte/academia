<?php

$checkoutAlert = null;
$couponCode = strtoupper(trim((string) ($_POST['coupon_code'] ?? $_SESSION['academy_coupon'] ?? '')));
$discountPct = 0;

// 1. Aplicar código CIP directamente desde el checkout (20% de descuento automático)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_cip_checkout'])) {
    $cipInput = trim((string) ($_POST['checkout_cip_code'] ?? ''));
    if ($cipInput === '') {
        $checkoutAlert = ['type' => 'warning', 'text' => 'Ingresa tu código CIP para validar el 20% de descuento.'];
    } else {
        $col = ColegiadosController::findByCip($cipInput);
        if (!$col) {
            $checkoutAlert = ['type' => 'danger', 'text' => 'No encontramos el código CIP "' . $cipInput . '" en el padrón CIP. Prueba con 12345678 o 20260001.'];
        } elseif (!ColegiadosController::isHabilitado($col)) {
            $checkoutAlert = ['type' => 'warning', 'text' => 'Ingeniero encontrado (' . trim(($col->name_colegiado ?? '') . ' ' . ($col->lastname_colegiado ?? '')) . '), pero su estado CIP figura inhabilitado o vencido.'];
        } else {
            $_SESSION['pending_cip_code'] = $col->cip_code_colegiado;
            if ($currentUser && !empty($currentUser->id_user) && !empty($currentUser->token_user)) {
                $payload = ['cip_code_user' => $col->cip_code_colegiado];
                if (empty($currentUser->dni_user) && !empty($col->dni_colegiado)) {
                    $payload['dni_user'] = $col->dni_colegiado;
                }
                if (empty($currentUser->specialty_user) && !empty($col->chapter_colegiado)) {
                    $payload['specialty_user'] = $col->chapter_colegiado;
                }
                $put = CurlController::request(
                    'users?id=' . (int) $currentUser->id_user . '&nameId=id_user&token=' . urlencode((string) $currentUser->token_user) . '&table=users&suffix=user',
                    'PUT',
                    $payload
                );
                if (isset($put->status) && (int) $put->status === 200) {
                    $currentUser->cip_code_user = $col->cip_code_colegiado;
                    $_SESSION['academy_user'] = $currentUser;
                }
            }
            ColegiadosController::clearCache();
            $colegiadoBenefit = ColegiadosController::getUserBenefit(is_object($currentUser) ? $currentUser : null);
            $pctApplied = (int) ($colegiadoBenefit['discount_pct'] ?? 20);
            $checkoutAlert = [
                'type' => 'success',
                'text' => "¡Descuento Colegiado CIP (-{$pctApplied}%) activado! Ingeniero habilitado: " . trim(($col->name_colegiado ?? '') . ' ' . ($col->lastname_colegiado ?? '')) . ' (CIP ' . $col->cip_code_colegiado . ').',
            ];
        }
    }
}

// 2. Aplicar cupón promocional
if ($couponCode !== '') {
    $validCoupon = CoursesController::validateCoupon($couponCode);
    if ($validCoupon) {
        $discountPct = (int) ($validCoupon->discount_percent_coupon ?? 10);
        $_SESSION['academy_coupon'] = $validCoupon->code_coupon;
        $couponCode = $validCoupon->code_coupon;
    } elseif (isset($_POST['apply_coupon'])) {
        unset($_SESSION['academy_coupon']);
        $checkoutAlert = ['type' => 'warning', 'text' => 'El cupón ingresado no es válido o venció. Prueba con CIP2026 o BIENVENIDA15.'];
    }
} elseif (isset($_POST['apply_coupon'])) {
    unset($_SESSION['academy_coupon']);
}

// 3. Procesar método de pago ficticio + confirmación de matrícula
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_enrollment'])) {
    if (empty($cartCourses)) {
        $checkoutAlert = ['type' => 'warning', 'text' => 'Tu carrito está vacío. Agrega al menos un curso antes de pagar.'];
    } else {
        $afterCipSum = 0.0;
        foreach ($cartCourses as $c) {
            $afterCipSum += CoursesController::effectivePrice($c, $colegiadoBenefit);
        }
        $factor = 1 - ($discountPct / 100);
        $expectedTotal = max(0, round($afterCipSum * $factor, 2));

        $payMethod = trim((string) ($_POST['payment_method'] ?? 'card'));
        $paymentError = null;
        $paymentLabel = 'Matrícula gratuita';
        $paymentDetail = 'S/ 0.00';

        if ($expectedTotal > 0) {
            if ($payMethod === 'card') {
                $cardNumber = preg_replace('/\D/', '', (string) ($_POST['card_number'] ?? ''));
                $cardHolder = trim((string) ($_POST['card_holder'] ?? ''));
                $cardExpiry = trim((string) ($_POST['card_expiry'] ?? ''));
                $cardCvv = preg_replace('/\D/', '', (string) ($_POST['card_cvv'] ?? ''));

                if ($cardHolder === '' || strlen($cardNumber) < 13 || strlen($cardNumber) > 19 || !preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $cardExpiry) || strlen($cardCvv) < 3) {
                    $paymentError = 'Completa los datos de tu tarjeta (número de 16 dígitos, titular, vencimiento MM/AA y CVV) o usa el botón "Rellenar tarjeta de prueba".';
                } else {
                    $last4 = substr($cardNumber, -4);
                    $paymentLabel = 'Tarjeta de Crédito / Débito (Simulado)';
                    $paymentDetail = 'Terminada en •••• ' . $last4 . ' (' . $cardHolder . ')';
                }
            } elseif ($payMethod === 'yape') {
                $yapePhone = preg_replace('/\D/', '', (string) ($_POST['yape_phone'] ?? ''));
                $yapeCode = preg_replace('/\D/', '', (string) ($_POST['yape_code'] ?? ''));
                if (strlen($yapePhone) < 9 || strlen($yapeCode) < 4) {
                    $paymentError = 'Para pagar con Yape / Plin ingresa tu número de celular (9 dígitos) y el código de aprobación (ej. 123456).';
                } else {
                    $paymentLabel = 'Yape / Plin (Simulado)';
                    $paymentDetail = 'Cel. ' . $yapePhone . ' · Cód. ' . $yapeCode;
                }
            } elseif ($payMethod === 'transfer') {
                $transferOp = trim((string) ($_POST['transfer_operation'] ?? ''));
                if (strlen($transferOp) < 4) {
                    $paymentError = 'Ingresa un número de operación ficticio o de comprobante (mínimo 4 caracteres) para simular la transferencia.';
                } else {
                    $paymentLabel = 'Transferencia Bancaria BCP / Interbank (Simulado)';
                    $paymentDetail = 'N° Operación: ' . $transferOp;
                }
            } else {
                $paymentError = 'Selecciona un método de pago válido.';
            }
        } else {
            $payMethod = 'FREE';
        }

        if ($paymentError !== null) {
            $checkoutAlert = ['type' => 'danger', 'text' => $paymentError];
        } else {
            $res = CoursesController::enrollCart($cartCourses, $factor, [
                'method' => $payMethod,
                'label' => $paymentLabel,
                'detail' => $paymentDetail,
                'coupon_code' => $discountPct > 0 ? $couponCode : '',
                'discount_pct' => $discountPct,
            ]);
            if ($res['ok']) {
                unset($_SESSION['academy_coupon']);
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => $res['message']];
                echo '<script>window.location.href="/my-courses";</script>';
                return;
            }
            $checkoutAlert = ['type' => 'danger', 'text' => $res['message']];
        }
    }
}

include __DIR__ . '/modules/breadcrumb/breadcrumb.php';
include __DIR__ . '/modules/shopping-cart/shopping-cart.php';
