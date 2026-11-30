<?php

require_once __DIR__ . '/../controllers/template.controller.php';

class TemplateControllerTest
{
    private int $passed = 0;
    private int $failed = 0;
    private int $assertions = 0;
    /** @var string[] */
    private array $failures = [];

    private function assertSame($expected, $actual, string $message): void
    {
        $this->assertions++;
        if ($expected !== $actual) {
            throw new RuntimeException(
                $message . ' | Esperado: ' . var_export($expected, true) . ', Obtenido: ' . var_export($actual, true)
            );
        }
    }

    public function testPageTitleResolvesRegisteredRoutes(): void
    {
        $expectedMap = [
            ''           => 'Inicio | Academia CIP',
            'home'       => 'Inicio | Academia CIP',
            'courses'    => 'Cursos | Academia CIP',
            'course'     => 'Detalle del Curso | Academia CIP',
            'checkout'   => 'Carrito de Compras | Academia CIP',
            'login'      => 'Iniciar Sesión | Academia CIP',
            'register'   => 'Crear Cuenta | Academia CIP',
            'my-courses' => 'Mis Cursos | Academia CIP',
            'profile'    => 'Mi Perfil | Academia CIP',
            'about'      => 'Nosotros | Academia CIP',
            'policy'     => 'Política de Privacidad | Academia CIP',
            'terms'      => 'Términos y Condiciones | Academia CIP',
        ];

        foreach ($expectedMap as $route => $expectedTitle) {
            $this->assertSame(
                $expectedTitle,
                TemplateController::pageTitle($route),
                "El título dinámico para la ruta '{$route}' debe coincidir"
            );
        }
    }

    public function testPageTitleNormalizesWhitespaceAndCase(): void
    {
        $this->assertSame(
            'Iniciar Sesión | Academia CIP',
            TemplateController::pageTitle('  LOGIN  '),
            'Debe normalizar espacios y mayúsculas en la ruta'
        );
        $this->assertSame(
            'Cursos | Academia CIP',
            TemplateController::pageTitle('Courses'),
            'Debe resolver rutas sin sensibilidad a mayúsculas'
        );
    }

    public function testPageTitleReturnsDefaultForUnregisteredRoutes(): void
    {
        $defaultTitle = 'Academia CIP — Plataforma de Educación Online';

        $this->assertSame(
            $defaultTitle,
            TemplateController::pageTitle('ruta-inexistente'),
            'Una ruta no registrada debe devolver el título por defecto'
        );
        $this->assertSame(
            $defaultTitle,
            TemplateController::pageTitle('panel-desconocido/404'),
            'Cualquier ruta fuera de la lista blanca debe devolver el título por defecto'
        );
    }

    public function getSummary(): array
    {
        return [
            'suite' => 'TemplateController (web/controllers/template.controller.php)',
            'passed' => $this->passed,
            'failed' => $this->failed,
            'assertions' => $this->assertions,
            'failures' => $this->failures,
        ];
    }

    public function runAll(): int
    {
        $this->passed = 0;
        $this->failed = 0;
        $this->assertions = 0;
        $this->failures = [];

        $methods = array_filter(
            get_class_methods($this),
            fn (string $method): bool => str_starts_with($method, 'test')
        );

        echo "=== [Suite 2] Pruebas Unitarias: TemplateController (web/controllers/template.controller.php) ===\n";

        foreach ($methods as $method) {
            try {
                $this->{$method}();
                $this->passed++;
                echo "  [PASS] {$method}\n";
            } catch (Throwable $e) {
                $this->failed++;
                $this->failures[] = "{$method}: {$e->getMessage()}";
                echo "  [FAIL] {$method} -> {$e->getMessage()}\n";
            }
        }

        echo "  Subtotal: {$this->passed} aprobadas, {$this->failed} fallidas ({$this->assertions} aserciones).\n\n";

        return $this->failed === 0 ? 0 : 1;
    }
}
