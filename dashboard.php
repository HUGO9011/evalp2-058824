<?php
session_start();

// Si no hay sesión iniciada, volver al login
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Principal - Evaluación 2</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef1f5;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #4CAF50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 22px;
        }

        .logout-btn {
            background-color: white;
            color: #4CAF50;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #f4f4f4;
        }

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 85vh;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 350px;
            text-align: center;
        }

        .card h2 {
            margin-bottom: 20px;
        }

        a {
            display: block;
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            text-decoration: none;
        }

        a:hover {
            background-color: #45a049;
        }

        .user {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <header>
        <h1>Bienvenido, <span class="user"><?= htmlspecialchars($_SESSION["user"]) ?></span></h1>
        <a href="logout.php"><button class="logout-btn">Cerrar sesión</button></a>
    </header>

    <main>
        <div class="card">
            <h2>Menú de Ejercicios</h2>
            <a href="figuras.php">🟢 Ejercicio 2: Figuras geométricas</a>
            <a href="triangulos.php">🔺 Ejercicio 3: Clasificación de triángulos</a>
        </div>
    </main>

</body>

</html>