<!-- =====================================
Cuadrícula de Cursos (Dinámica desde API)
====================================== -->

<div class="col-lg-9">
    <div class="category-course-list">
        <?php if (empty($filteredCourses)): ?>
            <div class="alert alert-warning shadow-sm">
                <i class="fas fa-search mr-2"></i>
                No se encontraron cursos con los filtros seleccionados.
                <a href="/courses" class="font-weight-bold ml-2">Ver todos los cursos</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($filteredCourses as $course): ?>
                    <?php
                        $basePrice = CoursesController::basePrice($course);
                        $effPrice = CoursesController::effectivePrice($course, $colegiadoBenefit);
                        $origPrice = max((float) ($course->price_course ?? 0), $basePrice);
                        $hasCipDiscount = !empty($colegiadoBenefit['is_habilitado']) && $basePrice > 0 && $effPrice < $basePrice;
                    ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="course-box-wrap h-100">
                            <div class="course-box h-100">
                                <a href="/course/<?php echo urlencode($course->url_course); ?>" class="d-block">
                                    <div class="course-image">
                                        <img
                                            src="<?php echo TemplateController::h($course->image_course); ?>"
                                            alt="<?php echo TemplateController::h($course->title_course); ?>"
                                            class="img-fluid"
                                        >
                                    </div>
                                </a>

                                <div class="course-details">
                                    <div>
                                        <span class="course-category-pill">
                                            <?php echo TemplateController::h($course->name_category ?? 'General'); ?>
                                        </span>
                                    </div>

                                    <a href="/course/<?php echo urlencode($course->url_course); ?>">
                                        <h5 class="title"><?php echo TemplateController::h($course->title_course); ?></h5>
                                    </a>

                                    <p class="instructors mb-1">
                                        <?php echo TemplateController::h($course->instructor_course); ?>
                                    </p>

                                    <p class="small text-muted mb-2">
                                        <i class="fas fa-signal mr-1"></i><?php echo TemplateController::h($course->level_course); ?>
                                        &middot;
                                        <i class="far fa-clock ml-1 mr-1"></i><?php echo TemplateController::h($course->duration_course); ?>
                                    </p>

                                    <div class="rating mb-2">
                                        <?php echo TemplateController::renderStars((float) ($course->rating_course ?? 5)); ?>
                                        <span class="d-inline-block average-rating ml-1">
                                            <?php echo number_format((float) ($course->rating_course ?? 5), 1); ?>
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                        <p class="price mb-0">
                                            <?php if ($origPrice > $effPrice && $effPrice > 0): ?>
                                                <small><?php echo TemplateController::formatPrice($origPrice); ?></small>
                                            <?php endif; ?>
                                            <?php echo TemplateController::formatPrice($effPrice); ?>
                                            <?php if ($hasCipDiscount): ?>
                                                <span class="badge badge-success ml-1" style="font-size:10px;">-<?php echo (int) $colegiadoBenefit['discount_pct']; ?>% CIP</span>
                                            <?php endif; ?>
                                        </p>
                                        <button
                                            type="button"
                                            class="btn btn-sm py-1 px-2"
                                            onclick="addToCart(<?php echo (int) $course->id_course; ?>, false)"
                                            title="Agregar al carrito"
                                        >
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
