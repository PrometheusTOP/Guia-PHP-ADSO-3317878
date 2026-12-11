<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de usuarios - ADSO SENA</title>
    <script>
        function validarFormularioCliente(event) {
            const inputId = document.getElementById("usuario_id").value.trim();
            if (input === " " || isNaN(inputId || parseInt(inputId) <= 0 ) {
                alert("filtro vista (cliente): Ingrese un ID numérico válido antes de enviar la petición.")
                event.preventDefault(); //Detiene el envio hacia el servidor
                return false;

            }
            return true;
            )
        }
    </script>
</head>
<body>
   <body>
    <h2>Módulo de Consulta - Arquitectura MVC</h2>

    <form action="index.php?action=buscar" method="POST" onsubmit="return validarFormularioCliente(event)">

        <label for="usuario_id">ID del usuario:</label>

        <input type="number" id="usuario_id" name="usuario_id">

        <button type="submit">consultar en servidor.</button>

    </form>

</body>

</body>
</html>