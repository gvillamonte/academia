<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/colegiados.controller.php';
require_once __DIR__ . '/courses.controller.php';
require_once __DIR__ . '/users.controller.php';

class TemplateController
{
    public function index(): void
    {
        include __DIR__ . '/../views/template.php';
    }

    public static function pageTitle(string $route = ''): string
    {
        $titles = [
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

        $key = strtolower(trim($route));

        return $titles[$key] ?? 'Academia CIP — Plataforma de Educación Online';
    }

    public static function h(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function formatPrice(float $price): string
    {
        if ($price <= 0) {
            return 'Gratis';
        }
        return 'S/ ' . number_format($price, 2);
    }

    public static function renderStars(float $rating): string
    {
        $html = '';
        $rounded = (int) round($rating);
        for ($i = 1; $i <= 5; $i++) {
            $cls = $i <= $rounded ? 'fas fa-star filled' : 'fas fa-star';
            $html .= '<i class="' . $cls . '"></i>';
        }
        return $html;
    }

    public static function getCartCourses(array $allCourses): array
    {
        $cartIds = $_SESSION['academy_cart'] ?? [];
        if (empty($cartIds) || empty($allCourses)) {
            return [];
        }

        $indexed = [];
        foreach ($allCourses as $c) {
            $indexed[(int) $c->id_course] = $c;
        }

        $items = [];
        foreach ($cartIds as $id) {
            $id = (int) $id;
            if (isset($indexed[$id])) {
                $items[] = $indexed[$id];
            }
        }
        return $items;
    }
}
