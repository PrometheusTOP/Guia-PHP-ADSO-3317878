// src/model/UsuarioModel.php
<?php
declare(stric_types=1);

namespace App\Models;

use PDO;
use PDOExeption;

class UsuarioModel {
    private funtion __construct() {
        try {
            //conexion segura PDO mediante PDO
            $dsn = "mysql:host=localhost;dbname=sena_adso_db;charset=utf8mb4";
            $this->conexion = new PDO($dsn, "adso_user", "SeguraPass2026!",[
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            //Registro silencioso en log del servidor
            error_log("Error de conexión a BD en el Modelo: " . $e->getMessage());
            throw new PDOException("Error interno en la capa de datos.");
        }
    }

    class UsuarioModel {
        public function obtenerPorId(int $id): ?array {
            //capa de Proteccion de BD: consultas Preparadas
            $sql = "SELECT id_usuario, nombre, email, rol FROM usuarios WHERE id_usuario = :id";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch();
            return $resultado !== false ? $resultado : null;
        }
    }
}
?>