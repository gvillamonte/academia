<?php

$categories = CrudController::listTable('categories');
$subcategories = CrudController::listTable('subcategories');
$instructors = CrudController::listTable('instructors');
$courses = CrudController::listTable('relations?rel=courses,categories&type=course,category&orderBy=id_course&orderMode=DESC');
$sections = CrudController::listTable('sections');
$lessons = CrudController::listTable('lessons');
$attachments = CrudController::listTable('attachments');
$users = CrudController::listTable('users?select=id_user,rol_user,name_user,lastname_user,email_user,status_user,date_created_user&orderBy=id_user&orderMode=DESC');
$enrollments = CrudController::listTable('relations?rel=enrollments,courses,users&type=enrollment,course,user&orderBy=id_enrollment&orderMode=DESC');
$colegiados = CrudController::listTable('colegiados');
$coupons = CrudController::listTable('coupons');
$reviews = CrudController::listTable('reviews');
$certificates = CrudController::listTable('certificates');

$today = date('Y-m-d');
$colegiadosHabilitados = count(array_filter($colegiados, static function ($col) use ($today) {
    return strtolower((string) ($col->status_colegiado ?? '')) === 'habilitado'
        && !empty($col->valid_until_colegiado)
        && $col->valid_until_colegiado >= $today;
}));
?>

<!-- KPIs Principales E-Learning -->
<div class="row mb-3">
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo count($courses); ?></div>
                    <div class="kpi-label">Cursos publicados</div>
                    <a href="/courses" class="small font-weight-bold" style="color:#6C0E10;">Gestionar cursos &rarr;</a>
                </div>
                <div class="kpi-icon"><i class="fas fa-book"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo count($instructors); ?></div>
                    <div class="kpi-label">Instructores CIP</div>
                    <a href="/instructors" class="small font-weight-bold" style="color:#6C0E10;">Ver instructores &rarr;</a>
                </div>
                <div class="kpi-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo count($lessons); ?></div>
                    <div class="kpi-label">Lecciones (<?php echo count($sections); ?> secciones · <?php echo count($attachments); ?> adjuntos)</div>
                    <a href="/lessons" class="small font-weight-bold" style="color:#6C0E10;">Contenido &rarr;</a>
                </div>
                <div class="kpi-icon"><i class="fas fa-play-circle"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-value"><?php echo $colegiadosHabilitados; ?> / <?php echo count($colegiados); ?></div>
                    <div class="kpi-label">Colegiados habilitados (-20%)</div>
                    <a href="/colegiados" class="small font-weight-bold" style="color:#6C0E10;">Ver padrón &rarr;</a>
                </div>
                <div class="kpi-icon"><i class="fas fa-id-card"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Accesos Rápidos a los Gestores E-Learning -->
<div class="card card-cip mb-4">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <span><i class="fas fa-th-large mr-2"></i>Módulos del Sistema E-Learning</span>
        <span class="small text-muted">
            BD: <code><?php echo CmsTemplateController::h($apiHealth->database ?? 'dbacademiacip'); ?></code>
            <span class="badge <?php echo $apiConnected ? 'badge-cip-yellow' : 'badge-danger'; ?> ml-1">
                API <?php echo $apiConnected ? 'OK' : 'Error'; ?>
            </span>
        </span>
    </div>
    <div class="card-body">
        <div class="row">
            <?php
            $modules = [
                ['/categories', 'fa-tags', 'Categorías', count($categories) . ' áreas'],
                ['/subcategories', 'fa-sitemap', 'Subcategorías', count($subcategories) . ' especialidades'],
                ['/instructors', 'fa-chalkboard-teacher', 'Instructores', count($instructors) . ' docentes'],
                ['/courses', 'fa-book', 'Cursos', count($courses) . ' publicados'],
                ['/sections', 'fa-layer-group', 'Secciones', count($sections) . ' módulos'],
                ['/lessons', 'fa-play-circle', 'Lecciones', count($lessons) . ' clases'],
                ['/attachments', 'fa-paperclip', 'Adjuntos', count($attachments) . ' recursos'],
                ['/enrollments', 'fa-clipboard-check', 'Matrículas', count($enrollments) . ' inscripciones'],
                ['/colegiados', 'fa-id-card', 'Colegiados CIP', $colegiadosHabilitados . ' habilitados'],
                ['/users', 'fa-users', 'Usuarios', count($users) . ' cuentas'],
                ['/coupons', 'fa-ticket-alt', 'Cupones', count($coupons) . ' activos'],
                ['/reviews', 'fa-star', 'Reseñas', count($reviews) . ' opiniones'],
                ['/certificates', 'fa-certificate', 'Certificados', count($certificates) . ' emitidos'],
            ];
            foreach ($modules as [$href, $icon, $title, $meta]): ?>
                <div class="col-6 col-md-4 col-lg-3 mb-3">
                    <a href="<?php echo $href; ?>" class="d-flex align-items-center p-3 rounded border bg-white text-decoration-none h-100" style="border-left: 3px solid #6C0E10 !important;">
                        <div class="mr-3 d-flex align-items-center justify-content-center rounded" style="width:38px;height:38px;background:#111111;color:#FFFFFF;flex-shrink:0;">
                            <i class="fas <?php echo $icon; ?>"></i>
                        </div>
                        <div style="min-width:0;">
                            <div class="font-weight-bold text-dark small text-truncate"><?php echo $title; ?></div>
                            <div class="text-muted" style="font-size:12px;"><?php echo $meta; ?></div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card card-cip h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-book mr-2"></i>Últimos cursos publicados</span>
                <a href="/courses" class="btn btn-cip-yellow btn-sm">Gestionar</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Nivel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($courses, 0, 5) as $c): ?>
                            <tr>
                                <td class="font-weight-bold"><?php echo CmsTemplateController::h($c->title_course); ?></td>
                                <td><span class="badge badge-cip"><?php echo CmsTemplateController::h($c->name_category ?? ''); ?></span></td>
                                <td>S/ <?php echo number_format((float) ($c->discount_price_course ?? $c->price_course), 2); ?></td>
                                <td><?php echo CmsTemplateController::h($c->level_course); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($courses)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Sin cursos registrados.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card card-cip h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-clipboard-check mr-2"></i>Matrículas recientes</span>
                <a href="/enrollments" class="btn btn-cip-yellow btn-sm">Ver todas</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Curso</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($enrollments, 0, 5) as $e): ?>
                            <tr>
                                <td><?php echo CmsTemplateController::h($e->email_user ?? ''); ?></td>
                                <td class="small"><?php echo CmsTemplateController::h($e->title_course ?? ''); ?></td>
                                <td><span class="badge badge-cip-yellow"><?php echo CmsTemplateController::h($e->status_enrollment ?? 'Activo'); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($enrollments)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Sin matrículas aún.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
