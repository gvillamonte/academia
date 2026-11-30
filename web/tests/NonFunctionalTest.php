<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/TestSupport.php';

/**
 * 4.2.6 Pruebas No Funcionales (Rendimiento, Estabilidad bajo Carga y Peso de Respuesta)
 */
class NonFunctionalTest extends TestCase
{
    public function testWebLoginAverageResponseTimeUnder500Ms(): void
    {
        $times = [];
        for ($i = 0; $i < 5; $i++) {
            $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
            $this->assertSame(200, $res['http_code'], 'Respuesta debe ser HTTP 200 en iteración ' . ($i + 1));
            $times[] = $res['time_ms'];
        }

        $avg = round(array_sum($times) / count($times), 2);
        $this->assertLessThan(500.0, $avg, "Tiempo promedio de /login demasiado alto: {$avg} ms");
    }

    public function testApiCategoriesThroughputAndStabilityUnderRepeatedRequests(): void
    {
        $times = [];
        $iterations = 10;

        for ($i = 0; $i < $iterations; $i++) {
            $res = TestSupport::httpRequest(
                'GET',
                TestSupport::API_URL . '/categories',
                ['Authorization: ' . TestSupport::API_KEY]
            );
            $this->assertSame(200, $res['http_code'], 'API falló en petición #' . ($i + 1));
            $times[] = $res['time_ms'];
        }

        $avg = round(array_sum($times) / count($times), 2);
        $this->assertLessThan(500.0, $avg, "Tiempo promedio de API demasiado alto: {$avg} ms");
    }

    public function testLoginHtmlPayloadWeightAndZeroPhpWarnings(): void
    {
        $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
        $kb = round(strlen($res['body']) / 1024, 2);

        $this->assertLessThan(100.0, $kb, "HTML de /login supera 100 KB ({$kb} KB)");
        $this->assertDoesNotMatchRegularExpression(
            '/(Fatal error|Warning:|Notice:|Deprecated:)\s/i',
            $res['body'],
            'La página no debe exponer avisos ni errores PHP en el HTML'
        );
    }
}
