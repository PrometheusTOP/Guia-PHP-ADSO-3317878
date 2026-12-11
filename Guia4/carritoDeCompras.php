
<?php
declare(strict_types=1);


function procesarPedido(array $productos, float $descuento): float {

    $total = 0;

    foreach ($productos as $producto) {
        $total += $producto;
    }

    $total = $total - ($total * $descuento / 100);

    return $total;
}


$productos = [50000, 30000, 20000];


$descuento = 10;


$totalPagar = procesarPedido($productos, $descuento);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura de compra</title>
</head>
<body>

    <h1>Factura de compra</h1>

    <p>Subtotal: $100.000</p>

    <p>Descuento: <?php echo $descuento; ?>%</p>

    <h2>Total a pagar: $<?php echo number_format($totalPagar, 0, ',', '.'); ?></h2>

</body>
</html>
