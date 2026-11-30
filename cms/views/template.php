<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$routesArray = array_values(array_filter(explode('/', (string) $requestPath)));
$currentRoute = $routesArray[0] ?? 'dashboard';

if ($currentRoute === 'logout') {
    AdminsController::logout();
}

$cmsAdmin = $_SESSION['cms_admin'] ?? null;
$loginAlert = null;

if (!$cmsAdmin) {
    $loginAlert = AdminsController::handleLogin();
    $currentRoute = 'login';
} elseif ($currentRoute === 'login') {
    header('Location: /dashboard');
    exit;
}

$allowedRoutes = [
    'dashboard',
    'categories',
    'subcategories',
    'instructors',
    'courses',
    'sections',
    'lessons',
    'attachments',
    'enrollments',
    'colegiados',
    'users',
    'coupons',
    'reviews',
    'certificates',
    'orders',
];
if ($cmsAdmin && !in_array($currentRoute, $allowedRoutes, true)) {
    $currentRoute = 'dashboard';
}

$apiHealth = CmsCurlController::healthCheck();
$apiConnected = isset($apiHealth->status) && (int) $apiHealth->status === 200;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel CMS — Academia CIP</title>
    <link rel="stylesheet" href="/views/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/views/assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="/views/assets/css/cms.css?v=3">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php if (!$cmsAdmin): ?>
    <?php include __DIR__ . '/pages/login/login.php'; ?>
<?php else: ?>
    <div class="cms-wrapper">
        <?php include __DIR__ . '/modules/sidebar.php'; ?>

        <div class="cms-main">
            <?php include __DIR__ . '/modules/topbar.php'; ?>

            <main class="cms-content">
                <?php include __DIR__ . '/pages/' . $currentRoute . '/' . $currentRoute . '.php'; ?>
            </main>

            <footer class="px-4 py-3 bg-white border-top small text-muted d-flex justify-content-between flex-wrap">
                <span><strong>Academia CIP</strong> — Panel Administrativo CMS (MVC)</span>
                <span>Conectado a API: <code><?php echo CmsTemplateController::h(CmsConfig::apiUrl()); ?></code></span>
            </footer>
        </div>
    </div>
<?php endif; ?>

<script src="/views/assets/js/jquery-3.3.1.min.js"></script>
<script src="/views/assets/js/popper.min.js"></script>
<script src="/views/assets/js/bootstrap.min.js"></script>
<script src="/views/assets/js/cms.js"></script>
</body>
</html>
