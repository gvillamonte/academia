<!-- =====================================
Lista de Cursos (Dinámica desde API)
====================================== -->

<div class="col-lg-9">
    <?php if (empty($filteredCourses)): ?>
        <div class="alert alert-warning shadow-sm">
            <i class="fas fa-search mr-2"></i>
            No se encontraron cursos con los filtros seleccionados.
            <a href="/courses" class="font-weight-bold ml-2">Ver todos los cursos</a>
        </div>
    <?php else: ?>
        <?php foreach ($filteredCourses as $course): ?>
            <?php
                $basePrice = CoursesController::basePrice($course);
                $effPrice = CoursesController::effectivePrice($course, $colegiadoBenefit);
                $origPrice = max((float) ($course->price_course ?? 0), $basePrice);
                $hasCipDiscount = !empty($colegiadoBenefit['is_habilitado']) && $basePrice > 0 && $effPrice < $basePrice;
            ?>
            <div class="card mb-3 shadow-sm" style="border-left: 4px solid #6C0E10;">
                <div class="row no-gutters align-items-center">
                    <div class="col-md-4">
                        <a href="/course/<?php echo urlencode($course->url_course); ?>">
                            <img
                                src="<?php echo TemplateController::h($course->image_course); ?>"
                                alt="<?php echo TemplateController::h($course->title_course); ?>"
                                class="img-fluid w-100"
                                style="height: 185px; object-fit: cover;"
                            >
                        </a>
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <span class="course-category-pill">
                                <?php echo TemplateController::h($course->name_category ?? 'General'); ?>
                            </span>
                            <h5 class="card-title mb-1">
                                <a href="/course/<?php echo urlencode($course->url_course); ?>" style="color: #2C2F36; font-weight: 700;">
                                    <?php echo TemplateController::h($course->title_course); ?>
                                </a>
                            </h5>
                            <p class="card-text small text-muted mb-2">
                                <?php echo TemplateController::h($course->subtitle_course); ?>
                            </p>
                            <p class="small mb-2">
                                <i class="fas fa-user-tie mr-1"></i><?php echo TemplateController::h($course->instructor_course); ?>
                                &middot;
                                <i class="fas fa-signal ml-1 mr-1"></i><?php echo TemplateController::h($course->level_course); ?>
                                &middot;
                                <i class="fas fa-play-circle ml-1 mr-1"></i><?php echo (int) $course->lessons_count_course; ?> lecciones
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <div>
                                    <span class="rating mr-2">
                                        <?php echo TemplateController::renderStars((float) ($course->rating_course ?? 5)); ?>
                                    </span>
                                    <strong style="color: #6C0E10; font-size: 18px;">
                                        <?php echo TemplateController::formatPrice($effPrice); ?>
                                    </strong>
                                    <?php if ($origPrice > $effPrice && $effPrice > 0): ?>
                                        <small class="text-muted ml-1" style="text-decoration: line-through;">
                                            <?php echo TemplateController::formatPrice($origPrice); ?>
                                        </small>
                                    <?php endif; ?>
                                    <?php if ($hasCipDiscount): ?>
                                        <span class="badge badge-success ml-1">-<?php echo (int) $colegiadoBenefit['discount_pct']; ?>% CIP</span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <a href="/course/<?php echo urlencode($course->url_course); ?>" class="btn btn-outline-cip btn-sm mr-1">
                                        Ver detalle
                                    </a>
                                    <button type="button" class="btn btn-sm" onclick="addToCart(<?php echo (int) $course->id_course; ?>, false)">
                                        <i class="fas fa-cart-plus mr-1"></i>Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
