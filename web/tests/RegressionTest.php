<?php

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/../controllers/template.controller.php';

/**
 * 4.2.4 Pruebas de Regresión (Sintaxis global, rutas y enlaces críticos)
 */
class RegressionTest
{
    public function testAllProjectPhpFilesPassSyntaxLint(): string
    {
        $root = realpath(__DIR__ . '/../..');
        $dirs = ['web', 'api', 'cms'];
        $checked = 0;

        foreach ($dirs as $dir) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($root . DIRECTORY_SEPARATOR . $dir)
            );
            foreach ($iterator as $file) {
                if (!$file->isFile() || $file->getExtension() !== 'php') {
                    continue;
                }
                if (str_contains($file->getPathname(), DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR)) {
                    continue;
                }
                $output = [];
                $code = 0;
                exec('php -l ' . escapeshellarg($file->getPathname()) . ' 2>&1', $output, $code);
                TestSupport::assertSame(0, $code, 'Error de sintaxis PHP en ' . $file->getPathname() . ': ' . implode(' ', $output));
                $checked++;
            }
        }

        TestSupport::assertTrue($checked >= 35, 'Deben verificarse al menos 35 archivos PHP');

        return "{$checked} archivos PHP sin errores";
    }

    public function testLoginPageMaintainsCleanLinksAndToggleCompat(): string
    {
        $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
        TestSupport::assertSame(200, $res['http_code'], 'GET /login debe devolver 200');
        TestSupport::assertTrue(!str_contains($res['body'], 'href="login.html"'), 'Regresión: reapareció href="login.html"');
        TestSupport::assertTrue(!str_contains($res['body'], 'href="register.html"'), 'Regresión: reapareció href="register.html"');
        TestSupport::assertTrue(str_contains($res['body'], 'var toggoleForm = toggleForm;'), 'Debe conservar alias de compatibilidad toggoleForm');

        return 'Sin regresiones de enlaces ni JS';
    }

    public function testDynamicPageTitlesAcrossAllRegisteredRoutes(): string
    {
        $expected = [
            '' => 'Inicio | Academia Online',
            'courses' => 'Cursos | Academia Online',
            'course' => 'Detalle del Curso | Academia Online',
            'checkout' => 'Carrito de Compras | Academia Online',
            'login' => 'Iniciar Sesión | Academia Online',
            'register' => 'Crear Cuenta | Academia Online',
            'about' => 'Nosotros | Academia Online',
            'policy' => 'Política de Privacidad | Academia Online',
            'terms' => 'Términos y Condiciones | Academia Online',
        ];

        foreach ($expected as $route => $title) {
            TestSupport::assertSame($title, TemplateController::pageTitle($route), "Título incorrecto en ruta '{$route}'");
        }

        return count($expected) . ' títulos verificados';
    }
}
