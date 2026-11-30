<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/../controllers/login.controller.php';

/**
 * 4.2.2 Pruebas de Integración (Web <-> API REST <-> MySQL DBAcademiaCip <-> CMS)
 */
class IntegrationTest extends TestCase
{
    public function testWebLoginAuthenticatesAgainstLiveApiAndMySql(): void
    {
        $result = LoginController::authenticate('efrain@academy.com', 'password123');

        $this->assertSame('success', $result['status'], 'El login real contra API + MySQL debe retornar éxito: ' . $result['message']);
        $this->assertNotEmpty($result['user']['token_user'] ?? null, 'La API debe devolver un token JWT válido');
        $this->assertArrayNotHasKey('password_user', $result['user'], 'La API no debe exponer el hash password_user');
    }

    public function testWebLoginRejectsWrongPasswordAgainstLiveApi(): void
    {
        $result = LoginController::authenticate('efrain@academy.com', 'claveIncorrecta99');

        $this->assertSame('error', $result['status'], 'Contraseña incorrecta contra API real debe fallar');
        $this->assertStringContainsString('Contraseña incorrecta', $result['message']);
    }

    public function testApiRelationsJoinProductsAndCategoriesInDatabase(): void
    {
        $url = TestSupport::API_URL . '/relations?rel=products,categories&type=product,category&select=name_product,name_category';
        $res = TestSupport::httpRequest('GET', $url, ['Authorization: ' . TestSupport::API_KEY]);

        $this->assertSame(200, $res['http_code'], 'GET /relations debe responder HTTP 200');
        $json = json_decode($res['body'], true);
        $this->assertIsArray($json);
        $this->assertGreaterThanOrEqual(2, $json['total'] ?? 0, 'Debe retornar al menos 2 registros relacionados');
    }

    public function testAllThreeVirtualDomainsRespondSimultaneously(): void
    {
        $web = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
        $api = TestSupport::httpRequest('GET', TestSupport::API_URL . '/categories', ['Authorization: ' . TestSupport::API_KEY]);
        $cms = TestSupport::httpRequest('GET', TestSupport::CMS_URL . '/');

        $this->assertSame(200, $web['http_code'], 'web.academy.com/login debe responder 200');
        $this->assertSame(200, $api['http_code'], 'api.academy.com/categories debe responder 200');
        $this->assertSame(200, $cms['http_code'], 'cms.academy.com debe responder 200');
        $this->assertStringContainsString('CMS', $cms['body']);
    }
}
