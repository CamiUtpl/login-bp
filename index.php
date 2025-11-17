<?php

require_once 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido al Banco Pichincha</title>
    <link rel="stylesheet" href="estilos.css"> 
    <style>
        .bienvenida {
            text-align: center;
            padding: 40px;
        }
        .opciones a {
            margin: 0 15px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .opciones a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="main-container bienvenida">
        <img src="img/Banco_Pichincha_logo.png" alt="Logo Banco Pichincha" width="300">
        <h1>Bienvenido al Sistema de Gestión del Banco Pichincha</h1>
        <p>Por favor, selecciona una opción para continuar:</p>
        
        <div class="opciones">
            <a href="login.php">Iniciar Sesión</a>
            <a href="registro.php">Registrarse</a>
        </div>
    </div>
</body>
</html>