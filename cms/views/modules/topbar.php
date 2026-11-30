<?php
$pageTitles = [
    'dashboard'     => 'Panel E-Learning',
    'categories'    => 'Gestor de Categorías',
    'subcategories' => 'Gestor de Subcategorías',
    'instructors'   => 'Gestor de Instructores',
    'courses'       => 'Gestor de Cursos',
    'sections'      => 'Gestor de Secciones',
    'lessons'       => 'Gestor de Lecciones',
    'attachments'   => 'Gestor de Adjuntos y Recursos',
    'enrollments'   => 'Gestor de Matrículas',
    'orders'        => 'Gestor de Órdenes y Ventas',
    'colegiados'    => 'Gestor de Colegiados CIP',
    'users'         => 'Gestor de Usuarios',
    'coupons'       => 'Gestor de Cupones y Descuentos',
    'reviews'       => 'Gestor de Reseñas y Valoraciones',
    'certificates'  => 'Gestor de Certificados',
];
?>
<header class="cms-topbar">
    <div class="d-flex align-items-center">
        <h5 class="mb-0" style="color: #2C2F36; font-weight: 600;">
            <?php echo CmsTemplateController::h($pageTitles[$currentRoute] ?? 'Panel CMS'); ?>
        </h5>
        <span class="badge ml-3 <?php echo $apiConnected ? 'badge-cip-yellow' : 'badge-danger'; ?>">
            <i class="fas <?php echo $apiConnected ? 'fa-check-circle' : 'fa-times-circle'; ?> mr-1"></i>
            API <?php echo $apiConnected ? 'Conectada' : 'Sin conexión'; ?>
        </span>
    </div>

    <div class="d-flex align-items-center">
        <span class="mr-3 small text-muted">
            <i class="fas fa-user-shield mr-1" style="color: #6C0E10;"></i>
            <?php echo CmsTemplateController::h(trim(($cmsAdmin->name_user ?? '') . ' ' . ($cmsAdmin->lastname_user ?? '')) ?: ($cmsAdmin->email_user ?? 'Admin')); ?>
        </span>
        <a href="<?php echo CmsTemplateController::h(CmsConfig::webUrl()); ?>" target="_blank" class="btn btn-outline-cip btn-sm mr-2">
            <i class="fas fa-globe mr-1"></i> Portal Web
        </a>
        <a href="/logout" class="btn btn-sm btn-light border text-dark">
            Salir
        </a>
    </div>
</header>
