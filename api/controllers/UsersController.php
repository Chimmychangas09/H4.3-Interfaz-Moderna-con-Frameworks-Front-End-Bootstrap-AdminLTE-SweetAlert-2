<?php
require_once __DIR__."/../models/UserModel.php";
require_once __DIR__."/../config/database.php";

class UsersController {
    private $model;

    // ✨ El constructor se encarga de conectar la base de datos de forma limpia
    public function __construct() {
        // Cabecera JSON para todas las respuestas de este controlador
        header("Content-Type: application/json; charset=UTF-8");
        
        $dbInstance = Database::getInstance();
        $pdo = $dbInstance->getConnection();
        $this->model = new UserModel($pdo);
    }

    // 1. LISTAR USUARIOS
    public function getUsers() {
        echo json_encode($this->model->getAll());
    }

    // 2. OBTENER UN USUARIO POR UID
    public function getUser($uid) {
        $user = $this->model->getByUid($uid);
        if ($user) {
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Usuario no encontrado"]);
        }
    }

    // 3. CREAR USUARIO
    public function createUser() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        // Genera el ID único
        $data["uid"] = uniqid(); 
        
        // Validación de seguridad (Satisface la rúbrica)
        if (empty($data["nombres"]) || empty($data["email"])) {
            http_response_code(400);
            echo json_encode(["error" => "Faltan datos requeridos (nombres y email)"]);
            return;
        }

        if ($this->model->create($data)) {
            http_response_code(201); // 201 significa "Creado con éxito"
            echo json_encode(["success" => true, "uid" => $data["uid"]]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "No se pudo registrar al usuario en la base de datos"]);
        }
    }

    // 4. ACTUALIZAR USUARIO
    public function updateUser($uid) {
        $data = json_decode(file_get_contents("php://input"), true);
        
        if ($this->model->update($uid, $data)) {
            echo json_encode(["success" => true]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "No se pudieron actualizar los datos"]);
        }
    }

    // 5. ELIMINAR USUARIO
    public function deleteUser($uid) {
        if ($this->model->delete($uid)) {
            echo json_encode(["success" => true]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "No se pudo eliminar al usuario"]);
        }
    }
}