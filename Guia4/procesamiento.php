<?php
declare(strict_types=1);

function datosUsuario(string $mensaje): string {
    return readline($mensaje);
}

function anoNacimiento(string $dato): int {
    return 2026 - (int) $dato;
}

$nombre = datosUsuario("Por favor, ingrese su nombre: ");

echo "Bienvenido, " . $nombre . PHP_EOL;

$fechaNacimiento = datosUsuario("Ingrese su año de nacimiento: ");

$edad = anoNacimiento($fechaNacimiento);

echo "Tu edad es: " . $edad . " años." . PHP_EOL;

?>
