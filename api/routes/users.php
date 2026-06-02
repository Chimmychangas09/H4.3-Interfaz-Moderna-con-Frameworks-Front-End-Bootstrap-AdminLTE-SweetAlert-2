<?php
require_once __DIR__."/../controllers/UsersController.php";

$method = $_SERVER["REQUEST_METHOD"];

// 1. Limpiamos la URL para ignorar parámetros de consulta (?query=...) si los hay
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// 2. Rompemos la URL en un array eliminando las barras de los extremos
$uri = explode("/", trim($path, "/"));

/*
Analizando el Array $uri:
Si la petición es /api/users -> $uri[0] será "api" y $uri[1] será "users"
Si la petición es /api/users/123 -> $uri[0] será "api", $uri[1] será "users" y $uri[2] será "123"
*/

// Validación de seguridad: Buscamos "users" en la posición correcta (índice 1)
if (!isset($uri[1]) || $uri[1] !== "users") {
    http_response_code(404);
    echo json_encode(["error" => "Ruta no encontrada"]);
    exit;
}

// El UID estará en la posición 2 si existe
$uid = $uri[2] ?? null;

// ✨ INSTANCIAMOS EL CONTROLADOR (Esto era lo que faltaba conectar bien)
$controller = new UsersController();

// Ejecutar la acción llamando a los métodos del objeto controlador
switch ($method) {
    case "GET":
        if ($uid) {
            $controller->getUser($uid);
        } else {
            $controller->getUsers();
        }
        break;

    case "POST":
        $controller->createUser();
        break;

    case "PUT":
        $controller->updateUser($uid);
        break;

    case "DELETE":
        $controller->deleteUser($uid);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(["error" => "Método no permitido"]);
        break;
}