<?php

$filters = [
    'category' => $_GET['category'] ?? 'all',
    'search'   => trim((string) ($_GET['search'] ?? '')),
    'price'    => $_GET['price'] ?? 'all',
    'level'    => $_GET['level'] ?? 'all',
    'rating'   => $_GET['rating'] ?? 'all',
];
$viewMode = ($_GET['view'] ?? 'grid') === 'list' ? 'list' : 'grid';

$filteredCourses = CoursesController::getCourses($filters);

$activeCategoryName = 'Todos los cursos';
foreach ($categories as $cat) {
    if ($cat->url_category === $filters['category'] || (string) $cat->id_category === (string) $filters['category']) {
        $activeCategoryName = $cat->name_category;
        break;
    }
}

$buildQuery = static function (array $overrides = []) use ($filters, $viewMode): string {
    $params = array_merge($filters, ['view' => $viewMode], $overrides);
    $clean = [];
    foreach ($params as $k => $v) {
        if ($v !== '' && $v !== 'all' && !($k === 'view' && $v === 'grid')) {
            $clean[$k] = $v;
        }
    }
    return '/courses' . (!empty($clean) ? '?' . http_build_query($clean) : '');
};

include __DIR__ . '/modules/breadcrumb/breadcrumb.php';
?>

<!-- =====================================
Catálogo de Cursos (Conectado a la API)
====================================== -->
<section class="category-course-list-area py-4">
    <div class="container">
        <div class="category-filter-box filter-box clearfix mb-4 p-3 bg-white rounded shadow-sm d-flex justify-content-between align-items-center">
            <div>
                <strong>Mostrando <?php echo count($filteredCourses); ?> curso(s)</strong>
                <?php if ($filters['search'] !== ''): ?>
                    <span class="ml-2 text-muted">para "<?php echo TemplateController::h($filters['search']); ?>"</span>
                <?php endif; ?>
            </div>
            <div>
                <a href="<?php echo TemplateController::h($buildQuery(['view' => 'grid'])); ?>"
                   class="mr-2 <?php echo $viewMode === 'grid' ? 'font-weight-bold' : 'text-muted'; ?>"
                   style="font-size: 19px;" title="Vista en cuadrícula">
                    <i class="fas fa-th"></i>
                </a>
                <a href="<?php echo TemplateController::h($buildQuery(['view' => 'list'])); ?>"
                   class="mr-2 <?php echo $viewMode === 'list' ? 'font-weight-bold' : 'text-muted'; ?>"
                   style="font-size: 19px;" title="Vista en lista">
                    <i class="fas fa-th-list"></i>
                </a>
                <a href="/courses" class="text-muted" style="font-size: 19px;" title="Restablecer filtros">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </div>

        <div class="row">
            <?php
                include __DIR__ . '/modules/filters/filters.php';
                if ($viewMode === 'list') {
                    include __DIR__ . '/modules/list/list.php';
                } else {
                    include __DIR__ . '/modules/grid/grid.php';
                }
            ?>
        </div>
    </div>
</section>
