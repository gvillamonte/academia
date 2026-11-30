<!-- =====================================
Footer — Academia CIP
====================================== -->

<footer class="footer-area d-print-none">
    <div class="container-xl">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <p class="copyright-text">
                    <strong><i class="fas fa-graduation-cap mr-1"></i> ACADEMIA CIP</strong> &copy; <?php echo date('Y'); ?> — Plataforma de Capacitación y Educación Continua.
                </p>
            </div>

            <div class="col-md-6">
                <ul class="nav justify-content-md-end footer-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="/courses">Cursos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about">Acerca de nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/policy">Políticas de privacidad</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/terms">Términos y condiciones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo TemplateController::h(WebConfig::cmsUrl()); ?>" target="_blank">
                            <i class="fas fa-user-shield mr-1"></i>Panel CMS
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>
