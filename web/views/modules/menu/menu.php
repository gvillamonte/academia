<!-- =====================================
Menú Principal — Academia CIP
====================================== -->

<section class="menu-area">
    <div class="container-xl">
        <div class="row">
            <div class="col">
                <nav class="navbar navbar-expand-lg navbar-dark">

                    <!-- Menú Mobile -->
                    <ul class="mobile-header-buttons">
                        <li>
                            <a class="mobile-nav-trigger" href="#">
                                Menú <span></span>
                            </a>
                        </li>
                        <li>
                            <a class="mobile-search-trigger" href="#">
                                Buscar <span></span>
                            </a>
                        </li>
                    </ul>

                    <!-- Marca Institucional -->
                    <a href="/" class="navbar-brand">
                        <span class="brand-badge"><i class="fas fa-graduation-cap"></i></span>
                        <span class="brand-text">
                            <span>ACADEMIA CIP</span>
                            <small>Educación Continua</small>
                        </span>
                    </a>

                    <!-- Categorías Dinámicas desde API -->
                    <div class="main-nav-wrap">
                        <div class="mobile-overlay"></div>
                        <ul class="mobile-main-nav">
                            <div class="mobile-menu-helper-top"></div>

                            <li class="has-children">
                                <a href="/courses">
                                    <i class="fas fa-th d-inline"></i>
                                    <span>Categorías</span>
                                    <span class="has-sub-category">
                                        <i class="fas fa-angle-right"></i>
                                    </span>
                                </a>

                                <ul class="category corner-triangle top-left is-hidden">
                                    <li class="go-back">
                                        <a href="#">
                                            <i class="fas fa-angle-left"></i> Menú
                                        </a>
                                    </li>

                                    <?php foreach ($categories as $cat): ?>
                                        <li>
                                            <a href="/courses?category=<?php echo urlencode($cat->url_category); ?>">
                                                <span class="icon">
                                                    <i class="<?php echo TemplateController::h($cat->icon_category ?: 'fas fa-book'); ?>"></i>
                                                </span>
                                                <span><?php echo TemplateController::h($cat->name_category); ?></span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>

                                    <li class="all-category-devided">
                                        <a href="/courses">
                                            <span class="icon"><i class="fas fa-align-justify"></i></span>
                                            <span>Todos los cursos</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <div class="mobile-menu-helper-bottom"></div>
                        </ul>
                    </div>

                    <!-- Buscador Conectado al Catálogo -->
                    <form class="inline-form" action="/courses" method="get" style="width: 100%;">
                        <div class="input-group search-box mobile-search">
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                value="<?php echo TemplateController::h($_GET['search'] ?? ''); ?>"
                                placeholder="Buscar cursos de ingeniería, BIM, gestión..."
                            >
                            <div class="input-group-append">
                                <button class="btn" type="submit" title="Buscar">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Carrito de Compras Dinámico -->
                    <?php
                        $cartTotal = 0.0;
                        foreach ($cartCourses as $cc) {
                            $cartTotal += CoursesController::effectivePrice($cc, $colegiadoBenefit);
                        }
                    ?>
                    <div class="cart-box menu-icon-box" id="cart_items">
                        <div class="icon">
                            <a href="/checkout" title="Ver carrito de compras">
                                <i class="fas fa-shopping-cart"></i>
                            </a>
                            <span class="number"><?php echo count($cartCourses); ?></span>
                        </div>

                        <div class="dropdown course-list-dropdown corner-triangle top-right">
                            <?php if (!empty($cartCourses)): ?>
                                <div class="list-wrapper">
                                    <div class="item-list">
                                        <ul>
                                            <?php foreach ($cartCourses as $item): ?>
                                                <?php
                                                    $eff = CoursesController::effectivePrice($item, $colegiadoBenefit);
                                                    $compareOrig = max((float) ($item->price_course ?? 0), CoursesController::basePrice($item));
                                                ?>
                                                <li>
                                                    <div class="item clearfix">
                                                        <div class="item-image">
                                                            <a href="/course/<?php echo urlencode($item->url_course); ?>">
                                                                <img
                                                                    src="<?php echo TemplateController::h($item->image_course); ?>"
                                                                    alt="<?php echo TemplateController::h($item->title_course); ?>"
                                                                    class="img-fluid"
                                                                >
                                                            </a>
                                                        </div>
                                                        <div class="item-details">
                                                            <a href="/course/<?php echo urlencode($item->url_course); ?>">
                                                                <div class="course-name">
                                                                    <?php echo TemplateController::h($item->title_course); ?>
                                                                </div>
                                                                <div class="instructor-name">
                                                                    <?php echo TemplateController::h($item->instructor_course); ?>
                                                                </div>
                                                                <div class="item-price">
                                                                    <span class="current-price"><?php echo TemplateController::formatPrice($eff); ?></span>
                                                                    <?php if ($compareOrig > $eff && $eff > 0): ?>
                                                                        <span class="original-price"><?php echo TemplateController::formatPrice($compareOrig); ?></span>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>

                                    <div class="dropdown-footer">
                                        <div class="cart-total-price clearfix">
                                            <span>Total:</span>
                                            <div class="float-right">
                                                <span class="current-price font-weight-bold"><?php echo TemplateController::formatPrice($cartTotal); ?></span>
                                            </div>
                                        </div>
                                        <a href="/checkout">Ir al carrito</a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="empty-box text-center p-3">
                                    <p class="mb-2">Tu carrito está vacío.</p>
                                    <a href="/courses" class="btn btn-sm">Explorar cursos</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <span class="signin-box-move-desktop-helper"></span>

                    <!-- Acceso / Sesión de Usuario -->
                    <div class="sign-in-box btn-group">
                        <?php if ($currentUser): ?>
                            <div class="cip-user-nav">
                                <a href="/profile" class="btn btn-user-pill" title="Mi perfil y estado CIP">
                                    <i class="fas fa-user-circle mr-1"></i>
                                    <?php echo TemplateController::h($currentUser->name_user ?: 'Mi Perfil'); ?>
                                    <?php if (!empty($colegiadoBenefit['is_habilitado'])): ?>
                                        <span class="badge badge-success ml-1" style="font-size:10px;">CIP -<?php echo (int) $colegiadoBenefit['discount_pct']; ?>%</span>
                                    <?php endif; ?>
                                </a>
                                <a href="/my-courses" class="btn btn-sign-in" title="Mis cursos matriculados">
                                    <i class="fas fa-book-reader mr-1"></i> Cursos
                                </a>
                                <?php if (($currentUser->rol_user ?? '') === 'admin'): ?>
                                    <a href="<?php echo TemplateController::h(WebConfig::cmsUrl()); ?>" target="_blank" class="btn btn-sign-up" title="Abrir Panel Administrativo CMS">
                                        <i class="fas fa-cogs mr-1"></i> CMS
                                    </a>
                                <?php endif; ?>
                                <a href="/logout" class="btn btn-sign-in" title="Cerrar sesión">
                                    <i class="fas fa-sign-out-alt"></i>
                                </a>
                            </div>
                        <?php else: ?>
                            <a href="/login" class="btn btn-sign-in">Iniciar sesión</a>
                            <a href="/register" class="btn btn-sign-up">Registrarse</a>
                        <?php endif; ?>
                    </div>

                </nav>
            </div>
        </div>
    </div>
</section>
