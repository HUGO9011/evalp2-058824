<?php
session_start();

// Si el usuario no ha iniciado sesión, redirige al login
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e3f2fd;
            text-align: center;
            padding-top: 80px;
        }

        h1 {
            color: #333;
        }

        a {
            text-decoration: none;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
        }

        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION["user"]) ?> 👋</h1>
    <p>Has iniciado sesión correctamente.</p>

    <a href="logout.php">Cerrar sesión</a>
</body>

</html>