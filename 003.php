<?php
//$texto = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sit amet ipsum gravida, luctus sem non, lobortis odio. Proin venenatis sed justo a feugiat. Phasellus non consequat eros, eget finibus lectus. Fusce viverra, ante non fermentum lobortis, sem metus luctus nisi, sit amet mattis massa magna sit amet tellus. Nunc porta massa nec mauris scelerisque, at accumsan urna luctus. Nunc vestibulum mauris nec nibh lobortis, in venenatis lectus fermentum. Nunc vehicula libero vitae libero cursus, vel maximus tellus iaculis. Aenean ultricies maximus risus a sagittis.";
$texto = "PHP no está muerto… solo sigue trabajando silenciosamente en el 80% de Internet";

$textoEnMinusculas = strtolower($texto);

//Separar en palabras
$palabras = explode(" ", trim($textoEnMinusculas));

// Ignoramos las palabras de menos de 3 letras
$palabrasFiltradas = array_values(array_filter($palabras, function ($palabra) {
    if (strlen($palabra) < 3) return false;
    return true;
}));

$totalPalabras = count($palabrasFiltradas);
$conteo = array_count_values($palabrasFiltradas);

$repetidas = array_filter($conteo, fn($n) => $n > 1);

$max = $conteo ? max($conteo) : 0;
$masRepetidas = $max > 0 ? array_keys($conteo, $max, true) : [];

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análisis de texto</title>
    <style>
        *,
        *:after,
        *:before {

            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            line-height: 1.4;
            margin: 24px;
        }

        body>header ul {
            margin-block: 30px;
        }

        body>section:nth-child(2) {
            width: fit-content;
            display: flex;
            align-items: flex-start;
            gap: 30px;
        }


        body>section>section {
            width: fit-content;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 50px;
        }

        table {
            border-collapse: collapse;
            width: 500px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background: #f6f6f6;
        }

        caption {
            text-align: left;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .muted {
            color: #666;
            text-wrap: pretty;
            line-height: 26px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
        }
    </style>
</head>

<body>
    <header>
        <h1>Análisis de frase</h1>
        <ul>
            <li>
                <p>
                    <strong>Texto original:</strong> <span class="muted"><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></span>
                </p>
            </li>
            <li>
                <p>
                    <strong>Texto en minúsculas:</strong> <span class="muted"><?= htmlspecialchars($textoEnMinusculas, ENT_QUOTES, 'UTF-8') ?></span>
                </p>
            </li>
            <li>
                <p>
                    <strong>Total de palabras (iguales o mayores a 3 letras):</strong> <?= $totalPalabras ?>
                </p>
            </li>
        </ul>
    </header>

    <section>
        <table>
            <caption>Frecuencia por palabra (ordenado por apariciones)</caption>
            <thead>
                <tr>
                    <th>Palabra</th>
                    <th>Apariciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$conteo): ?>
                    <tr>
                        <td colspan="2">No hay palabras que cumplan el filtro.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($conteo as $palabra => $n): ?>
                        <tr>
                            <td><?= htmlspecialchars($palabra, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int)$n ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <section>
            <table>
                <caption>Palabras repetidas (más de 1 vez)</caption>
                <thead>
                    <tr>
                        <th>Palabra</th>
                        <th>Apariciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$repetidas): ?>
                        <tr>
                            <td colspan="2">No hay palabras repetidas.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($repetidas as $palabra => $n): ?>
                            <tr>
                                <td><?= htmlspecialchars($palabra, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int)$n ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <table>
                <caption>Palabra(s) más repetida(s)</caption>
                <thead>
                    <tr>
                        <th>Palabra</th>
                        <th>Veces</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$masRepetidas): ?>
                        <tr>
                            <td colspan="2">No se encontró ninguna palabra.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($masRepetidas as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int)$max ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

    </section>


</body>

</html>