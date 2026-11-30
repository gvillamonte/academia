<!-- =====================================
Encabezado Catálogo de Cursos
====================================== -->

<section class="category-header-area">
    <div class="container-lg">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/"><i class="fas fa-home"></i> Inicio</a></li>
                        <li class="breadcrumb-item"><a href="/courses">Cursos</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php echo TemplateController::h($activeCategoryName); ?>
                        </li>
                    </ol>
                </nav>
                <h1 class="category-name">
                    <?php echo TemplateController::h($activeCategoryName); ?>
                </h1>
            </div>
        </div>
    </div>
</section>
