<?php
declare(strict_types=1)

namespace App\Controllers;

use App\models\UsuarioModel;

class UsuarioController {
    private UsuarioModel $model;

    public function __construct() {
        // Instanciación POO del modelo correspondiente
        $this ->model = new UsuarioModel();

    }

    public function procesarSolicitud(): void {
        //validacion del lado del servidor
        $idRaw = $_POST["usuario_id"] ?? null;

        $idSanitizado = filter_var($idRaw, FILTER_VALIDATE_INT);
        
        if ($idSanitizado == false || $idSanitizado <= 0) {
            // Respuesta segura hacia la vista ante datos invalidos
            $mensajeError = "peticion rechazada: Id de usuario invalido."
            require_once __DIR__ . "/../Views/error.php";
            return
        }
    }
}
?>