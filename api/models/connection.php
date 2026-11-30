<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/get.model.php';

class Connection
{
    /*=============================================
    Información de la base de datos
    =============================================*/

    static public function infoDatabase()
    {
        return array(
            'host'     => ApiConfig::get('DB_HOST', '127.0.0.1'),
            'port'     => ApiConfig::get('DB_PORT', '3306'),
            'database' => ApiConfig::get('DB_NAME', 'dbacademiacip'),
            'user'     => ApiConfig::get('DB_USER', 'root'),
            'pass'     => ApiConfig::get('DB_PASS', ''),
        );
    }

    /*=============================================
    APIKEY
    =============================================*/

    static public function apikey()
    {
        return ApiConfig::get('API_KEY', 'sfgfgdfhdfhdgfhrtwertwedsfasdfasde');
    }

    /*=============================================
    Secreto JWT
    =============================================*/

    static public function jwtSecret()
    {
        return ApiConfig::get('JWT_SECRET', 'dfhsdfg34dfchs4xgsrsdry46');
    }

    /*=============================================
    Acceso público (tablas sin API Key)
    =============================================*/

    static public function publicAccess()
    {
        return array();
    }

    /*=============================================
    Leer cabecera Authorization (Windows + Ubuntu)
    =============================================*/

    static public function getAuthorizationHeader()
    {
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            if (is_array($headers)) {
                foreach ($headers as $key => $value) {
                    if (strtolower((string) $key) === 'authorization') {
                        return trim((string) $value);
                    }
                }
            }
        }

        if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
            return trim((string) $_SERVER['HTTP_AUTHORIZATION']);
        }

        if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            return trim((string) $_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
        }

        return null;
    }

    /*=============================================
    Conexión a la base de datos
    =============================================*/

    static public function connect()
    {
        $info = Connection::infoDatabase();

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $info['host'],
                $info['port'],
                $info['database']
            );

            $link = new PDO(
                $dsn,
                $info['user'],
                $info['pass'],
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
                )
            );
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array(
                'status' => 500,
                'results' => 'Error de conexión a la base de datos',
                'detail' => ApiConfig::get('APP_ENV', 'local') === 'local' ? $e->getMessage() : null,
            ));
            exit;
        }

        return $link;
    }

    /*=============================================
    Validar existencia de una tabla y columnas en la BD
    =============================================*/

    static public function getColumnsData($table, $columns)
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', (string) $table)) {
            return null;
        }

        $database = Connection::infoDatabase()['database'];

        $stmt = Connection::connect()->prepare(
            'SELECT COLUMN_NAME AS item FROM information_schema.columns WHERE table_schema = :db AND table_name = :tbl'
        );
        $stmt->bindParam(':db', $database, PDO::PARAM_STR);
        $stmt->bindParam(':tbl', $table, PDO::PARAM_STR);
        $stmt->execute();
        $validate = $stmt->fetchAll(PDO::FETCH_OBJ);

        if (empty($validate)) {
            return null;
        }

        if (isset($columns[0]) && $columns[0] === '*') {
            array_shift($columns);
        }

        $sum = 0;
        foreach ($validate as $value) {
            $sum += in_array($value->item, $columns, true) ? 1 : 0;
        }

        return $sum === count($columns) ? $validate : null;
    }

    /*=============================================
    Generar Token de Autenticación
    =============================================*/

    static public function jwt($id, $email)
    {
        $time = time();

        return array(
            'iat' => $time,
            'exp' => $time + (60 * 60 * 24),
            'data' => array(
                'id' => $id,
                'email' => $email,
            ),
        );
    }

    /*=============================================
    Validar el token de seguridad
    =============================================*/

    static public function tokenValidate($token, $table, $suffix)
    {
        $user = GetModel::getDataFilter($table, 'token_exp_' . $suffix, 'token_' . $suffix, $token, null, null, null, null);

        if (!empty($user)) {
            $time = time();
            if ($time < (int) $user[0]->{'token_exp_' . $suffix}) {
                return 'ok';
            }
            return 'expired';
        }

        return 'no-auth';
    }
}
