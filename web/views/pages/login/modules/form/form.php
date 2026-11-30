<!-- =====================================
Formulario de Inicio de Sesión (Conectado a la API)
====================================== -->

<section class="category-course-list-area mt-4 pt-1 pb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <?php if (!empty($authAlert)): ?>
                    <div class="alert alert-<?php echo TemplateController::h($authAlert['type']); ?>">
                        <?php echo TemplateController::h($authAlert['text']); ?>
                    </div>
                <?php endif; ?>

                <div class="user-dashboard-box mt-3">
                    <div class="user-dashboard-content w-100 login-form">
                        <div class="content-title-box">
                            <div class="title">Iniciar sesión</div>
                            <div class="subtitle">Ingresa tus credenciales registradas en Academia CIP.</div>
                        </div>

                        <form action="/login<?php echo !empty($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>" method="post">
                            <div class="content-box">
                                <div class="basic-group">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="login-email">
                                            <i class="fas fa-envelope mr-1"></i> Correo electrónico:
                                        </label>
                                        <input type="email" class="form-control" name="login_email" id="login-email"
                                            placeholder="ejemplo@academiacip.com"
                                            value="<?php echo TemplateController::h($_POST['login_email'] ?? ''); ?>" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="login-password">
                                            <i class="fas fa-lock mr-1"></i> Contraseña:
                                        </label>
                                        <input type="password" class="form-control" name="login_password" id="login-password"
                                            placeholder="Ingresa tu contraseña" required>
                                    </div>
                                </div>
                            </div>

                            <div class="content-update-box">
                                <button type="submit" class="btn btn-block">
                                    <i class="fas fa-sign-in-alt mr-1"></i> Ingresar
                                </button>
                            </div>

                            <div class="forgot-pass text-center mt-3">
                                <a href="javascript:void(0)" onclick="toggleForm('forgot_password')">¿Olvidaste tu contraseña?</a>
                            </div>
                            <div class="account-have text-center mt-2">
                                ¿Aún no tienes una cuenta? <a href="/register" class="font-weight-bold">Regístrate aquí</a>
                            </div>
                        </form>
                    </div>

                    <div class="user-dashboard-content w-100 forgot-password-form hidden">
                        <div class="content-title-box">
                            <div class="title">Recuperar contraseña</div>
                            <div class="subtitle">Ingresa tu correo electrónico registrado para solicitar ayuda.</div>
                        </div>

                        <form action="/login" method="post">
                            <div class="content-box">
                                <div class="basic-group">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="forgot-email">
                                            <i class="fas fa-envelope mr-1"></i> Correo electrónico:
                                        </label>
                                        <input type="email" class="form-control" name="forgot_email" id="forgot-email"
                                            placeholder="Correo registrado" required>
                                        <small class="form-text text-muted">Verificaremos tu cuenta en nuestra base de datos.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="content-update-box">
                                <button type="submit" class="btn btn-block">Solicitar recuperación</button>
                            </div>

                            <div class="forgot-pass text-center mt-3">
                                ¿Deseas volver? <a href="javascript:void(0)" onclick="toggleForm('login')">Iniciar sesión</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
