<div class="cms-login-page">
    <div class="card cms-login-card">
        <div class="cms-login-header">
            <div class="mb-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                      style="width:58px;height:58px;background:#111111;border:2px solid rgba(255,255,255,0.35);color:#FFFFFF;font-size:24px;">
                    <i class="fas fa-user-shield"></i>
                </span>
            </div>
            <h2>ACADEMIA CIP</h2>
            <p class="mb-0 small" style="color:rgba(255,255,255,0.82);letter-spacing:0.6px;text-transform:uppercase;">Panel Administrativo (CMS)</p>
        </div>

        <div class="card-body p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3 small">
                <span class="text-muted">Estado de la API:</span>
                <span class="badge <?php echo $apiConnected ? 'badge-success' : 'badge-danger'; ?>">
                    <?php echo $apiConnected ? 'Conectada (' . CmsTemplateController::h($apiHealth->database ?? 'dbacademiacip') . ')' : 'Sin conexión'; ?>
                </span>
            </div>

            <?php if (!empty($loginAlert)): ?>
                <div class="alert alert-<?php echo CmsTemplateController::h($loginAlert['type']); ?> small">
                    <?php echo CmsTemplateController::h($loginAlert['text']); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/login">
                <div class="form-group">
                    <label class="font-weight-bold" for="admin_email">Correo de administrador</label>
                    <input
                        type="email"
                        name="admin_email"
                        id="admin_email"
                        class="form-control"
                        placeholder="admin@academiacip.com"
                        value="<?php echo CmsTemplateController::h($_POST['admin_email'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="font-weight-bold" for="admin_password">Contraseña</label>
                    <input
                        type="password"
                        name="admin_password"
                        id="admin_password"
                        class="form-control"
                        placeholder="Ingresa tu contraseña"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-cip btn-block btn-lg mt-3">
                    <i class="fas fa-sign-in-alt mr-1"></i> Ingresar al CMS
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top small">
                <a href="<?php echo CmsTemplateController::h(CmsConfig::webUrl()); ?>" style="color:#6C0E10; font-weight:600;">
                    <i class="fas fa-arrow-left mr-1"></i> Ir al Portal Web de Academia CIP
                </a>
            </div>
        </div>
    </div>
</div>
