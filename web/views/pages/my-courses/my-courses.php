<?php

if (!$currentUser) {
    echo '<script>window.location.href="/login?redirect=/my-courses";</script>';
    return;
}

$enrollments = CoursesController::getUserEnrollments((int) $currentUser->id_user);
$paymentReceipt = $_SESSION['last_payment_receipt'] ?? null;
unset($_SESSION['last_payment_receipt']);
?>

<section class="category-header-area">
    <div class="container-lg">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/"><i class="fas fa-home"></i> Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Mis cursos</li>
                    </ol>
                </nav>
                <h1 class="category-name">
                    Mis cursos matriculados
                </h1>
            </div>
        </div>
    </div>
</section>

<section class="category-course-list-area py-5">
    <div class="container">
        <?php if (!empty($paymentReceipt)): ?>
            <div class="card shadow-sm mb-4 border-success" style="border-left: 5px solid #198754 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                        <h5 class="font-weight-bold text-success mb-0">
                            <i class="fas fa-receipt mr-2"></i>Comprobante de Pago y Matrícula Confirmada
                        </h5>
                        <span class="badge badge-success px-2 py-1">PAGADO (Simulado)</span>
                    </div>
                    <div class="row small mt-3">
                        <div class="col-md-6 mb-2">
                            <div><strong>N° de Orden:</strong> <?php echo TemplateController::h($paymentReceipt['reference']); ?></div>
                            <div><strong>N° de Operación:</strong> <?php echo TemplateController::h($paymentReceipt['tx_id']); ?></div>
                            <div><strong>Método de Pago:</strong> <?php echo TemplateController::h($paymentReceipt['method_label']); ?>
                                <?php if (!empty($paymentReceipt['method_detail'])): ?>
                                    (<?php echo TemplateController::h($paymentReceipt['method_detail']); ?>)
                                <?php endif; ?>
                            </div>
                            <div><strong>Fecha:</strong> <?php echo TemplateController::h($paymentReceipt['date']); ?></div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div><strong>Subtotal regular:</strong> <?php echo TemplateController::formatPrice((float) $paymentReceipt['regular_subtotal']); ?></div>
                            <?php if (!empty($paymentReceipt['cip_applied'])): ?>
                                <div class="text-success">
                                    <strong><i class="fas fa-award mr-1"></i>Descuento CIP <?php echo TemplateController::h($paymentReceipt['cip_code']); ?> (-<?php echo (int) $paymentReceipt['cip_pct']; ?>%):</strong>
                                    - <?php echo TemplateController::formatPrice((float) $paymentReceipt['cip_discount']); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($paymentReceipt['coupon_discount']) && $paymentReceipt['coupon_discount'] > 0): ?>
                                <div class="text-success">
                                    <strong>Cupón (<?php echo TemplateController::h($paymentReceipt['coupon_code']); ?>):</strong>
                                    - <?php echo TemplateController::formatPrice((float) $paymentReceipt['coupon_discount']); ?>
                                </div>
                            <?php endif; ?>
                            <div class="mt-1" style="font-size:15px;">
                                <strong>Total pagado:</strong>
                                <span class="font-weight-bold" style="color:#6C0E10;"><?php echo TemplateController::formatPrice((float) $paymentReceipt['total_paid']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="alert alert-light border shadow-sm mb-4 d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <strong><i class="fas fa-user-graduate mr-1" style="color:#6C0E10;"></i>
                    <?php echo TemplateController::h(trim(($currentUser->name_user ?? '') . ' ' . ($currentUser->lastname_user ?? ''))); ?>
                </strong>
                <span class="text-muted ml-2">(<?php echo TemplateController::h($currentUser->email_user ?? ''); ?>)</span>
            </div>
            <div class="mt-2 mt-md-0">
                <a href="/profile" class="btn btn-outline-cip btn-sm mr-2"><i class="fas fa-user-circle mr-1"></i>Mi perfil</a>
                <a href="/courses" class="btn btn-sm">Explorar más cursos</a>
            </div>
        </div>

        <?php if (empty($enrollments)): ?>
            <div class="card shadow-sm text-center p-5">
                <i class="fas fa-book-open fa-3x mb-3" style="color: #6C0E10;"></i>
                <h4>Aún no tienes cursos matriculados</h4>
                <p class="text-muted">Explora nuestra oferta académica y matricúlate en tu primer curso.</p>
                <div>
                    <a href="/courses" class="btn">Ver catálogo de cursos</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($enrollments as $enr): ?>
                    <?php
                        $progress = (int) ($enr->progress_enrollment ?? 0);
                        $courseLessons = CoursesController::getLessonsByCourse((int) $enr->id_course);
                        $groupedSyllabus = [];
                        foreach ($courseLessons as $les) {
                            $secName = $les->section_lesson ?: 'Temario del curso';
                            $groupedSyllabus[$secName][] = $les;
                        }
                        $syllabusCollapseId = 'temarioEnroll' . (int) $enr->id_enrollment;
                    ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="course-box h-100 shadow-sm d-flex flex-column">
                            <a href="/course/<?php echo urlencode($enr->url_course); ?>#temarioCurso">
                                <div class="course-image">
                                    <img
                                        src="<?php echo TemplateController::h($enr->image_course); ?>"
                                        alt="<?php echo TemplateController::h($enr->title_course); ?>"
                                        class="img-fluid"
                                    >
                                </div>
                            </a>
                            <div class="course-details d-flex flex-column flex-grow-1">
                                <span class="course-category-pill mb-2">
                                    <?php echo TemplateController::h($enr->status_enrollment ?: 'Activo'); ?>
                                </span>
                                <h5 class="title">
                                    <a href="/course/<?php echo urlencode($enr->url_course); ?>#temarioCurso" style="color:#2C2F36;">
                                        <?php echo TemplateController::h($enr->title_course); ?>
                                    </a>
                                </h5>
                                <p class="instructors mb-2">
                                    <?php echo TemplateController::h($enr->instructor_course); ?>
                                </p>

                                <div class="small text-muted mb-2">
                                    <i class="fas fa-list-ul mr-1" style="color:#6C0E10;"></i>
                                    <?php echo count($groupedSyllabus); ?> módulo(s) · <?php echo count($courseLessons); ?> tema(s)
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>Progreso</span>
                                        <strong><?php echo $progress; ?>%</strong>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: <?php echo $progress; ?>%; background-color: #6C0E10;"
                                             aria-valuenow="<?php echo $progress; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>

                                <?php if (!empty($groupedSyllabus)): ?>
                                    <button
                                        type="button"
                                        class="btn btn-outline-cip btn-sm btn-block mb-2"
                                        data-toggle="collapse"
                                        data-target="#<?php echo $syllabusCollapseId; ?>"
                                        aria-expanded="false"
                                        aria-controls="<?php echo $syllabusCollapseId; ?>"
                                    >
                                        <i class="fas fa-book-open mr-1"></i> Ver temario del curso
                                    </button>

                                    <div class="collapse mb-3" id="<?php echo $syllabusCollapseId; ?>">
                                        <div class="border rounded p-2 bg-light" style="max-height: 260px; overflow-y: auto; font-size: 12.5px;">
                                            <?php foreach ($groupedSyllabus as $secTitle => $secItems): ?>
                                                <div class="mb-2">
                                                    <div class="font-weight-bold text-dark mb-1" style="color:#6C0E10 !important;">
                                                        <?php echo TemplateController::h($secTitle); ?>
                                                    </div>
                                                    <ul class="list-unstyled pl-2 mb-0">
                                                        <?php foreach ($secItems as $item): ?>
                                                            <li class="mb-1 pb-1 border-bottom">
                                                                <div class="d-flex justify-content-between">
                                                                    <span>
                                                                        <i class="fas fa-play-circle mr-1" style="color:#6C0E10;"></i>
                                                                        <strong><?php echo TemplateController::h($item->title_lesson); ?></strong>
                                                                    </span>
                                                                    <span class="text-muted ml-2 text-nowrap"><?php echo TemplateController::h($item->duration_lesson); ?></span>
                                                                </div>
                                                                <?php if (!empty($item->content_lesson)): ?>
                                                                    <div class="text-muted pl-3" style="font-size: 11.5px;">
                                                                        <?php echo TemplateController::h($item->content_lesson); ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <a href="/course/<?php echo urlencode($enr->url_course); ?>#temarioCurso" class="btn btn-sm btn-block mt-auto">
                                    Ir al contenido y temario
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
