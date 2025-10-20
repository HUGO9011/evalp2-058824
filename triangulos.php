<?php
function tipoTriangulo($a, $b, $c)
{
    // Verificar si puede formar un triángulo
    if ($a + $b <= $c || $a + $c <= $b || $b + $c <= $a) {
        return "Las longitudes no forman un triángulo válido.";
    }

    if ($a == $b && $b == $c) {
        return "Triángulo equilátero";
    } elseif ($a == $b || $a == $c || $b == $c) {
        return "Triángulo isósceles";
    } else {
        return "Triángulo escaleno";
    }
}

$resultado = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $a = floatval($_POST["lado1"]);
    $b = floatval($_POST["lado2"]);
    $c = floatval($_POST["lado3"]);

    $resultado = tipoTriangulo($a, $b, $c);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Clasificación de Triángulos</title>
    <style>
        body {
            font-family: Arial;
            background: #f8f9fa;
            text-align: center;
            margin-top: 50px;
        }

        input,
        button {
            padding: 8px;
            margin: 5px;
        }

        .resultado {
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>Clasificación de Triángulos</h2>
    <p>Carnet: 058824</p>

    <form method="POST">
        <label>Lado 1:</label>
        <input type="number" step="0.01" name="lado1" required><br>
        <label>Lado 2:</label>
        <input type="number" step="0.01" name="lado2" required><br>
        <label>Lado 3:</label>
        <input type="number" step="0.01" name="lado3" required><br>
        <button type="submit">Clasificar</button>
    </form>

    <?php if ($resultado): ?>
        <p class="resultado"><?= htmlspecialchars($resultado) ?></p>
    <?php endif; ?>
</body>

</html>