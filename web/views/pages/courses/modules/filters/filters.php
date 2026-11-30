<!-- =====================================
Panel de Filtros Dinámicos
====================================== -->

<div class="col-lg-3 filter-area mb-4">
    <div class="card shadow-sm">
        <a href="#collapseFilter" data-toggle="collapse" aria-expanded="true" aria-controls="collapseFilter" style="color: unset;">
            <div class="card-header filter-card-header" id="headingOne">
                <h6 class="mb-0">
                    Filtros <i class="fas fa-sliders-h float-right"></i>
                </h6>
            </div>
        </a>

        <div id="collapseFilter" class="collapse show" aria-labelledby="headingOne">
            <form method="get" action="/courses" id="courseFilterForm">
                <?php if ($filters['search'] !== ''): ?>
                    <input type="hidden" name="search" value="<?php echo TemplateController::h($filters['search']); ?>">
                <?php endif; ?>
                <?php if ($viewMode === 'list'): ?>
                    <input type="hidden" name="view" value="list">
                <?php endif; ?>

                <div class="card-body">
                    <!-- Categorías -->
                    <div class="filter_type">
                        <h6>Categorías</h6>
                        <ul class="list-unstyled">
                            <li>
                                <input type="radio" id="category_all" name="category" class="custom-radio" value="all"
                                    <?php echo $filters['category'] === 'all' ? 'checked' : ''; ?>
                                    onchange="this.form.submit()">
                                <label for="category_all">Todas las categorías</label>
                            </li>
                            <?php foreach ($categories as $cat): ?>
                                <li>
                                    <input type="radio" id="cat_<?php echo (int) $cat->id_category; ?>" name="category"
                                        class="custom-radio" value="<?php echo TemplateController::h($cat->url_category); ?>"
                                        <?php echo ($filters['category'] === $cat->url_category || (string) $filters['category'] === (string) $cat->id_category) ? 'checked' : ''; ?>
                                        onchange="this.form.submit()">
                                    <label for="cat_<?php echo (int) $cat->id_category; ?>">
                                        <?php echo TemplateController::h($cat->name_category); ?>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <hr>

                    <!-- Precio -->
                    <div class="filter_type">
                        <h6>Precio</h6>
                        <ul class="list-unstyled">
                            <li>
                                <input type="radio" id="price_all" name="price" class="custom-radio" value="all"
                                    <?php echo $filters['price'] === 'all' ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <label for="price_all">Todos</label>
                            </li>
                            <li>
                                <input type="radio" id="price_free" name="price" class="custom-radio" value="free"
                                    <?php echo $filters['price'] === 'free' ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <label for="price_free">Gratuitos</label>
                            </li>
                            <li>
                                <input type="radio" id="price_paid" name="price" class="custom-radio" value="paid"
                                    <?php echo $filters['price'] === 'paid' ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <label for="price_paid">De pago</label>
                            </li>
                        </ul>
                    </div>

                    <hr>

                    <!-- Nivel -->
                    <div class="filter_type">
                        <h6>Nivel</h6>
                        <ul class="list-unstyled">
                            <?php foreach (['all' => 'Todos', 'Principiante' => 'Principiante', 'Intermedio' => 'Intermedio', 'Avanzado' => 'Avanzado'] as $val => $lbl): ?>
                                <li>
                                    <input type="radio" id="lvl_<?php echo TemplateController::h($val); ?>" name="level"
                                        class="custom-radio" value="<?php echo TemplateController::h($val); ?>"
                                        <?php echo strcasecmp($filters['level'], $val) === 0 ? 'checked' : ''; ?>
                                        onchange="this.form.submit()">
                                    <label for="lvl_<?php echo TemplateController::h($val); ?>"><?php echo TemplateController::h($lbl); ?></label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <hr>

                    <!-- Calificación -->
                    <div class="filter_type">
                        <h6>Calificación mínima</h6>
                        <ul class="list-unstyled mb-0">
                            <li>
                                <input type="radio" id="rating_all" name="rating" class="custom-radio" value="all"
                                    <?php echo $filters['rating'] === 'all' ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <label for="rating_all">Todas</label>
                            </li>
                            <?php for ($r = 4; $r >= 3; $r--): ?>
                                <li>
                                    <input type="radio" id="rating_<?php echo $r; ?>" name="rating" class="custom-radio" value="<?php echo $r; ?>"
                                        <?php echo (string) $filters['rating'] === (string) $r ? 'checked' : ''; ?> onchange="this.form.submit()">
                                    <label for="rating_<?php echo $r; ?>">
                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                            <i class="<?php echo $s <= $r ? 'fas' : 'far'; ?> fa-star" style="color: #6C0E10;"></i>
                                        <?php endfor; ?>
                                        <span class="small text-muted ml-1"><?php echo $r; ?>.0+</span>
                                    </label>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </div>

                    <div class="mt-3">
                        <a href="/courses" class="btn btn-outline-cip btn-block btn-sm">
                            Limpiar filtros
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
