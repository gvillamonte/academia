<!-- =====================================
Cursos Destacados (Conectado a la API)
====================================== -->

<section class="course-carousel-area py-5">
    <div class="container-lg">
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <h2 class="course-carousel-title mb-0">Cursos Destacados</h2>
            </div>
            <div class="col-md-4 text-md-right mt-2 mt-md-0">
                <a href="/courses" class="btn btn-sm">
                    Ver catálogo completo <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <?php if (empty($allCourses)): ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Aún no hay cursos disponibles o no se pudo conectar con la API REST.
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($allCourses as $course): ?>
                    <?php
                        $basePrice = CoursesController::basePrice($course);
                        $effPrice = CoursesController::effectivePrice($course, $colegiadoBenefit);
                        $origPrice = max((float) ($course->price_course ?? 0), $basePrice);
                        $hasCipDiscount = !empty($colegiadoBenefit['is_habilitado']) && $basePrice > 0 && $effPrice < $basePrice;
                        $learnItems = array_filter(explode('|', (string) ($course->what_learn_course ?? '')));
                    ?>
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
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
                                        <h5 class="title">
                                            <?php echo TemplateController::h($course->title_course); ?>
                                        </h5>
                                    </a>

                                    <p class="instructors mb-2">
                                        <i class="fas fa-user-tie mr-1"></i>
                                        <?php echo TemplateController::h($course->instructor_course); ?>
                                    </p>

                                    <div class="rating mb-2">
                                        <?php echo TemplateController::renderStars((float) ($course->rating_course ?? 5)); ?>
                                        <span class="d-inline-block average-rating ml-1">
                                            <?php echo number_format((float) ($course->rating_course ?? 5), 1); ?>
                                        </span>
                                        <small class="text-muted ml-1">
                                            (<?php echo (int) ($course->students_count_course ?? 0); ?>)
                                        </small>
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

        <!-- Categorías Rápidas -->
        <?php if (!empty($categories)): ?>
            <div class="mt-4 pt-3">
                <h3 class="course-carousel-title">Explora por Especialidad</h3>
                <div class="row">
                    <?php foreach ($categories as $cat): ?>
                        <div class="col-sm-6 col-md-4 mb-3">
                            <a href="/courses?category=<?php echo urlencode($cat->url_category); ?>" class="card h-100 shadow-sm text-decoration-none" style="border: 1px solid #E5E7EB; border-left: 3px solid #6C0E10;">
                                <div class="card-body d-flex align-items-center">
                                    <div class="mr-3 d-flex align-items-center justify-content-center rounded" style="width:46px;height:46px;background:#111111;border:1px solid #111111;color:#FFFFFF;font-size:19px;flex-shrink:0;">
                                        <i class="<?php echo TemplateController::h($cat->icon_category ?: 'fas fa-graduation-cap'); ?>"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1" style="color:#2C2F36; font-weight:600;">
                                            <?php echo TemplateController::h($cat->name_category); ?>
                                        </h6>
                                        <p class="mb-0 small text-muted">
                                            <?php echo TemplateController::h($cat->description_category); ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
