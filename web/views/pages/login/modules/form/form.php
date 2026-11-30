<?php
$activeForm = $loginResult['activeForm'] ?? 'login';
$submittedEmail = htmlspecialchars($loginResult['email'] ?? '', ENT_QUOTES, 'UTF-8');
$csrfValue = htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8');
$showLogin = $activeForm !== 'forgot_password';
?>
        <!-- =====================================
        Formulario de Inicio de Sesión y Recuperación
        ====================================== -->

        <section class="category-course-list-area mt-4 pt-1">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="user-dashboard-box mt-3">

                            <!-- Formulario: Iniciar Sesión -->
                            <div class="user-dashboard-content w-100 login-form <?php echo $showLogin ? '' : 'hidden'; ?>">
                                <div class="content-title-box">
                                    <div class="title">Iniciar Sesión</div>
                                    <div class="subtitle">Ingresa tu correo y contraseña para acceder a tus cursos.</div>
                                </div>

                                <?php if (!empty($loginResult) && $showLogin): ?>
                                    <div class="px-4 pt-3">
                                        <div class="alert <?php echo $loginResult['status'] === 'success' ? 'alert-success' : 'alert-danger'; ?>" role="alert" data-cy="login-alert">
                                            <strong><?php echo htmlspecialchars($loginResult['message'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <?php if (!empty($loginResult['errors'])): ?>
                                                <ul class="mb-0 mt-2">
                                                    <?php foreach ($loginResult['errors'] as $error): ?>
                                                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <form action="/login" method="post" id="loginForm" data-cy="login-form" novalidate>
                                    <input type="hidden" name="action_type" value="login">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfValue; ?>">

                                    <div class="content-box">
                                        <div class="basic-group">
                                            <div class="mb-3">
                                                <label class="form-label" for="login-email">
                                                    <span class="input-field-icon"><i class="fas fa-envelope"></i></span> Correo electrónico:
                                                </label>
                                                <input
                                                    type="email"
                                                    class="form-control"
                                                    name="email"
                                                    id="login-email"
                                                    data-cy="login-email"
                                                    placeholder="ejemplo@correo.com"
                                                    value="<?php echo $showLogin ? $submittedEmail : ''; ?>"
                                                    autocomplete="email"
                                                    required
                                                >
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="login-password">
                                                    <span class="input-field-icon"><i class="fas fa-lock"></i></span> Contraseña:
                                                </label>
                                                <div class="input-group">
                                                    <input
                                                        type="password"
                                                        class="form-control"
                                                        name="password"
                                                        id="login-password"
                                                        data-cy="login-password"
                                                        placeholder="Ingresa tu contraseña"
                                                        autocomplete="current-password"
                                                        minlength="6"
                                                        required
                                                    >
                                                    <div class="input-group-append">
                                                        <button
                                                            type="button"
                                                            class="btn btn-outline-secondary"
                                                            id="toggle-login-password"
                                                            data-cy="toggle-password"
                                                            aria-label="Mostrar u ocultar contraseña"
                                                            onclick="togglePasswordVisibility('login-password', this)"
                                                        >
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-update-box">
                                        <button type="submit" class="btn" data-cy="login-submit">Iniciar Sesión</button>
                                    </div>
                                    <div class="forgot-pass text-center">
                                        <span>¿Olvidaste tus datos?</span>
                                        <a href="#forgot-password" data-cy="link-forgot" onclick="event.preventDefault(); toggleForm('forgot_password');">
                                            Recuperar contraseña
                                        </a>
                                    </div>
                                    <div class="account-have text-center">
                                        ¿Aún no tienes una cuenta? <a href="/register" data-cy="link-register">Regístrate aquí</a>
                                    </div>
                                </form>
                            </div>

                            <!-- Formulario: Recuperar Contraseña -->
                            <div class="user-dashboard-content w-100 forgot-password-form <?php echo $showLogin ? 'hidden' : ''; ?>">
                                <div class="content-title-box">
                                    <div class="title">Recuperar Contraseña</div>
                                    <div class="subtitle">Ingresa tu correo registrado para restablecer tu acceso.</div>
                                </div>

                                <?php if (!empty($loginResult) && !$showLogin): ?>
                                    <div class="px-4 pt-3">
                                        <div class="alert <?php echo $loginResult['status'] === 'success' ? 'alert-success' : 'alert-danger'; ?>" role="alert" data-cy="forgot-alert">
                                            <strong><?php echo htmlspecialchars($loginResult['message'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <?php if (!empty($loginResult['errors'])): ?>
                                                <ul class="mb-0 mt-2">
                                                    <?php foreach ($loginResult['errors'] as $error): ?>
                                                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <form action="/login" method="post" id="forgotPasswordForm" data-cy="forgot-form" novalidate>
                                    <input type="hidden" name="action_type" value="forgot_password">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfValue; ?>">

                                    <div class="content-box">
                                        <div class="basic-group">
                                            <div class="mb-3">
                                                <label class="form-label" for="forgot-email">
                                                    <span class="input-field-icon"><i class="fas fa-envelope"></i></span> Correo electrónico:
                                                </label>
                                                <input
                                                    type="email"
                                                    class="form-control"
                                                    name="email"
                                                    id="forgot-email"
                                                    data-cy="forgot-email"
                                                    placeholder="ejemplo@correo.com"
                                                    value="<?php echo !$showLogin ? $submittedEmail : ''; ?>"
                                                    autocomplete="email"
                                                    required
                                                >
                                                <small class="form-text text-muted">
                                                    Te enviaremos un enlace para restablecer tu contraseña.
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="content-update-box">
                                        <button type="submit" class="btn" data-cy="forgot-submit">Restablecer Contraseña</button>
                                    </div>
                                    <div class="forgot-pass text-center">
                                        ¿Recordaste tu contraseña?
                                        <a href="#login" data-cy="link-back-login" onclick="event.preventDefault(); toggleForm('login');">
                                            Volver a Iniciar Sesión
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
            function toggleForm(formType) {
                var loginBox = document.querySelector('.login-form');
                var forgotBox = document.querySelector('.forgot-password-form');

                if (formType === 'registration') {
                    window.location.href = '/register';
                    return;
                }

                if (formType === 'forgot_password') {
                    if (loginBox) loginBox.classList.add('hidden');
                    if (forgotBox) forgotBox.classList.remove('hidden');
                } else {
                    if (forgotBox) forgotBox.classList.add('hidden');
                    if (loginBox) loginBox.classList.remove('hidden');
                }
            }

            // Alias de compatibilidad con la plantilla original
            var toggoleForm = toggleForm;

            function togglePasswordVisibility(inputId, btn) {
                var input = document.getElementById(inputId);
                if (!input) return;

                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                var icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye', !isPassword);
                    icon.classList.toggle('fa-eye-slash', isPassword);
                }
            }
        </script>
