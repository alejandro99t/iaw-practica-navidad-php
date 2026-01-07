<?php
$carrito = [
    ["producto" => "Portátil", "precio" => 1200, "cantidad" => 1],
    ["producto" => "Ratón", "precio" => 25, "cantidad" => 2],
    ["producto" => "Teclado", "precio" => 45, "cantidad" => 1],
];

function calcularTotal(array $carrito): array
{
    $totalSinDescuento = 0.0;

    foreach ($carrito as $item) {
        $precio = isset($item["precio"]) ? (float)$item["precio"] : 0.0;
        $cantidad = isset($item["cantidad"]) ? (int)$item["cantidad"] : 0;
        $totalSinDescuento += $precio * $cantidad;
    }

    $porcentajeDescuento = 0.0;
    if ($totalSinDescuento > 1000) {
        $porcentajeDescuento = 0.10;
    } elseif ($totalSinDescuento > 500) {
        $porcentajeDescuento = 0.05;
    }

    $importeDescuento = $totalSinDescuento * $porcentajeDescuento;
    $totalFinal = $totalSinDescuento - $importeDescuento;

    return [
        "total_sin_descuento" => $totalSinDescuento,
        "porcentaje_descuento" => $porcentajeDescuento,
        "importe_descuento" => $importeDescuento,
        "importe_final" => $totalFinal,
    ];
}

$resumenCompra = calcularTotal($carrito);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de compras</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }

        table {
            border-collapse: collapse;
            width: 500px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            text-align: left;
            background: #f5f5f5;
        }

        td.text-right {
            text-align: right;
        }

        table>thead>tr th {
            text-align: center;
        }

        tfoot td {
            font-weight: bold;
        }

        body>section {
            margin-top: 30px;
            width: 500px;
        }


        body>section ul {
            padding-left: 10px;
        }

        body>section ul li {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
        }


        body>section ul li:nth-child(4) {
            border-top: 1px solid #ddd;
            margin-top: 8px;
            padding-top: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>Detalle del carrito</h2>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio unitario</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($carrito as $item):
                $precio = isset($item["precio"]) ? (float)$item["precio"] : 0.0;
                $cantidad = isset($item["cantidad"]) ? (int)$item["cantidad"] : 0;
                $subtotal = $precio * $cantidad;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($item["producto"], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="text-right"><?php echo number_format($precio, 2); ?> €</td>
                    <td class="text-right"><?php echo $cantidad; ?></td>
                    <td class="text-right"><?php echo number_format($subtotal, 2); ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <section>
        <h3>Resumen</h3>
        <ul>
            <li>
                <span>Total sin descuento</span>
                <span><?php echo number_format($resumenCompra["total_sin_descuento"], 2); ?> €</span>
            </li>
            <li>
                <span>Descuento aplicado</span>
                <span><?php echo number_format($resumenCompra["porcentaje_descuento"] * 100, 0); ?>%</span>
            </li>
            <li>
                <span>Importe descuento</span>
                <span><?php echo number_format($resumenCompra["importe_descuento"], 2); ?> €</span>
            </li>
            <li>
                <span>Importe total</span>
                <span><?php echo number_format($resumenCompra["importe_final"], 2); ?> €</span>
            </li>
        </ul>
    </section>
</body>

</html>