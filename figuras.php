<?php
function calcularArea($figura, $valor1, $valor2 = 0)
{
    switch ($figura) {
        case "cuadro":
            return $valor1 * $valor1;
        case "rectangulo":
            return $valor1 * $valor2;
        case "circulo":
            return pi() * pow($valor1, 2);
        default:
            return 0;
    }
}

function calcularVolumen($figura, $valor1)
{
    switch ($figura) {
        case "cubo":
            return pow($valor1, 3);
        case "esfera":
            return (4 / 3) * pi() * pow($valor1, 3);
        default:
            return 0;
    }
}

$resultado = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $figura = $_POST["figura"];
    $valor1 = floatval($_POST["valor1"]);
    $valor2 = isset($_POST["valor2"]) ? floatval($_POST["valor2"]) : 0;

    if (in_array($figura, ["cuadro", "rectangulo", "circulo"])) {
        $resultado = "Área: " . round(calcularArea($figura, $valor1, $valor2), 2);
    } else {
        $resultado = "Volumen: " . round(calcularVolumen($figura, $valor1), 2);
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Figuras - Evaluación 2</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f6fa;
            text-align: center;
            margin-top: 50px;
        }

        select,
        input,
        button {
            padding: 8px;
            margin: 8px;
        }

        .resultado {
            font-weight: bold;
            margin-top: 15px;
            color: #333;
        }
    </style>
</head>

<body>
    <h2>Cálculo de Figuras</h2>
    <p>Carnet: 058824</p>

    <form method="POST">
        <label>Figura:</label>
        <select name="figura" required onchange="toggleCampos()">
            <option value="">Seleccione...</option>
            <option value="cuadro">Cuadro</option>
            <option value="rectangulo">Rectángulo</option>
            <option value="circulo">Círculo</option>
            <option value="cubo">Cubo</option>
            <option value="esfera">Esfera</option>
            <option value="triangulo">Triángulo</option>
        </select><br>

        <label>Valor 1:</label>
        <input type="number" step="0.01" name="valor1" required><br>

        <div id="valor2campo">
            <label>Valor 2:</label>
            <input type="number" step="0.01" name="valor2">
        </div>

        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultado): ?>
        <p class="resultado"><?= $resultado ?></p>
    <?php endif; ?>

    <script>
        function toggleCampos() {
            const figura = document.querySelector('select[name="figura"]').value;
            const campo2 = document.getElementById('valor2campo');
            campo2.style.display = (figura === "rectangulo") ? "block" : "none";
        }
        toggleCampos();
    </script>
</body>

</html>