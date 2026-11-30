<?php

require_once __DIR__ . '/../config/config.php';

class CmsCurlController
{
    public static function request(string $endpoint, string $method = 'GET', array $fields = []): object
    {
        $url = CmsConfig::apiUrl() . ltrim($endpoint, '/');
        $method = strtoupper($method);

        $curl = curl_init();

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . CmsConfig::apiKey(),
                'Accept: application/json',
            ],
        ];

        if (!empty($fields) && in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
            $options[CURLOPT_POSTFIELDS] = http_build_query($fields);
        }

        curl_setopt_array($curl, $options);

        $response = curl_exec($curl);
        $curlError = curl_error($curl);
        $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($response === false || $curlError !== '') {
            return (object) [
                'status' => 503,
                'results' => 'No se pudo conectar con la API: ' . $curlError,
            ];
        }

        $decoded = json_decode($response);
        if (!is_object($decoded)) {
            return (object) [
                'status' => $httpCode ?: 500,
                'results' => 'Respuesta inválida de la API',
            ];
        }

        return $decoded;
    }

    public static function healthCheck(): object
    {
        return self::request('', 'GET');
    }
}
