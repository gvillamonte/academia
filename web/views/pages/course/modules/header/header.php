<!-- =====================================
Encabezado Detalle del Curso
====================================== -->

<section class="course-header-area py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="course-header-wrap">
                    <span class="course-badge best-seller mr-2">
                        <?php echo TemplateController::h($course->name_category ?? 'Especialidad'); ?>
                    </span>
                    <span class="badge badge-light text-dark">
                        Nivel: <?php echo TemplateController::h($course->level_course); ?>
                    </span>

                    <h1 class="title mt-3"><?php echo TemplateController::h($course->title_course); ?></h1>
                    <p class="subtitle"><?php echo TemplateController::h($course->subtitle_course); ?></p>

                    <div class="rating-row mb-2">
                        <?php echo TemplateController::renderStars((float) ($course->rating_course ?? 5)); ?>
                        <span class="d-inline-block average-rating ml-1 font-weight-bold">
                            <?php echo number_format((float) ($course->rating_course ?? 5), 1); ?>
                        </span>
                        <span class="enrolled-num ml-3">
                            <i class="fas fa-users mr-1"></i>
                            <?php echo (int) ($course->students_count_course ?? 0); ?> estudiantes matriculados
                        </span>
                    </div>

                    <div class="created-row">
                        <span class="created-by mr-3">
                            <i class="fas fa-user-tie mr-1"></i>
                            Docente: <strong><?php echo TemplateController::h($course->instructor_course); ?></strong>
                        </span>
                        <span class="last-updated-date mr-3">
                            <i class="far fa-calendar-alt mr-1"></i>
                            Actualizado: <?php echo TemplateController::h($course->date_created_course ?: date('Y-m-d')); ?>
                        </span>
                        <span class="comment">
                            <i class="fas fa-globe mr-1"></i>
                            <?php echo TemplateController::h($course->language_course ?: 'Español'); ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4"></div>
        </div>
    </div>
</section>
