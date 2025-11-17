<?php

session_start();


if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    
    header("Location: login.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Usuario</title>
    <link rel="stylesheet" href="estilos.css"> 
    <style>
        .panel {
            text-align: center;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }
    </style>
</head>
<body>
    <div class="panel">
        <img src="img/panel.png" alt="Panel Banco Pichincha" width="350">
        <h1>¡Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?>!</h1>
        <p>Bienvenid@ a tu panel de control de saldos. ¡Tu consulta está procesada!</p>
        
        <p>Tu ID de usuario es: <?php echo htmlspecialchars($_SESSION['id_usuario']); ?></p>
        
        <a href="logout.php"><button>Cerrar Sesión</button></a>
    </div>
</body>
</html>