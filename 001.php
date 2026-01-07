<?php
$estudiantes = [
    "Ana" => [8, 7, 9],
    "Luis" => [5, 6, 4],
    "María" => [10, 9, 10],
    "Carlos" => [6, 6, 6]
];

function calcularPromedio(array $notas): float
{
    return array_sum($notas) / count($notas);
}

$aprobados = 0;
$suspendidos = 0;

$mejorEstudiante = "";
$mejorPromedio = 0;

$resultados = [];

foreach ($estudiantes as $nombre => $notas) {
    $promedio = calcularPromedio($notas);
    $estado = ($promedio >= 6) ? "Aprobado" : "Suspenso";

    if ($promedio >= 6) $aprobados++;
    else $suspendidos++;

    if ($promedio > $mejorPromedio) {
        $mejorPromedio = $promedio;
        $mejorEstudiante = $nombre;
    }

    $resultados[] = [
        "nombre" => $nombre,
        "promedio" => $promedio,
        "estado" => $estado
    ];
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promedios de estudiantes</title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            margin: 24px;
        }

        table {
            border-collapse: collapse;
            width: 400px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f3f3f3;
        }

        .aprobado {
            background: #75b06fc7;
        }

        .suspenso {
            background: #d73535e3;
        }

        body>section {
            width: fit-content;
            margin-top: 16px;
            padding: 12px;
            border: 1px solid #ddd;
            background: #fafafa;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <h1>Listado de estudiantes</h1>

    <table>
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Promedio</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resultados as $fila): ?>
                <tr class="<?php echo ($fila["estado"] === "Aprobado") ? "aprobado" : "suspenso"; ?>">
                    <td><?php echo htmlspecialchars($fila["nombre"]); ?></td>
                    <td><?php echo number_format($fila["promedio"], 2); ?></td>
                    <td><?php echo $fila["estado"]; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <section>
        <p>
            <strong>Total aprobados:</strong> <?php echo $aprobados; ?>
        </p>
        <p>
            <strong>Total suspendidos:</strong> <?php echo $suspendidos; ?>
        </p>
        <p>
            <strong>Mejor promedio:</strong> <?php echo htmlspecialchars($mejorEstudiante); ?>
            (<?php echo number_format($mejorPromedio, 2); ?>)
        </p>
    </section>
</body>

</html>