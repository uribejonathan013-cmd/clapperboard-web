<?php
class Conexion {
    private $host;
    private $port;
    private $db;
    private $user;
    private $pass;
    private $charset = 'utf8mb4';

    public function __construct() {
        // Cargar variables desde archivo .env si existe en el servidor o en local
        $rutasEnv = [__DIR__ . '/.env', dirname(__DIR__) . '/.env'];
        foreach ($rutasEnv as $ruta) {
            if (file_exists($ruta)) {
                $lineas = file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lineas as $linea) {
                    $linea = trim($linea);
                    if ($linea === '' || strpos($linea, '#') === 0 || strpos($linea, '=') === false) {
                        continue;
                    }
                    list($clave, $valor) = explode('=', $linea, 2);
                    $clave = trim($clave);
                    $valor = trim($valor, " \t\n\r\0\x0B\"'");
                    if (!getenv($clave)) {
                        putenv("$clave=$valor");
                    }
                }
                break;
            }
        }

        // Asignar credenciales desde .env o desde variables de entorno de Render
        $this->host = getenv('DB_HOST') ?: 'db';
        $this->port = getenv('DB_PORT') ?: '3306';
        $this->db   = getenv('DB_NAME') ?: 'db_sistema_u4';
        $this->user = getenv('DB_USER') ?: 'root';
        $this->pass = getenv('DB_PASS') ?: 'root123';
    }

    public function conectar() {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db};charset={$this->charset}";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            // Activa SSL automáticamente al conectarse a TiDB Cloud (puerto 4000)
            if ($this->port == '4000' && file_exists('/etc/ssl/certs/ca-certificates.crt')) {
                $opciones[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
            }

            return new PDO($dsn, $this->user, $this->pass, $opciones);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }
}