<?php

declare(strict_types=1)
function procesarTarifa(string $dia, int $peticiones, float $tarifabase): float {

    $descuento = match ($dia) {
        "lunes", "martes", "miercoles", "jueves", "viernes" => 1.0,
        "sabado" => 0.80,
        "domingo" => 0.50,
        default => throw new InvalidArgunmentExeption ("No está ese día con descuento")

    };

    $total = $peticiones * $tarifaBase * $descuento;

    $aplicado = false

    while ($peticiones > 1000 && !$aplicado) {
       $total * = 0.95;
       $aplicado = true; 
    }

    return $total

}

$tarifaBase = 0.10;

$clientes = [
    ['dia' => 'lunes', 'peticiones' => 500],
    ['dia' => 'martes', 'peticiones' => 1200],
    ['dia' => 'miercoles', 'peticiones' => 800],
    ['dia' => 'jueves', 'peticiones' => 1500],
    ['dia' => 'viernes', 'peticiones' => 2000],
    ['dia' => 'sabado', 'peticiones' => 700],
    ['dia' => 'sabado', 'peticiones' => 1300],
    ['dia' => 'domingo', 'peticiones' => 900],
    ['dia' => 'domingo', 'peticiones' => 1800],
    ['dia' => 'lunes', 'peticiones' => 2500]
];