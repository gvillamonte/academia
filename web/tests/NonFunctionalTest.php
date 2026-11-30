<?php

require_once __DIR__ . '/TestSupport.php';

/**
 * 4.2.6 Pruebas No Funcionales (Rendimiento, Estabilidad bajo Carga y Peso de Respuesta)
 */
class NonFunctionalTest
{
    public function testWebLoginAverageResponseTimeUnder500Ms(): string
    {
        $times = [];
        for ($i = 0; $i < 5; $i++) {
            $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
            TestSupport::assertSame(200, $res['http_code'], 'Respuesta debe ser HTTP 200 en iteración ' . ($i + 1));
            $times[] = $res['time_ms'];
        }

        $avg = round(array_sum($times) / count($times), 2);
        $max = max($times);
        TestSupport::assertTrue($avg < 500, "Tiempo promedio de /login demasiado alto: {$avg} ms");

        return "avg={$avg} ms, max={$max} ms (5 req)";
    }

    public function testApiCategoriesThroughputAndStabilityUnderRepeatedRequests(): string
    {
        $times = [];
        $iterations = 10;

        for ($i = 0; $i < $iterations; $i++) {
            $res = TestSupport::httpRequest(
                'GET',
                TestSupport::API_URL . '/categories',
                ['Authorization: ' . TestSupport::API_KEY]
            );
            TestSupport::assertSame(200, $res['http_code'], "API falló en petición #" . ($i + 1));
            $times[] = $res['time_ms'];
        }

        $avg = round(array_sum($times) / count($times), 2);
        TestSupport::assertTrue($avg < 500, "Tiempo promedio de API demasiado alto: {$avg} ms");

        return "{$iterations}/{$iterations} HTTP 200, avg={$avg} ms";
    }

    public function testLoginHtmlPayloadWeightAndZeroPhpWarnings(): string
    {
        $res = TestSupport::httpRequest('GET', TestSupport::WEB_URL . '/login');
        $bytes = strlen($res['body']);
        $kb = round($bytes / 1024, 2);

        TestSupport::assertTrue($kb < 100, "HTML de /login supera 100 KB ({$kb} KB)");
        TestSupport::assertTrue(!preg_match('/(Fatal error|Warning:|Notice:|Deprecated:)\s/i', $res['body']), 'La página no debe exponer avisos ni errores PHP en el HTML');

        return "peso={$kb} KB, 0 warnings PHP";
    }
}
