<!-- =====================================
Contenido y Temario del Curso
====================================== -->

<section class="course-content-area py-5">
    <div class="container">
        <div class="row">
            <!-- Columna Principal -->
            <div class="col-12 col-lg-8 mb-4">

                <!-- Descripción -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h4 class="font-weight-bold mb-3" style="color: #2C2F36;">Descripción del curso</h4>
                        <p class="mb-0"><?php echo nl2br(TemplateController::h($course->description_course)); ?></p>
                    </div>
                </div>

                <!-- Lo que aprenderás -->
                <?php if (!empty($whatLearn)): ?>
                    <div class="what-you-get-box mb-4">
                        <div class="what-you-get-title">¿Qué aprenderás en este curso?</div>
                        <ul class="what-you-get__items">
                            <?php foreach ($whatLearn as $item): ?>
                                <li><?php echo TemplateController::h($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Temario del curso (Lecciones desde API) -->
                <div class="course-curriculum-box mb-4" id="temarioCurso">
                    <div class="course-curriculum-title clearfix mb-3">
                        <div class="title float-left">Temario del curso</div>
                        <div class="float-right">
                            <span class="total-lectures mr-3">
                                <i class="fas fa-play-circle mr-1"></i><?php echo count($lessons); ?> lecciones
                            </span>
                            <span class="total-time">
                                <i class="far fa-clock mr-1"></i><?php echo TemplateController::h($course->duration_course); ?> horas
                            </span>
                        </div>
                    </div>

                    <?php if (empty($groupedLessons)): ?>
                        <div class="alert alert-light border">
                            Las lecciones de este curso estarán disponibles próximamente en el aula virtual.
                        </div>
                    <?php else: ?>
                        <div class="course-curriculum-accordion" id="curriculumAccordion">
                            <?php $secIndex = 0; ?>
                            <?php foreach ($groupedLessons as $sectionName => $secLessons): ?>
                                <?php
                                    $secIndex++;
                                    $isOpen = (!empty($isEnrolled) || $secIndex === 1);
                                ?>
                                <div class="lecture-group-wrapper mb-2">
                                    <div class="lecture-group-title clearfix" data-toggle="collapse"
                                        data-target="#collapseSec<?php echo $secIndex; ?>"
                                        aria-expanded="<?php echo $isOpen ? 'true' : 'false'; ?>">
                                        <div class="title float-left">
                                            <?php echo TemplateController::h($sectionName); ?>
                                        </div>
                                        <div class="float-right">
                                            <span class="total-lectures">
                                                <?php echo count($secLessons); ?> lección(es)
                                            </span>
                                        </div>
                                    </div>

                                    <div id="collapseSec<?php echo $secIndex; ?>"
                                        class="lecture-list collapse <?php echo $isOpen ? 'show' : ''; ?>">
                                        <ul>
                                            <?php foreach ($secLessons as $les): ?>
                                                <?php
                                                    $videoUrl = trim((string) ($les->video_url_lesson ?? ''));
                                                    $canWatch = ($videoUrl !== '') && (!empty($isEnrolled) || !empty($les->is_free_lesson));
                                                ?>
                                                <li class="lecture has-preview clearfix">
                                                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                                                        <span class="lecture-title">
                                                            <i class="<?php echo $videoUrl !== '' ? 'fab fa-youtube' : 'fas fa-play-circle'; ?> mr-2" style="color: #6C0E10;"></i>
                                                            <strong><?php echo TemplateController::h($les->title_lesson); ?></strong>
                                                        </span>
                                                        <div class="d-flex align-items-center mt-1 mt-sm-0">
                                                            <?php if ($canWatch): ?>
                                                                <button
                                                                    type="button"
                                                                    class="btn btn-sm py-0 px-2 mr-2 btn-watch-lesson"
                                                                    data-video-url="<?php echo TemplateController::h($videoUrl); ?>"
                                                                    data-lesson-title="<?php echo TemplateController::h($les->title_lesson); ?>"
                                                                    style="font-size:12px;"
                                                                >
                                                                    <i class="fas fa-play mr-1"></i><?php echo !empty($isEnrolled) ? 'Ver clase' : 'Vista previa'; ?>
                                                                </button>
                                                            <?php elseif ($videoUrl !== ''): ?>
                                                                <span class="badge badge-light border text-muted mr-2" style="font-size:11px;">
                                                                    <i class="fas fa-lock mr-1"></i>Al matricularte
                                                                </span>
                                                            <?php endif; ?>
                                                            <span class="lecture-time text-muted small">
                                                                <?php echo TemplateController::h($les->duration_lesson); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <?php if (!empty($les->content_lesson)): ?>
                                                        <p class="small text-muted mb-0 mt-1 pl-4">
                                                            <?php echo TemplateController::h($les->content_lesson); ?>
                                                        </p>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Requisitos -->
                <?php if (!empty($requirements)): ?>
                    <div class="requirements-box mb-4">
                        <div class="requirements-title">Requisitos</div>
                        <div class="requirements-content">
                            <ul class="requirements__list">
                                <?php foreach ($requirements as $req): ?>
                                    <li><?php echo TemplateController::h($req); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Adjuntos y Materiales Descargables -->
                <?php if (!empty($attachments)): ?>
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="font-weight-bold mb-3" style="color: #111111;">
                                <i class="fas fa-paperclip mr-2" style="color:#6C0E10;"></i>Materiales y Adjuntos del Curso
                            </h5>
                            <div class="list-group list-group-flush">
                                <?php foreach ($attachments as $att): ?>
                                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center flex-wrap">
                                        <div>
                                            <strong class="text-dark"><?php echo TemplateController::h($att->title_attachment); ?></strong>
                                            <div class="small text-muted">
                                                <span class="badge badge-dark mr-1"><?php echo TemplateController::h($att->type_attachment); ?></span>
                                                <?php echo TemplateController::h($att->file_size_attachment ?? ''); ?>
                                            </div>
                                        </div>
                                        <a href="<?php echo TemplateController::h($att->file_url_attachment); ?>" target="_blank" class="btn btn-sm btn-outline-cip mt-2 mt-sm-0">
                                            <i class="fas fa-download mr-1"></i>Descargar
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Reseñas de Estudiantes -->
                <?php if (!empty($reviews)): ?>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="font-weight-bold mb-3" style="color: #111111;">
                                <i class="fas fa-star mr-2" style="color:#6C0E10;"></i>Valoraciones de Estudiantes (<?php echo count($reviews); ?>)
                            </h5>
                            <?php foreach ($reviews as $rev): ?>
                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong><?php echo TemplateController::h(trim(($rev->name_user ?? '') . ' ' . ($rev->lastname_user ?? ''))); ?></strong>
                                        <span style="color:#6C0E10;">
                                            <?php echo TemplateController::renderStars((float) ($rev->rating_review ?? 5)); ?>
                                        </span>
                                    </div>
                                    <p class="small text-muted mb-0"><?php echo TemplateController::h($rev->comment_review); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Barra Lateral de Compra / Matrícula -->
            <?php
                $previewLesson = null;
                foreach ($lessons as $lItem) {
                    if (!empty($lItem->video_url_lesson)) {
                        $previewLesson = $lItem;
                        break;
                    }
                }
            ?>
            <div class="col-12 col-lg-4">
                <div class="card shadow course-sidebar natural">
                    <div class="preview-video-box position-relative">
                        <img
                            src="<?php echo TemplateController::h($course->image_course); ?>"
                            alt="<?php echo TemplateController::h($course->title_course); ?>"
                            class="img-fluid w-100"
                            style="max-height: 220px; object-fit: cover;"
                        >
                        <?php if ($previewLesson): ?>
                            <div class="p-2 bg-dark text-center">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-light font-weight-bold btn-watch-lesson"
                                    data-video-url="<?php echo TemplateController::h($previewLesson->video_url_lesson); ?>"
                                    data-lesson-title="<?php echo TemplateController::h($previewLesson->title_lesson); ?>"
                                >
                                    <i class="fab fa-youtube text-danger mr-1"></i> Ver clase de muestra (YouTube)
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body course-sidebar-text-box">
                        <div class="price mb-3">
                            <span class="current-price font-weight-bold" style="font-size: 28px; color: #6C0E10;">
                                <?php echo TemplateController::formatPrice($effPrice); ?>
                            </span>
                            <?php if ($origPrice > $effPrice && $effPrice > 0): ?>
                                <span class="original-price text-muted ml-2" style="text-decoration: line-through;">
                                    <?php echo TemplateController::formatPrice($origPrice); ?>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($hasCipDiscount)): ?>
                                <div class="mt-2">
                                    <span class="badge badge-success px-2 py-1">
                                        <i class="fas fa-award mr-1"></i>
                                        Descuento Colegiado CIP Habilitado (-<?php echo (int) $colegiadoBenefit['discount_pct']; ?>%) aplicado
                                    </span>
                                </div>
                            <?php elseif ($basePrice > 0): ?>
                                <div class="mt-2 small text-muted">
                                    <i class="fas fa-id-card mr-1" style="color:#6C0E10;"></i>
                                    Colegiados CIP habilitados:
                                    <strong style="color:#14532d;"><?php echo TemplateController::formatPrice(round($basePrice * 0.80, 2)); ?> (-20%)</strong>
                                    <?php if ($currentUser): ?>
                                        <a href="/profile" class="ml-1 font-weight-bold">Vincular CIP</a>
                                    <?php else: ?>
                                        <a href="/register?redirect=/course/<?php echo urlencode($course->url_course); ?>" class="ml-1 font-weight-bold">Registrarme con CIP</a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="buy-btns mb-3">
                            <?php if (!empty($isEnrolled)): ?>
                                <?php $enrProg = (int) ($userEnrollment->progress_enrollment ?? 0); ?>
                                <div class="alert alert-success py-2 px-3 small mb-2">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    <strong>Ya estás matriculado</strong> (Progreso: <?php echo $enrProg; ?>%)
                                </div>
                                <a href="#temarioCurso" class="btn btn-block mb-2">
                                    <i class="fas fa-book-open mr-1"></i> Ver temario completo
                                </a>
                                <a href="/my-courses" class="btn btn-outline-cip btn-block">
                                    <i class="fas fa-graduation-cap mr-1"></i> Ir a Mis cursos
                                </a>
                            <?php else: ?>
                                <button
                                    type="button"
                                    class="btn btn-block mb-2"
                                    data-course-id="<?php echo (int) $course->id_course; ?>"
                                    onclick="handleBuyNow(this)"
                                >
                                    <i class="fas fa-bolt mr-1"></i> Matricularme ahora
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-outline-cip btn-block"
                                    data-course-id="<?php echo (int) $course->id_course; ?>"
                                    onclick="handleCartItems(this)"
                                >
                                    <i class="fas fa-shopping-cart mr-1"></i> Agregar al carrito
                                </button>
                            <?php endif; ?>
                        </div>

                        <div class="includes pt-2 border-top">
                            <div class="title mb-2"><strong>Este curso incluye:</strong></div>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-2"><i class="far fa-clock mr-2" style="color:#6C0E10;"></i><?php echo TemplateController::h($course->duration_course); ?> horas de contenido</li>
                                <li class="mb-2"><i class="far fa-play-circle mr-2" style="color:#6C0E10;"></i><?php echo count($lessons); ?> lecciones estructuradas</li>
                                <li class="mb-2"><i class="fas fa-infinity mr-2" style="color:#6C0E10;"></i>Acceso ilimitado de por vida</li>
                                <li class="mb-2"><i class="fas fa-certificate mr-2" style="color:#6C0E10;"></i>Constancia de culminación Academia CIP</li>
                                <li><i class="fas fa-mobile-alt mr-2" style="color:#6C0E10;"></i>Acceso desde computadora y móvil</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Reproductor de Clases YouTube -->
<div class="modal fade" id="lessonVideoModal" tabindex="-1" role="dialog" aria-labelledby="lessonVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary py-2">
                <h6 class="modal-title font-weight-bold" id="lessonVideoModalLabel">
                    <i class="fab fa-youtube text-danger mr-2"></i><span id="lessonVideoModalTitle">Clase en video</span>
                </h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe
                        id="lessonVideoIframe"
                        class="embed-responsive-item"
                        src=""
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var buttons = document.querySelectorAll('.btn-watch-lesson');
    var modalEl = document.getElementById('lessonVideoModal');
    var iframeEl = document.getElementById('lessonVideoIframe');
    var titleEl = document.getElementById('lessonVideoModalTitle');

    if (!buttons.length || !modalEl || !iframeEl) return;

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = this.getAttribute('data-video-url') || '';
            var title = this.getAttribute('data-lesson-title') || 'Clase en video';
            if (!url) return;
            var sep = url.indexOf('?') === -1 ? '?' : '&';
            iframeEl.src = url + sep + 'autoplay=1&rel=0';
            if (titleEl) titleEl.textContent = title;
            if (window.jQuery) {
                window.jQuery('#lessonVideoModal').modal('show');
            }
        });
    });

    if (window.jQuery) {
        window.jQuery('#lessonVideoModal').on('hidden.bs.modal', function () {
            iframeEl.src = '';
        });
    }
})();
</script>
