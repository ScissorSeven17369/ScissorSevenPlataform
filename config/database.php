<?php
/**
 * Configuracion de la base de datos
 * 
 * Configura la conexion PDO con MySQL utilizando el patron Singleton.
 * Proporciona un metodo estatico para obtener la instancia de conexion.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'scissor_seven');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

class Database {
    private static $instancia = null;
    private $conexion;

    /**
     * Constructor privado para evitar instancias directas
     */
    private function __construct() {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
        ];

        try {
            $this->conexion = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Error de conexion: " . $e->getMessage());
        }
    }

    /**
     * Obtiene la instancia unica de la conexion (Singleton)
     */
    public static function obtenerInstancia(): self {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    /**
     * Obtiene el objeto PDO de conexion
     */
    public function getConexion(): PDO {
        return $this->conexion;
    }

    /**
     * Prepara una sentencia SQL con PDO
     */
    public function preparar(string $sql): PDOStatement {
        return $this->conexion->prepare($sql);
    }

    /**
     * Ejecuta una consulta y devuelve el statement
     */
    public function ejecutar(string $sql, array $params = []): PDOStatement {
        $stmt = $this->preparar($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Obtiene el ultimo ID insertado
     */
    public function ultimoId(): string {
        return $this->conexion->lastInsertId();
    }

    /**
     * Inicia una transaccion
     */
    public function iniciarTransaccion(): bool {
        return $this->conexion->beginTransaction();
    }

    /**
     * Confirma una transaccion
     */
    public function confirmarTransaccion(): bool {
        return $this->conexion->commit();
    }

    /**
     * Revierte una transaccion
     */
    public function revertirTransaccion(): bool {
        return $this->conexion->rollBack();
    }

    /**
     * Evita la clonacion del objeto
     */
    private function __clone() {}
}
