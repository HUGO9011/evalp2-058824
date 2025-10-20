<?php
session_start();

// Verificamos si hay sesión activa
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $lado1 = floatval($_POST["lado1"]);
    $lado2 = floatval($_POST["lado2"]);
    $lado3 = floatval($_POST["lado3"]);

    if ($lado1 > 0 && $lado2 > 0 && $lado3 > 0) {
        if ($lado1 == $lado2 && $lado2 == $lado3) {
            $resultado = "El triángulo es equilátero (todos los lados iguales)";
        } elseif ($lado1 == $lado2 || $lado1 == $lado3 || $lado2 == $lado3) {
            $resultado = "El triángulo es isósceles (dos lados iguales)";
        } else {
            $resultado = "El triángulo es escaleno (todos los lados diferentes)";
        }
    } else {
        $resultado = "Por favor, ingresa valores válidos mayores a 0.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 - Clasificación de triángulos</title>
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
        <h2>Ejercicio 3: Clasificación de Triángulos</h2>
        <form method="POST">
            <input type="number" name="lado1" step="any" placeholder="Lado 1" required><br>
            <input type="number" name="lado2" step="any" placeholder="Lado 2" required><br>
            <input type="number" name="lado3" step="any" placeholder="Lado 3" required><br>

            <button type="submit">Clasificar</button>
        </form>

        <?php if ($resultado): ?>
            <p class="resultado"><?= htmlspecialchars($resultado) ?></p>
        <?php endif; ?>

        <a class="volver" href="dashboard.php">⬅ Volver al menú</a>
    </div>

</body>

</html>