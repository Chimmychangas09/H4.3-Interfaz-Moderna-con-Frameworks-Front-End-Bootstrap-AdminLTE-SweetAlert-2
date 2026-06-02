<?php
class UserModel {

    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function create($data) {
        // En Postgres es mejor pasar las fechas como texto en formato Y-m-d H:i:s
        // o usar la función NOW() de la base de datos.
        $sql = "INSERT INTO usuarios (uid, nombres, apellidos, email, phone, last_modified)
                VALUES (:uid, :nombres, :apellidos, :email, :phone, :lm)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            "uid" => $data["uid"],
            "nombres" => $data["nombres"],
            "apellidos" => $data["apellidos"],
            "email" => $data["email"],
            "phone" => $data["phone"],
            "lm" => date('Y-m-d H:i:s') // ✨ CORREGIDO: Formato de fecha compatible con Postgres
        ]);
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByUid($uid) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE uid=?");
        $stmt->execute([$uid]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($uid, $data) {
        $sql = "UPDATE usuarios SET nombres=?, apellidos=?, email=?, phone=?, last_modified=? WHERE uid=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data["nombres"],
            $data["apellidos"],
            $data["email"],
            $data["phone"],
            date('Y-m-d H:i:s'), // ✨ CORREGIDO: Formato de fecha compatible con Postgres
            $uid
        ]);
    }

    public function delete($uid) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE uid=?");
        return $stmt->execute([$uid]);
    }
}