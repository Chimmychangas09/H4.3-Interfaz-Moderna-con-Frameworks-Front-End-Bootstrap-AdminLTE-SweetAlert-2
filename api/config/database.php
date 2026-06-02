<?php

class Database {
    private $pdo;
    private static $instance = null;

    // Patrón Singleton para mantener una única conexión abierta
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        try {
            // Definimos la ruta donde se creará el archivo de la base de datos
            // Se guardará dentro de la misma carpeta 'config' con el nombre 'usuarios.db'
            $dbPath = __DIR__ . '/usuarios.db';
            
            // DSN de conexión para SQLite (no requiere host, puerto, usuario ni contraseña)
            $dsn = "sqlite:" . $dbPath;
            
            $this->pdo = new PDO($dsn);
            
            // Configuraciones de error y formato de datos idénticas a las que tenías
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // ✨ TRUCO EXTRA: Creamos la tabla automáticamente si no existe.
            // Así tu profesor no tiene que configurar nada cuando revise tu código.
            $this->createTableIfNeeded();
            
        } catch (PDOException $e) {
            // Mandamos una respuesta HTTP 500 y un JSON para no romper el Javascript de tu Frontend
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(["error" => "Error de conexión con SQLite: " . $e->getMessage()]);
            exit;
        }
    }

    // Método auxiliar para garantizar que la tabla 'usuarios' exista desde el segundo uno
    private function createTableIfNeeded() {
        $sql = "CREATE TABLE IF NOT EXISTS usuarios (
            uid TEXT PRIMARY KEY,
            nombres TEXT NOT NULL,
            apellidos TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            phone TEXT,
            last_modified TEXT
        )";
        $this->pdo->exec($sql);
    }

    public function getConnection() {
        return $this->pdo;
    }

    // Protecciones del patrón Singleton
    private function __clone() {}
    public function __wakeup() {}
}
?>