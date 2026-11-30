<?php

if (!$currentUser) {
    echo '<script>window.location.href="/login?redirect=/profile";</script>';
    return;
}

$fullName = trim(($currentUser->name_user ?? '') . ' ' . ($currentUser->lastname_user ?? ''));
$initials = '';
foreach (preg_split('/\s+/', $fullName) as $part) {
    if ($part !== '') {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
    }
    if (mb_strlen($initials, 'UTF-8') >= 2) {
        break;
    }
}
if ($initials === '') {
    $initials = 'U';
}

$enrollments = CoursesController::getUserEnrollments((int) $currentUser->id_user);
$col = $colegiadoBenefit['colegiado'] ?? null;
?>

<section class="category-header-area">
    <div class="container-lg">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/"><i class="fas fa-home"></i> Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Mi Perfil</li>
                    </ol>
                </nav>
                <h1 class="category-name">
                    Mi Perfil de Usuario
                </h1>
            </div>
        </div>
    </div>
</section>

<section class="category-course-list-area py-5">
    <div class="container">
        <?php if (!empty($profileAlert)): ?>
            <div class="alert alert-<?php echo TemplateController::h($profileAlert['type']); ?> alert-dismissible fade show">
                <?php echo TemplateController::h($profileAlert['text']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Columna Izquierda: Tarjeta de Identidad y Estado CIP -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm mb-4" style="border-top: 4px solid #6C0E10;">
                    <div class="card-body text-center">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle font-weight-bold"
                             style="width:86px;height:86px;background:#6C0E10;color:#FFFFFF;font-size:30px;border:3px solid #111111;">
                            <?php echo TemplateController::h($initials); ?>
                        </div>

                        <h5 class="font-weight-bold mb-1" style="color:#2C2F36;">
                            <?php echo TemplateController::h($fullName ?: 'Usuario Academia CIP'); ?>
                        </h5>
                        <p class="text-muted small mb-2">
                            <?php echo TemplateController::h($currentUser->email_user ?? ''); ?>
                        </p>

                        <div class="mb-3">
                            <span class="badge badge-dark px-2 py-1">
                                <?php echo ($currentUser->rol_user ?? 'student') === 'admin' ? 'Administrador' : 'Estudiante / Participante'; ?>
                            </span>
                            <?php if (!empty($colegiadoBenefit['is_habilitado'])): ?>
                                <span class="badge badge-success px-2 py-1 ml-1">
                                    <i class="fas fa-award mr-1"></i>Colegiado Habilitado (-<?php echo (int) $colegiadoBenefit['discount_pct']; ?>%)
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($currentUser->specialty_user)): ?>
                            <p class="small mb-2">
                                <i class="fas fa-graduation-cap mr-1" style="color:#6C0E10;"></i>
                                <strong>Especialidad:</strong> <?php echo TemplateController::h($currentUser->specialty_user); ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($currentUser->bio_user)): ?>
                            <p class="small text-muted border-top pt-2 mb-3">
                                <?php echo TemplateController::h($currentUser->bio_user); ?>
                            </p>
                        <?php endif; ?>

                        <div class="row border-top pt-3 text-center small">
                            <div class="col-6 border-right">
                                <div class="h5 font-weight-bold mb-0" style="color:#6C0E10;"><?php echo count($enrollments); ?></div>
                                <div class="text-muted">Cursos inscritos</div>
                            </div>
                            <div class="col-6">
                                <div class="h5 font-weight-bold mb-0" style="color:#14532d;">
                                    <?php echo !empty($colegiadoBenefit['is_habilitado']) ? ((int) $colegiadoBenefit['discount_pct'] . '%') : '0%'; ?>
                                </div>
                                <div class="text-muted">Descuento CIP</div>
                            </div>
                        </div>

                        <div class="mt-3 pt-2 border-top small text-muted">
                            Miembro desde: <strong><?php echo TemplateController::h($currentUser->date_created_user ?? date('Y-m-d')); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta de Colegiatura CIP -->
                <div class="card shadow-sm" style="border-top: 4px solid <?php echo !empty($colegiadoBenefit['is_habilitado']) ? '#111111' : '#6C0E10'; ?>;">
                    <div class="card-body">
                        <h6 class="font-weight-bold mb-3" style="color:#2C2F36;">
                            <i class="fas fa-id-card mr-2" style="color:#6C0E10;"></i>Estado de Colegiatura CIP
                        </h6>

                        <?php if (!empty($colegiadoBenefit['found']) && $col): ?>
                            <?php if (!empty($colegiadoBenefit['is_habilitado'])): ?>
                                <div class="alert alert-success py-2 px-3 small mb-3">
                                    <strong><i class="fas fa-check-circle mr-1"></i>COLEGIADO HABILITADO</strong><br>
                                    Tu beneficio de <strong><?php echo (int) $colegiadoBenefit['discount_pct']; ?>% de descuento</strong> está activo en todos los cursos.
                                </div>
                            <?php else: ?>
                                <div class="alert alert-danger py-2 px-3 small mb-3">
                                    <strong><i class="fas fa-exclamation-triangle mr-1"></i>INHABILITADO / PAGO VENCIDO</strong><br>
                                    Regulariza tu cuota en el CIP para activar el 20% de descuento en todos los cursos.
                                </div>
                            <?php endif; ?>

                            <ul class="list-unstyled small mb-0">
                                <li class="mb-2 d-flex justify-content-between border-bottom pb-1">
                                    <span class="text-muted">Código CIP:</span>
                                    <strong><?php echo TemplateController::h($col->cip_code_colegiado ?? ''); ?></strong>
                                </li>
                                <li class="mb-2 d-flex justify-content-between border-bottom pb-1">
                                    <span class="text-muted">DNI:</span>
                                    <strong><?php echo TemplateController::h($col->dni_colegiado ?? ''); ?></strong>
                                </li>
                                <li class="mb-2 d-flex justify-content-between border-bottom pb-1">
                                    <span class="text-muted">Capítulo:</span>
                                    <strong><?php echo TemplateController::h($col->chapter_colegiado ?? ''); ?></strong>
                                </li>
                                <li class="mb-2 d-flex justify-content-between border-bottom pb-1">
                                    <span class="text-muted">Última fecha de pago:</span>
                                    <strong><?php echo TemplateController::h($col->last_payment_date_colegiado ?? ''); ?></strong>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <span class="text-muted">Habilitación vigente hasta:</span>
                                    <strong class="<?php echo !empty($colegiadoBenefit['is_habilitado']) ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo TemplateController::h($col->valid_until_colegiado ?? ''); ?>
                                    </strong>
                                </li>
                            </ul>
                        <?php else: ?>
                            <p class="small text-muted mb-3">
                                Si eres ingeniero colegiado y tienes tu fecha de pago actualizada, vincula tu código CIP para recibir <strong>20% de descuento automático</strong> en cada curso.
                            </p>
                            <form method="post" action="/profile">
                                <input type="hidden" name="profile_action" value="link_cip">
                                <div class="input-group input-group-sm">
                                    <input
                                        type="text"
                                        name="cip_code_user"
                                        class="form-control"
                                        placeholder="Ej. 12345678"
                                        value="<?php echo TemplateController::h($currentUser->cip_code_user ?? ''); ?>"
                                        required
                                    >
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-sm">Validar CIP</button>
                                    </div>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Edición de Perfil y Cursos -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white font-weight-bold" style="color:#2C2F36;">
                        <i class="fas fa-user-edit mr-2" style="color:#6C0E10;"></i>Editar mi información personal
                    </div>
                    <div class="card-body">
                        <form method="post" action="/profile">
                            <input type="hidden" name="profile_action" value="update_profile">

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold small">Nombres *</label>
                                    <input
                                        type="text"
                                        name="name_user"
                                        class="form-control"
                                        value="<?php echo TemplateController::h($currentUser->name_user ?? ''); ?>"
                                        required
                                    >
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold small">Apellidos *</label>
                                    <input
                                        type="text"
                                        name="lastname_user"
                                        class="form-control"
                                        value="<?php echo TemplateController::h($currentUser->lastname_user ?? ''); ?>"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold small">Correo electrónico</label>
                                    <input
                                        type="email"
                                        class="form-control bg-light"
                                        value="<?php echo TemplateController::h($currentUser->email_user ?? ''); ?>"
                                        readonly
                                    >
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold small">Código CIP (para beneficio -20%)</label>
                                    <input
                                        type="text"
                                        name="cip_code_user"
                                        class="form-control"
                                        placeholder="Ej. 12345678"
                                        value="<?php echo TemplateController::h($currentUser->cip_code_user ?? ''); ?>"
                                    >
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label class="font-weight-bold small">DNI</label>
                                    <input
                                        type="text"
                                        name="dni_user"
                                        class="form-control"
                                        maxlength="15"
                                        placeholder="8 dígitos"
                                        value="<?php echo TemplateController::h($currentUser->dni_user ?? ''); ?>"
                                    >
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="font-weight-bold small">Teléfono / Celular</label>
                                    <input
                                        type="text"
                                        name="phone_user"
                                        class="form-control"
                                        placeholder="Ej. 984123456"
                                        value="<?php echo TemplateController::h($currentUser->phone_user ?? ''); ?>"
                                    >
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="font-weight-bold small">Especialidad / Profesión</label>
                                    <input
                                        type="text"
                                        name="specialty_user"
                                        class="form-control"
                                        placeholder="Ej. Ingeniería Civil"
                                        value="<?php echo TemplateController::h($currentUser->specialty_user ?? ''); ?>"
                                    >
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold small">Biografía / Presentación</label>
                                <textarea
                                    name="bio_user"
                                    rows="3"
                                    class="form-control"
                                    placeholder="Cuéntanos sobre tu experiencia o intereses profesionales..."
                                ><?php echo TemplateController::h($currentUser->bio_user ?? ''); ?></textarea>
                            </div>

                            <hr>
                            <h6 class="font-weight-bold small text-muted mb-3">
                                <i class="fas fa-lock mr-1"></i>Cambiar contraseña (opcional — deja vacío para mantener la actual)
                            </h6>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold small">Nueva contraseña</label>
                                    <input type="password" name="new_password" class="form-control" minlength="6" placeholder="Mínimo 6 caracteres">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold small">Confirmar nueva contraseña</label>
                                    <input type="password" name="confirm_password" class="form-control" minlength="6" placeholder="Repite la nueva contraseña">
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <a href="/my-courses" class="btn btn-outline-cip btn-sm">
                                    <i class="fas fa-book-reader mr-1"></i>Ver mis cursos
                                </a>
                                <button type="submit" class="btn">
                                    <i class="fas fa-save mr-1"></i>Guardar cambios de perfil
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Cursos matriculados en el perfil -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold" style="color:#2C2F36;">
                            <i class="fas fa-graduation-cap mr-2" style="color:#6C0E10;"></i>Mis cursos matriculados (<?php echo count($enrollments); ?>)
                        </span>
                        <a href="/courses" class="btn btn-sm">Explorar catálogo</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($enrollments)): ?>
                            <p class="text-muted small mb-0">
                                Todavía no tienes cursos matriculados. Explora el catálogo para aprovechar tus beneficios.
                            </p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($enrollments as $enr): ?>
                                    <?php $prog = (int) ($enr->progress_enrollment ?? 0); ?>
                                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center flex-wrap">
                                        <div class="mb-2 mb-md-0">
                                            <a href="/course/<?php echo urlencode($enr->url_course); ?>" class="font-weight-bold" style="color:#2C2F36;">
                                                <?php echo TemplateController::h($enr->title_course); ?>
                                            </a>
                                            <div class="small text-muted">
                                                <?php echo TemplateController::h($enr->instructor_course); ?>
                                                &middot; Pagado: <strong><?php echo TemplateController::formatPrice((float) ($enr->price_paid_enrollment ?? 0)); ?></strong>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-light border mr-2">Progreso: <?php echo $prog; ?>%</span>
                                            <a href="/course/<?php echo urlencode($enr->url_course); ?>" class="btn btn-sm btn-outline-cip">Entrar</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
