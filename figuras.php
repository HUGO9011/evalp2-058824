<?php
session_start();

// Verificamos si hay sesión activa
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $figura = $_POST["figura"];
    $valor1 = floatval($_POST["valor1"]);
    $valor2 = isset($_POST["valor2"]) ? floatval($_POST["valor2"]) : 0;

    switch ($figura) {
        case "cuadrado":
            $resultado = "Área del cuadrado: " . pow($valor1, 2) . " cm²";
            break;
        case "rectangulo":
            $resultado = "Área del rectángulo: " . ($valor1 * $valor2) . " cm²";
            break;
        case "triangulo":
            $resultado = "Área del triángulo: " . ($valor1 * $valor2 / 2) . " cm²";
            break;
        case "circulo":
            $resultado = "Área del círculo: " . round(pi() * pow($valor1, 2), 2) . " cm²";
            break;
        case "cubo":
            $resultado = "Volumen del cubo: " . pow($valor1, 3) . " cm³";
            break;
        case "esfera":
            $resultado = "Volumen de la esfera: " . round((4 / 3) * pi() * pow($valor1, 3), 2) . " cm³";
            break;
        case "cilindro":
            $resultado = "Volumen del cilindro: " . round(pi() * pow($valor1, 2) * $valor2, 2) . " cm³";
            break;
        default:
            $resultado = "Figura no válida";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 - Figuras geométricas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef1f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }

        select,
        input {
            width: 80%;
            padding: 8px;
            margin: 8px 0;
        }

        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        .resultado {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }

        .volver {
            display: block;
            margin-top: 20px;
            color: #4CAF50;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Ejercicio 2: Figuras Geométricas</h2>
        <form method="POST">
            <label>Selecciona una figura:</label><br>
            <select name="figura" required>
                <option value="">-- Elegir figura --</option>
                <option value="cuadrado">Cuadrado</option>
                <option value="rectangulo">Rectángulo</option>
                <option value="triangulo">Triángulo</option>
                <option value="circulo">Círculo</option>
                <option value="cubo">Cubo</option>
                <option value="esfera">Esfera</option>
                <option value="cilindro">Cilindro</option>
            </select><br>

            <input type="number" name="valor1" step="any" placeholder="Valor 1 (base o radio)" required><br>
            <input type="number" name="valor2" step="any" placeholder="Valor 2 (altura o lado)"><br>

            <button type="submit">Calcular</button>
        </form>

        <?php if ($resultado): ?>
            <p class="resultado"><?= htmlspecialchars($resultado) ?></p>
        <?php endif; ?>

        <a class="volver" href="dashboard.php">⬅ Volver al menú</a>
    </div>

</body>

</html>