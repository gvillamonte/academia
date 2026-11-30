<aside class="cms-sidebar">
    <div class="cms-brand">
        <div class="cms-brand-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div>
            <div class="cms-brand-title">ACADEMIA CIP</div>
            <div class="cms-brand-sub">Sistema E-Learning</div>
        </div>
    </div>

    <ul class="cms-nav">
        <li class="cms-nav-section">General</li>
        <li>
            <a href="/dashboard" class="<?php echo $currentRoute === 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Inicio / Resumen
            </a>
        </li>

        <li class="cms-nav-section">Catálogo Académico</li>
        <li>
            <a href="/categories" class="<?php echo $currentRoute === 'categories' ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i> Categorías
            </a>
        </li>
        <li>
            <a href="/subcategories" class="<?php echo $currentRoute === 'subcategories' ? 'active' : ''; ?>">
                <i class="fas fa-sitemap"></i> Subcategorías
            </a>
        </li>
        <li>
            <a href="/instructors" class="<?php echo $currentRoute === 'instructors' ? 'active' : ''; ?>">
                <i class="fas fa-chalkboard-teacher"></i> Instructores
            </a>
        </li>
        <li>
            <a href="/courses" class="<?php echo $currentRoute === 'courses' ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> Cursos
            </a>
        </li>

        <li class="cms-nav-section">Contenido E-Learning</li>
        <li>
            <a href="/sections" class="<?php echo $currentRoute === 'sections' ? 'active' : ''; ?>">
                <i class="fas fa-layer-group"></i> Secciones
            </a>
        </li>
        <li>
            <a href="/lessons" class="<?php echo $currentRoute === 'lessons' ? 'active' : ''; ?>">
                <i class="fas fa-play-circle"></i> Lecciones
            </a>
        </li>
        <li>
            <a href="/attachments" class="<?php echo $currentRoute === 'attachments' ? 'active' : ''; ?>">
                <i class="fas fa-paperclip"></i> Adjuntos / Recursos
            </a>
        </li>

        <li class="cms-nav-section">Operación y Comunidad</li>
        <li>
            <a href="/enrollments" class="<?php echo $currentRoute === 'enrollments' ? 'active' : ''; ?>">
                <i class="fas fa-clipboard-check"></i> Matrículas
            </a>
        </li>
        <li>
            <a href="/orders" class="<?php echo $currentRoute === 'orders' ? 'active' : ''; ?>">
                <i class="fas fa-receipt"></i> Órdenes y Ventas
            </a>
        </li>
        <li>
            <a href="/colegiados" class="<?php echo $currentRoute === 'colegiados' ? 'active' : ''; ?>">
                <i class="fas fa-id-card"></i> Colegiados CIP (-20%)
            </a>
        </li>
        <li>
            <a href="/users" class="<?php echo $currentRoute === 'users' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Usuarios
            </a>
        </li>
        <li>
            <a href="/coupons" class="<?php echo $currentRoute === 'coupons' ? 'active' : ''; ?>">
                <i class="fas fa-ticket-alt"></i> Cupones
            </a>
        </li>
        <li>
            <a href="/reviews" class="<?php echo $currentRoute === 'reviews' ? 'active' : ''; ?>">
                <i class="fas fa-star"></i> Reseñas
            </a>
        </li>
        <li>
            <a href="/certificates" class="<?php echo $currentRoute === 'certificates' ? 'active' : ''; ?>">
                <i class="fas fa-certificate"></i> Certificados
            </a>
        </li>
    </ul>

    <div class="cms-sidebar-footer">
        <div class="mb-2">
            <a href="<?php echo CmsTemplateController::h(CmsConfig::webUrl()); ?>" target="_blank" class="btn btn-cip-yellow btn-sm btn-block">
                <i class="fas fa-external-link-alt mr-1"></i> Ver Portal Web
            </a>
        </div>
        <a href="/logout" class="btn btn-outline-light btn-sm btn-block" style="border-color: rgba(255,255,255,0.55); color: #FFFFFF;">
            <i class="fas fa-sign-out-alt mr-1"></i> Cerrar sesión
        </a>
    </div>
</aside>
