<!-- =====================================
Carrito de Compras, Descuento CIP (-20%) y Pasarela de Pago Simulada
====================================== -->

<?php
    $regularSubtotal = 0.0;
    $afterCipSubtotal = 0.0;
    foreach ($cartCourses as $c) {
        $regularSubtotal += CoursesController::basePrice($c);
        $afterCipSubtotal += CoursesController::effectivePrice($c, $colegiadoBenefit);
    }
    $cipDiscountAmount = max(0, round($regularSubtotal - $afterCipSubtotal, 2));
    $hasCipBenefit = !empty($colegiadoBenefit['is_habilitado']) && $cipDiscountAmount > 0;
    $couponDiscountAmount = round($afterCipSubtotal * ($discountPct / 100), 2);
    $finalTotal = max(0, round($afterCipSubtotal - $couponDiscountAmount, 2));
    $selectedPayMethod = (string) ($_POST['payment_method'] ?? 'card');
?>

<section class="category-course-list-area mt-4 pt-1 pb-5">
    <div class="container">
        <?php if (!empty($checkoutAlert)): ?>
            <div class="alert alert-<?php echo TemplateController::h($checkoutAlert['type']); ?>">
                <?php echo TemplateController::h($checkoutAlert['text']); ?>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <!-- Columna Izquierda: Cursos + Método de Pago Simulado -->
            <div class="col-lg-7 mb-4">
                <div class="user-dashboard-box mt-2 bg-white mb-4">
                    <div class="p-4">
                        <h3 class="mb-4 font-weight-bold" style="color: #2C2F36;">
                            Cursos en tu carrito (<?php echo count($cartCourses); ?>)
                        </h3>

                        <?php if (empty($cartCourses)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-cart fa-3x mb-3" style="color: #6C0E10;"></i>
                                <h5>Tu carrito está vacío</h5>
                                <p class="text-muted">Explora nuestro catálogo y elige los cursos que impulsarán tu carrera.</p>
                                <a href="/courses" class="btn">Explorar cursos</a>
                            </div>
                        <?php else: ?>
                            <div class="row border-bottom pb-2 mb-3 font-weight-bold text-muted">
                                <div class="col-md-8">Curso</div>
                                <div class="col-md-4 text-right">Precio</div>
                            </div>

                            <?php foreach ($cartCourses as $item): ?>
                                <?php
                                    $baseItem = CoursesController::basePrice($item);
                                    $eff = CoursesController::effectivePrice($item, $colegiadoBenefit);
                                    $orig = max((float) ($item->price_course ?? 0), $baseItem);
                                    $itemHasCip = !empty($colegiadoBenefit['is_habilitado']) && $baseItem > 0 && $eff < $baseItem;
                                ?>
                                <div class="row border-bottom pb-3 mb-3 align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-start">
                                            <img
                                                src="<?php echo TemplateController::h($item->image_course); ?>"
                                                alt="<?php echo TemplateController::h($item->title_course); ?>"
                                                class="img-fluid mr-3 rounded"
                                                style="width: 110px; height: 74px; object-fit: cover;"
                                            >
                                            <div>
                                                <h6 class="mb-1 font-weight-bold">
                                                    <a href="/course/<?php echo urlencode($item->url_course); ?>" style="color: #2C2F36;">
                                                        <?php echo TemplateController::h($item->title_course); ?>
                                                    </a>
                                                </h6>
                                                <p class="text-muted small mb-1">
                                                    <?php echo TemplateController::h($item->instructor_course); ?>
                                                </p>
                                                <?php if ($itemHasCip): ?>
                                                    <span class="badge badge-success" style="font-size: 11px;">
                                                        <i class="fas fa-award mr-1"></i>Colegiado CIP -<?php echo (int) $colegiadoBenefit['discount_pct']; ?>%
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-2 mt-md-0">
                                        <div class="d-flex justify-content-end align-items-center">
                                            <div class="text-right mr-3">
                                                <span class="h5 font-weight-bold mb-0" style="color: #6C0E10;">
                                                    <?php echo TemplateController::formatPrice($eff); ?>
                                                </span>
                                                <?php if ($orig > $eff && $eff > 0): ?>
                                                    <div class="small text-muted" style="text-decoration: line-through;">
                                                        <?php echo TemplateController::formatPrice($orig); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-cip"
                                                onclick="removeFromCart(<?php echo (int) $item->id_course; ?>)"
                                                title="Quitar del carrito"
                                            >
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Pasarela de Pago Ficticia (cuando el usuario está logueado y hay cursos) -->
                <?php if ($currentUser && !empty($cartCourses)): ?>
                    <div class="card shadow-sm bg-white" style="border-top: 4px solid #111111;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                                <h4 class="font-weight-bold mb-0" style="color:#2C2F36;">
                                    <i class="fas fa-lock mr-2" style="color:#6C0E10;"></i>Método de pago
                                </h4>
                                <span class="badge badge-warning text-dark">
                                    <i class="fas fa-flask mr-1"></i>Entorno de pago simulado (sin cobro real)
                                </span>
                            </div>

                            <form method="post" action="/checkout" id="simulatedPaymentForm">
                                <input type="hidden" name="confirm_enrollment" value="1">
                                <?php if ($discountPct > 0): ?>
                                    <input type="hidden" name="coupon_code" value="<?php echo TemplateController::h($couponCode); ?>">
                                <?php endif; ?>

                                <?php if ($finalTotal <= 0): ?>
                                    <input type="hidden" name="payment_method" value="FREE">
                                    <div class="alert alert-success">
                                        <i class="fas fa-gift mr-1"></i>
                                        El total a pagar es <strong>S/ 0.00 (Gratuito)</strong>. Puedes confirmar tu matrícula de inmediato.
                                    </div>
                                <?php else: ?>
                                    <!-- Selector de método -->
                                    <div class="row mb-3">
                                        <div class="col-md-4 mb-2">
                                            <label class="card p-3 mb-0 h-100 payment-option-card" style="cursor:pointer; border: 2px solid <?php echo $selectedPayMethod === 'card' ? '#6C0E10' : '#dee2e6'; ?>;">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="payCard" name="payment_method" value="card" class="custom-control-input" <?php echo $selectedPayMethod === 'card' ? 'checked' : ''; ?>>
                                                    <label class="custom-control-label font-weight-bold" for="payCard">
                                                        <i class="fas fa-credit-card mr-1" style="color:#6C0E10;"></i> Tarjeta
                                                    </label>
                                                </div>
                                                <small class="text-muted mt-1">Visa / Mastercard</small>
                                            </label>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="card p-3 mb-0 h-100 payment-option-card" style="cursor:pointer; border: 2px solid <?php echo $selectedPayMethod === 'yape' ? '#6C0E10' : '#dee2e6'; ?>;">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="payYape" name="payment_method" value="yape" class="custom-control-input" <?php echo $selectedPayMethod === 'yape' ? 'checked' : ''; ?>>
                                                    <label class="custom-control-label font-weight-bold" for="payYape">
                                                        <i class="fas fa-mobile-alt mr-1" style="color:#6C0E10;"></i> Yape / Plin
                                                    </label>
                                                </div>
                                                <small class="text-muted mt-1">Aprobación inmediata</small>
                                            </label>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="card p-3 mb-0 h-100 payment-option-card" style="cursor:pointer; border: 2px solid <?php echo $selectedPayMethod === 'transfer' ? '#6C0E10' : '#dee2e6'; ?>;">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="payTransfer" name="payment_method" value="transfer" class="custom-control-input" <?php echo $selectedPayMethod === 'transfer' ? 'checked' : ''; ?>>
                                                    <label class="custom-control-label font-weight-bold" for="payTransfer">
                                                        <i class="fas fa-university mr-1" style="color:#6C0E10;"></i> Transferencia
                                                    </label>
                                                </div>
                                                <small class="text-muted mt-1">BCP / Interbank</small>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Panel Tarjeta -->
                                    <div id="panelPayCard" class="border rounded p-3 mb-3 bg-light" style="<?php echo $selectedPayMethod === 'card' ? '' : 'display:none;'; ?>">
                                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                                            <span class="font-weight-bold text-dark"><i class="fab fa-cc-visa mr-1"></i><i class="fab fa-cc-mastercard mr-2"></i>Datos de tarjeta ficticia</span>
                                            <button type="button" class="btn btn-sm btn-outline-cip" id="btnAutofillTestCard">
                                                <i class="fas fa-magic mr-1"></i> Rellenar tarjeta de prueba
                                            </button>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold mb-1" for="card_holder">Titular de la tarjeta</label>
                                            <input type="text" class="form-control" name="card_holder" id="card_holder"
                                                placeholder="Nombre como figura en la tarjeta"
                                                value="<?php echo TemplateController::h($_POST['card_holder'] ?? trim(($currentUser->name_user ?? '') . ' ' . ($currentUser->lastname_user ?? ''))); ?>">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="small font-weight-bold mb-1" for="card_number">Número de tarjeta</label>
                                            <input type="text" class="form-control" name="card_number" id="card_number" maxlength="19"
                                                placeholder="4532 1234 5678 9010"
                                                value="<?php echo TemplateController::h($_POST['card_number'] ?? ''); ?>">
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group mb-0">
                                                    <label class="small font-weight-bold mb-1" for="card_expiry">Vencimiento (MM/AA)</label>
                                                    <input type="text" class="form-control" name="card_expiry" id="card_expiry" maxlength="5"
                                                        placeholder="12/28"
                                                        value="<?php echo TemplateController::h($_POST['card_expiry'] ?? ''); ?>">
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group mb-0">
                                                    <label class="small font-weight-bold mb-1" for="card_cvv">CVV</label>
                                                    <input type="password" class="form-control" name="card_cvv" id="card_cvv" maxlength="4"
                                                        placeholder="123"
                                                        value="<?php echo TemplateController::h($_POST['card_cvv'] ?? ''); ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Panel Yape / Plin -->
                                    <div id="panelPayYape" class="border rounded p-3 mb-3 bg-light" style="<?php echo $selectedPayMethod === 'yape' ? '' : 'display:none;'; ?>">
                                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                                            <span class="font-weight-bold text-dark"><i class="fas fa-qrcode mr-1" style="color:#6C0E10;"></i>Pago rápido con Yape / Plin (Simulado)</span>
                                            <button type="button" class="btn btn-sm btn-outline-cip" id="btnAutofillYape">
                                                <i class="fas fa-magic mr-1"></i> Rellenar datos de prueba
                                            </button>
                                        </div>
                                        <p class="small text-muted mb-2">
                                            Yapea <strong><?php echo TemplateController::formatPrice($finalTotal); ?></strong> al número oficial ficticio <strong>984 000 123 (Academia CIP)</strong> e ingresa tu código de aprobación:
                                        </p>
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <label class="small font-weight-bold mb-1" for="yape_phone">Tu número de celular (9 dígitos)</label>
                                                <input type="text" class="form-control" name="yape_phone" id="yape_phone" maxlength="9"
                                                    placeholder="987654321"
                                                    value="<?php echo TemplateController::h($_POST['yape_phone'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="small font-weight-bold mb-1" for="yape_code">Código de aprobación (6 dígitos)</label>
                                                <input type="text" class="form-control" name="yape_code" id="yape_code" maxlength="6"
                                                    placeholder="123456"
                                                    value="<?php echo TemplateController::h($_POST['yape_code'] ?? ''); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Panel Transferencia -->
                                    <div id="panelPayTransfer" class="border rounded p-3 mb-3 bg-light" style="<?php echo $selectedPayMethod === 'transfer' ? '' : 'display:none;'; ?>">
                                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                                            <span class="font-weight-bold text-dark"><i class="fas fa-university mr-1" style="color:#6C0E10;"></i>Transferencia Bancaria (Simulada)</span>
                                            <button type="button" class="btn btn-sm btn-outline-cip" id="btnAutofillTransfer">
                                                <i class="fas fa-magic mr-1"></i> Generar N° de operación
                                            </button>
                                        </div>
                                        <div class="small text-muted mb-2">
                                            <strong>BCP Soles:</strong> 285-99001122-0-45 · <strong>CCI:</strong> 002-285-009900112245-18 (Academia CIP)
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold mb-1" for="transfer_operation">Número de operación bancaria</label>
                                            <input type="text" class="form-control" name="transfer_operation" id="transfer_operation"
                                                placeholder="Ej. OP-2026-88412"
                                                value="<?php echo TemplateController::h($_POST['transfer_operation'] ?? ''); ?>">
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <button type="submit" class="btn btn-block btn-lg" id="btnPayAndEnroll">
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    <?php echo $finalTotal > 0
                                        ? 'Pagar ' . TemplateController::formatPrice($finalTotal) . ' y Matricularme'
                                        : 'Confirmar matrícula gratuita'; ?>
                                </button>
                                <p class="small text-muted text-center mt-2 mb-0">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    Al confirmar se registra tu orden de pago, comprobante y acceso inmediato al temario en <strong>Mis cursos</strong>.
                                </p>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Columna Derecha: Resumen + Descuento CIP (-20%) + Cupón -->
            <div class="col-lg-5">
                <div class="card shadow-sm mt-2" style="border-top: 4px solid #6C0E10;">
                    <div class="card-body p-4">
                        <h5 class="mb-3 font-weight-bold" style="color: #2C2F36;">Resumen de matrícula</h5>

                        <!-- Bloque directo para aplicar Descuento CIP -20% en el Checkout -->
                        <?php if ($hasCipBenefit): ?>
                            <div class="alert alert-success small py-2 px-3 mb-3">
                                <div class="font-weight-bold">
                                    <i class="fas fa-award mr-1"></i>
                                    Descuento Colegiado CIP (-<?php echo (int) $colegiadoBenefit['discount_pct']; ?>%) ACTIVADO
                                </div>
                                <div>
                                    CIP <?php echo TemplateController::h($colegiadoBenefit['colegiado']->cip_code_colegiado ?? ''); ?> ·
                                    <?php echo TemplateController::h(trim(($colegiadoBenefit['colegiado']->name_colegiado ?? '') . ' ' . ($colegiadoBenefit['colegiado']->lastname_colegiado ?? ''))); ?>
                                </div>
                            </div>
                        <?php elseif ($regularSubtotal > 0): ?>
                            <div class="border rounded p-3 mb-3" style="background:#fcfcfc; border-left: 4px solid #6C0E10 !important;">
                                <div class="font-weight-bold small mb-1" style="color:#6C0E10;">
                                    <i class="fas fa-id-card mr-1"></i> ¿Eres Ingeniero CIP? Aplica tu 20% de descuento aquí
                                </div>
                                <form method="post" action="/checkout">
                                    <div class="input-group input-group-sm">
                                        <input
                                            type="text"
                                            name="checkout_cip_code"
                                            class="form-control"
                                            placeholder="Código CIP (ej. 12345678)"
                                            value="<?php echo TemplateController::h($_POST['checkout_cip_code'] ?? ''); ?>"
                                        >
                                        <div class="input-group-append">
                                            <button class="btn" type="submit" name="apply_cip_checkout" value="1">
                                                Aplicar -20%
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <small class="text-muted d-block mt-1">
                                    Verifica tu habilitación CIP al instante y descuenta el 20% del total.
                                </small>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="font-weight-bold"><?php echo TemplateController::formatPrice($regularSubtotal); ?></span>
                        </div>

                        <?php if ($hasCipBenefit): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>
                                    <i class="fas fa-award mr-1"></i>
                                    Descuento CIP (-<?php echo (int) $colegiadoBenefit['discount_pct']; ?>%)
                                </span>
                                <span class="font-weight-bold">- <?php echo TemplateController::formatPrice($cipDiscountAmount); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($discountPct > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Cupón (<?php echo TemplateController::h($couponCode); ?> - <?php echo (int) $discountPct; ?>%)</span>
                                <span class="font-weight-bold">- <?php echo TemplateController::formatPrice($couponDiscountAmount); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between mb-4 pb-3 border-bottom">
                            <span class="font-weight-bold">Total a pagar</span>
                            <span class="h4 font-weight-bold mb-0" style="color: #6C0E10;">
                                <?php echo TemplateController::formatPrice($finalTotal); ?>
                            </span>
                        </div>

                        <!-- Cupón adicional -->
                        <form method="post" action="/checkout" class="mb-3">
                            <label class="small text-muted mb-1">¿Tienes un cupón promocional adicional?</label>
                            <div class="input-group">
                                <input
                                    type="text"
                                    name="coupon_code"
                                    class="form-control"
                                    value="<?php echo TemplateController::h($couponCode); ?>"
                                    placeholder="Cupón (ej. CIP2026)"
                                >
                                <div class="input-group-append">
                                    <button class="btn" type="submit" name="apply_coupon" value="1">Aplicar</button>
                                </div>
                            </div>
                        </form>

                        <?php if (!$currentUser): ?>
                            <a href="/register?redirect=/checkout" class="btn btn-block btn-lg mb-2">
                                <i class="fas fa-user-plus mr-1"></i> Registrarme <?php echo $hasCipBenefit ? 'con -20% CIP' : 'y pagar'; ?>
                            </a>
                            <a href="/login?redirect=/checkout" class="btn btn-outline-cip btn-block">
                                <i class="fas fa-sign-in-alt mr-1"></i> Ya tengo cuenta — Iniciar sesión
                            </a>
                        <?php elseif (!empty($cartCourses)): ?>
                            <div class="small text-muted text-center">
                                <i class="fas fa-arrow-left mr-1"></i> Completa los datos de pago a la izquierda para finalizar tu inscripción.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var radios = document.querySelectorAll('input[name="payment_method"]');
    var panels = {
        card: document.getElementById('panelPayCard'),
        yape: document.getElementById('panelPayYape'),
        transfer: document.getElementById('panelPayTransfer')
    };

    function syncPanels() {
        var selected = 'card';
        radios.forEach(function (r) {
            var card = r.closest('.payment-option-card');
            if (r.checked) {
                selected = r.value;
                if (card) card.style.borderColor = '#6C0E10';
            } else if (card) {
                card.style.borderColor = '#dee2e6';
            }
        });
        Object.keys(panels).forEach(function (k) {
            if (panels[k]) panels[k].style.display = (k === selected) ? '' : 'none';
        });
    }

    radios.forEach(function (r) { r.addEventListener('change', syncPanels); });

    var cardInput = document.getElementById('card_number');
    if (cardInput) {
        cardInput.addEventListener('input', function () {
            var digits = this.value.replace(/\D/g, '').slice(0, 16);
            this.value = digits.replace(/(.{4})/g, '$1 ').trim();
        });
    }

    var expInput = document.getElementById('card_expiry');
    if (expInput) {
        expInput.addEventListener('input', function () {
            var digits = this.value.replace(/\D/g, '').slice(0, 4);
            this.value = digits.length >= 3 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
        });
    }

    var btnCard = document.getElementById('btnAutofillTestCard');
    if (btnCard) {
        btnCard.addEventListener('click', function () {
            document.getElementById('card_number').value = '4532 1234 5678 9010';
            document.getElementById('card_expiry').value = '12/28';
            document.getElementById('card_cvv').value = '458';
        });
    }

    var btnYape = document.getElementById('btnAutofillYape');
    if (btnYape) {
        btnYape.addEventListener('click', function () {
            document.getElementById('yape_phone').value = '984123456';
            document.getElementById('yape_code').value = String(Math.floor(100000 + Math.random() * 900000));
        });
    }

    var btnTransf = document.getElementById('btnAutofillTransfer');
    if (btnTransf) {
        btnTransf.addEventListener('click', function () {
            document.getElementById('transfer_operation').value = 'OP-' + new Date().getFullYear() + '-' + Math.floor(10000 + Math.random() * 90000);
        });
    }

    var payForm = document.getElementById('simulatedPaymentForm');
    var payBtn = document.getElementById('btnPayAndEnroll');
    if (payForm && payBtn) {
        payForm.addEventListener('submit', function () {
            payBtn.disabled = true;
            payBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Procesando pago simulado...';
        });
    }
})();
</script>
