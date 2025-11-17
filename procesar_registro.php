<?php

require_once 'conexion.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $nombre = htmlspecialchars($_POST['nombre']);
    $apellido_pat = htmlspecialchars($_POST['apellido_pat']);
    $apellido_mat = htmlspecialchars($_POST['apellido_mat']);
    $correo = htmlspecialchars($_POST['correo']);
    $contrasena = $_POST['contrasena']; 

   
    $password_hashed = password_hash($contrasena, PASSWORD_DEFAULT);

    
    $sql = "INSERT INTO usuarios (nombre, apellido_pat, apellido_mat, correo, contraseña) 
            VALUES (?, ?, ?, ?, ?)";
    
    try {
        $stmt = $conexion->prepare($sql);
        
        
        $stmt->execute([
            $nombre, 
            $apellido_pat, 
            $apellido_mat, 
            $correo, 
            $password_hashed
        ]);
        
        
        echo "<h1>¡Registro Exitoso!</h1>";
        echo "<p>El usuario " . $nombre . " ha sido registrado correctamente.</p>";
        echo "<p><a href='registro.php'>Volver al formulario</a> | <a href='index.php'>Ver contador</a></p>";
        
    } catch (PDOException $e) {
        
        if ($e->getCode() == '23000') { 
            echo "<h1>Error de Registro</h1>"; 
            echo "<p style='color: red;'>El correo electrónico **" . $correo . "** ya está registrado.</p>";
        } else {
            
            echo "<h1>Error Fatal en la Base de Datos</h1>";
            echo "<p style='color: red;'>Detalles: " . $e->getMessage() . "</p>";
        }
    }

} else {
    
    header("Location: registro.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del Registro</title>
    <link rel="stylesheet" href="estilos.css"> 
    <style>
        
        .contenedor-mensaje {
            text-align: center;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 50px auto;
        }
        .error-color {
            color: #dc3545; 
            font-weight: bold;
        }
    </style>
</head>

</html>