<?php

require_once __DIR__ . '/TestSupport.php';
require_once __DIR__ . '/../controllers/login.controller.php';

/**
 * 4.2.2 Pruebas de Integración (Web <-> API REST <-> MySQL DBAcademiaCip <-> CMS)
 */
class IntegrationTest
{
    public function testWebLoginAuthenticatesAgainstLiveApiAndMySql(): string
    {
        $result = LoginController::authenticate('efrain@academy.com', 'password123');

        TestSupport::assertSame('success', $result['status'], 'El login real contra API + MySQL debe retornar éxito: ' . $result['message']);
        TestSupport::assertTrue(!empty($result['user']['token_user']), 'La API debe devolver un token JWT válido');
        TestSupport::assertTrue(!isset($result['user']['password_user']), 'La API no debe exponer el hash password_user');

        return 'JWT emitido para id_user=' . ($result['user']['id_user'] ?? '?');
    }

    public function testWebLoginRejectsWrongPasswordAgainstLiveApi(): string
    {
        $result = LoginController::authenticate('efrain@academy.com', 'claveIncorrecta99');

        TestSupport::assertSame('error', $result['status'], 'Contraseña incorrecta contra API real debe fallar');
        TestSupport::assertTrue(
            str_contains($result['message'], 'Contraseña incorrecta'),
            'Debe devolver mensaje de contraseña incorrecta'
        );

        return 'HTTP 400 manejado correctamente';
    }

    public function testApiRelationsJoinProductsAndCategoriesInDatabase(): string
    {
        $url = TestSupport::API_URL . '/relations?rel=products,categories&type=product,category&select=name_product,name_category';
        $res = TestSupport::httpRequest('GET', $url, ['Authorization: ' . TestSupport::API_KEY]);

        TestSupport::assertSame(200, $res['http_code'], 'GET /relations debe responder HTTP 200');
        $json = json_decode($res['body'], true);
        TestSupport::assertTrue(is_array($json) && ($json['total'] ?? 0) >= 2, 'Debe retornar al menos 2 registros relacionados');

        return 'total=' . $json['total'] . ', ' . $res['time_ms'] . ' ms';
    }

    public function testAllThreeVirtualDomainsRespondSimultaneously(): string
    {
        $web = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
        $api = TestSupport::httpRequest('GET', TestSupport::API_URL . '/categories', ['Authorization: ' . TestSupport::API_KEY]);
        $cms = TestSupport::httpRequest('GET', TestSupport::CMS_URL . '/');

        TestSupport::assertSame(200, $web['http_code'], 'web.academy.com/login debe responder 200');
        TestSupport::assertSame(200, $api['http_code'], 'api.academy.com/categories debe responder 200');
        TestSupport::assertSame(200, $cms['http_code'], 'cms.academy.com debe responder 200');
        TestSupport::assertTrue(str_contains($cms['body'], 'CMS'), 'cms.academy.com debe mostrar contenido del CMS');

        return 'web=200, api=200, cms=200';
    }
}
