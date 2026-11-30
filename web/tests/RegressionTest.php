<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/../controllers/template.controller.php';

/**
 * 4.2.4 Pruebas de Regresión (Sintaxis global, rutas y enlaces críticos)
 */
class RegressionTest extends TestCase
{
    public function testAllProjectPhpFilesPassSyntaxLint(): void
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
                $this->assertSame(0, $code, 'Error de sintaxis PHP en ' . $file->getPathname() . ': ' . implode(' ', $output));
                $checked++;
            }
        }

        $this->assertGreaterThanOrEqual(35, $checked, 'Deben verificarse al menos 35 archivos PHP');
    }

    public function testLoginPageMaintainsCleanLinksAndToggleCompat(): void
    {
        $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
        $this->assertSame(200, $res['http_code']);
        $this->assertStringNotContainsString('href="login.html"', $res['body']);
        $this->assertStringNotContainsString('href="register.html"', $res['body']);
        $this->assertStringContainsString('var toggoleForm = toggleForm;', $res['body']);
    }

    public function testDynamicPageTitlesAcrossAllRegisteredRoutes(): void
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
            $this->assertSame($title, TemplateController::pageTitle($route), "Título incorrecto en ruta '{$route}'");
        }
    }
}
