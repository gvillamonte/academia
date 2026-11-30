<?php

class TestSupport
{
    public const WEB_URL = 'http://web.academy.com';
    public const API_URL = 'http://api.academy.com';
    public const CMS_URL = 'http://cms.academy.com';
    public const API_KEY = 'sfgfgdfhdfhdgfhrtwertwedsfasdfasde';

    public static function assertTrue(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    public static function assertSame($expected, $actual, string $message): void
    {
        if ($expected !== $actual) {
            throw new RuntimeException(
                $message . ' | Esperado: ' . var_export($expected, true) . ', Obtenido: ' . var_export($actual, true)
            );
        }
    }

    /**
     * Ejecuta una petición HTTP real mediante cURL midiendo tiempo en ms.
     *
     * @return array{http_code: int, body: string, headers: string, time_ms: float, error: ?string}
     */
    public static function httpRequest(
        string $method,
        string $url,
        array $headers = [],
        ?array $postFields = null,
        ?string $cookieFile = null
    ): array {
        $ch = curl_init();
        $opts = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_FOLLOWLOCATION => false,
        ];

        if ($postFields !== null) {
            $opts[CURLOPT_POSTFIELDS] = http_build_query($postFields);
        }

        if ($cookieFile !== null) {
            $opts[CURLOPT_COOKIEJAR] = $cookieFile;
            $opts[CURLOPT_COOKIEFILE] = $cookieFile;
        }

        curl_setopt_array($ch, $opts);
        $start = microtime(true);
        $raw = curl_exec($ch);
        $elapsedMs = round((microtime(true) - $start) * 1000, 2);

        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $error = curl_errno($ch) ? curl_error($ch) : null;
        curl_close($ch);

        if ($raw === false) {
            return [
                'http_code' => $httpCode,
                'body' => '',
                'headers' => '',
                'time_ms' => $elapsedMs,
                'error' => $error,
            ];
        }

        return [
            'http_code' => $httpCode,
            'headers' => substr($raw, 0, $headerSize),
            'body' => substr($raw, $headerSize),
            'time_ms' => $elapsedMs,
            'error' => $error,
        ];
    }

    /**
     * Ejecuta todos los métodos test* de una clase de pruebas.
     *
     * @return array{passed: int, failed: int, details: array<int, array{name: string, status: string, note: string}>}
     */
    public static function runSuite(object $suite, string $title): array
    {
        $methods = array_filter(
            get_class_methods($suite),
            fn (string $m): bool => str_starts_with($m, 'test')
        );

        echo "\n=== {$title} ===\n";
        $passed = 0;
        $failed = 0;
        $details = [];

        foreach ($methods as $method) {
            try {
                $note = $suite->{$method}();
                $passed++;
                $noteStr = is_string($note) && $note !== '' ? " ({$note})" : '';
                echo "  [PASS] {$method}{$noteStr}\n";
                $details[] = ['name' => $method, 'status' => 'PASS', 'note' => (string) ($note ?? '')];
            } catch (Throwable $e) {
                $failed++;
                echo "  [FAIL] {$method} -> {$e->getMessage()}\n";
                $details[] = ['name' => $method, 'status' => 'FAIL', 'note' => $e->getMessage()];
            }
        }

        echo "  Subtotal: {$passed} aprobadas, {$failed} fallidas.\n";

        return ['passed' => $passed, 'failed' => $failed, 'details' => $details];
    }
}
