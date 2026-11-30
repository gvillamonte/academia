<!-- =====================================
Formulario de Registro con Validación CIP en Tiempo Real (-20%)
====================================== -->

<?php
$redirectTarget = !empty($_GET['redirect']) && str_starts_with((string) $_GET['redirect'], '/')
    ? (string) $_GET['redirect']
    : (!empty($_POST['redirect_to']) && str_starts_with((string) $_POST['redirect_to'], '/') ? (string) $_POST['redirect_to'] : '');
$prefillCip = trim((string) ($_POST['reg_cip_code'] ?? $_SESSION['pending_cip_code'] ?? ''));
?>

<section class="category-course-list-area mt-4 pt-1 pb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if (!empty($authAlert)): ?>
                    <div class="alert alert-<?php echo TemplateController::h($authAlert['type']); ?>">
                        <?php echo TemplateController::h($authAlert['text']); ?>
                    </div>
                <?php endif; ?>

                <div class="user-dashboard-box mt-3">
                    <div class="user-dashboard-content w-100 register-form">
                        <div class="content-title-box">
                            <div class="title">Crear cuenta en Academia CIP</div>
                            <div class="subtitle">Regístrate gratis. Si eres Ingeniero Colegiado CIP habilitado, activa tu <strong>20% de descuento</strong> al instante.</div>
                        </div>

                        <form action="/register<?php echo $redirectTarget !== '' ? '?redirect=' . urlencode($redirectTarget) : ''; ?>" method="post" id="registerForm">
                            <?php if ($redirectTarget !== ''): ?>
                                <input type="hidden" name="redirect_to" value="<?php echo TemplateController::h($redirectTarget); ?>">
                            <?php endif; ?>

                            <div class="content-box">
                                <!-- Bloque Intuitivo de Descuento CIP (-20%) -->
                                <div class="card mb-4 border" style="border-left: 4px solid #6C0E10 !important; background: #fcfcfc;">
                                    <div class="card-body py-3">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                                            <label class="font-weight-bold mb-0" for="registration-cip" style="color:#6C0E10;">
                                                <i class="fas fa-award mr-1"></i> ¿Eres Ingeniero Colegiado CIP? Obtén 20% de descuento
                                            </label>
                                            <span class="badge badge-dark">Opcional</span>
                                        </div>
                                        <p class="small text-muted mb-2">
                                            Ingresa tu código CIP y haz clic en <strong>Verificar CIP</strong>. Si estás habilitado, autocompletaremos tus datos y activaremos el <strong>20% de descuento automático</strong> en todos tus cursos.
                                        </p>
                                        <div class="input-group">
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="reg_cip_code"
                                                id="registration-cip"
                                                placeholder="Ingresa tu código CIP (ej. 12345678 o 20260001)"
                                                value="<?php echo TemplateController::h($prefillCip); ?>"
                                                autocomplete="off"
                                            >
                                            <div class="input-group-append">
                                                <button type="button" class="btn" id="btnVerifyCipReg">
                                                    <i class="fas fa-search mr-1"></i> Verificar CIP
                                                </button>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted mt-1">
                                            Códigos CIP habilitados de prueba: <code>12345678</code>, <code>20260001</code>, <code>20260002</code>.
                                        </small>
                                        <div id="cipVerifyResultReg" class="mt-2" style="display:none;"></div>
                                    </div>
                                </div>

                                <div class="basic-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label" for="first_name">
                                                    <i class="fas fa-user mr-1"></i> Nombres:
                                                </label>
                                                <input type="text" class="form-control" name="reg_first_name" id="first_name"
                                                    placeholder="Tus nombres"
                                                    value="<?php echo TemplateController::h($_POST['reg_first_name'] ?? ''); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label" for="last_name">
                                                    <i class="fas fa-user mr-1"></i> Apellidos:
                                                </label>
                                                <input type="text" class="form-control" name="reg_last_name" id="last_name"
                                                    placeholder="Tus apellidos"
                                                    value="<?php echo TemplateController::h($_POST['reg_last_name'] ?? ''); ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label" for="registration-email">
                                            <i class="fas fa-envelope mr-1"></i> Correo electrónico:
                                        </label>
                                        <input type="email" class="form-control" name="reg_email" id="registration-email"
                                            placeholder="correo@ejemplo.com"
                                            value="<?php echo TemplateController::h($_POST['reg_email'] ?? ''); ?>" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label" for="registration-password">
                                            <i class="fas fa-lock mr-1"></i> Contraseña (mínimo 6 caracteres):
                                        </label>
                                        <input type="password" class="form-control" name="reg_password" id="registration-password"
                                            placeholder="Crea una contraseña segura" minlength="6" required>
                                    </div>
                                </div>
                            </div>

                            <div class="content-update-box">
                                <button type="submit" class="btn btn-block btn-lg" id="btnSubmitRegister">
                                    <i class="fas fa-user-plus mr-1"></i> Crear cuenta e ingresar
                                </button>
                            </div>

                            <div class="account-have text-center mt-3">
                                ¿Ya tienes una cuenta?
                                <a href="/login<?php echo $redirectTarget !== '' ? '?redirect=' . urlencode($redirectTarget) : ''; ?>" class="font-weight-bold">
                                    Inicia sesión aquí
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var cipInput = document.getElementById('registration-cip');
    var btnVerify = document.getElementById('btnVerifyCipReg');
    var resultBox = document.getElementById('cipVerifyResultReg');
    var firstNameInput = document.getElementById('first_name');
    var lastNameInput = document.getElementById('last_name');
    var submitBtn = document.getElementById('btnSubmitRegister');

    if (!cipInput || !btnVerify || !resultBox) return;

    function verifyCipCode() {
        var code = cipInput.value.trim();
        if (!code) {
            resultBox.style.display = 'none';
            submitBtn.innerHTML = '<i class="fas fa-user-plus mr-1"></i> Crear cuenta e ingresar';
            return;
        }

        resultBox.style.display = 'block';
        resultBox.className = 'alert alert-light border small py-2 px-3 mt-2 mb-0';
        resultBox.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Consultando padrón CIP...';

        var formData = new FormData();
        formData.append('cip_code', code);
        formData.append('action', 'validate');

        fetch('/ajax/cip.ajax.php', { method: 'POST', body: formData })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.is_habilitado) {
                    resultBox.className = 'alert alert-success small py-2 px-3 mt-2 mb-0';
                    resultBox.innerHTML =
                        '<div class="font-weight-bold"><i class="fas fa-check-circle mr-1"></i> ¡CIP HABILITADO! — ' + data.discount_pct + '% DE DESCUENTO ACTIVO</div>' +
                        '<div><strong>Ingeniero:</strong> ' + data.fullname + ' · <strong>Capítulo:</strong> ' + (data.chapter || 'CIP') + ' · <strong>Vigente hasta:</strong> ' + data.valid_until + '</div>';
                    if (firstNameInput && !firstNameInput.value.trim() && data.name) {
                        firstNameInput.value = data.name;
                    }
                    if (lastNameInput && !lastNameInput.value.trim() && data.lastname) {
                        lastNameInput.value = data.lastname;
                    }
                    submitBtn.innerHTML = '<i class="fas fa-award mr-1"></i> Crear cuenta con ' + data.discount_pct + '% de descuento CIP';
                } else if (data.status === 'inhabilitado') {
                    resultBox.className = 'alert alert-warning small py-2 px-3 mt-2 mb-0';
                    resultBox.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> ' + data.message;
                    submitBtn.innerHTML = '<i class="fas fa-user-plus mr-1"></i> Crear cuenta e ingresar';
                } else {
                    resultBox.className = 'alert alert-danger small py-2 px-3 mt-2 mb-0';
                    resultBox.innerHTML = '<i class="fas fa-times-circle mr-1"></i> ' + (data.message || 'Código CIP no encontrado.');
                    submitBtn.innerHTML = '<i class="fas fa-user-plus mr-1"></i> Crear cuenta e ingresar';
                }
            })
            .catch(function () {
                resultBox.className = 'alert alert-danger small py-2 px-3 mt-2 mb-0';
                resultBox.innerHTML = 'No se pudo consultar el padrón CIP en este momento.';
            });
    }

    btnVerify.addEventListener('click', verifyCipCode);

    var debounceTimer = null;
    cipInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        var val = cipInput.value.trim();
        if (val.length >= 8) {
            debounceTimer = setTimeout(verifyCipCode, 350);
        } else if (val.length === 0) {
            resultBox.style.display = 'none';
            submitBtn.innerHTML = '<i class="fas fa-user-plus mr-1"></i> Crear cuenta e ingresar';
        }
    });

    if (cipInput.value.trim().length >= 6) {
        verifyCipCode();
    }
})();
</script>
