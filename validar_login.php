<?php

session_start();


require_once 'conexion.php'; 


echo "<!DOCTYPE html><html lang='es'><head><title>Resultado Login</title><link rel='stylesheet' href='estilos.css'></head><body><div class='contenedor-mensaje'>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $correo_ingresado = htmlspecialchars($_POST['correo']);
    $contrasena_ingresada = $_POST['contrasena'];

   
    $sql = "SELECT id_usuario, nombre, contraseña FROM usuarios WHERE correo = :correo";
    
    try {
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':correo', $correo_ingresado);
        $stmt->execute();
        
        
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        
        if ($usuario) {
            
            
            if (password_verify($contrasena_ingresada, $usuario['contraseña'])) {
                
                
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['loggedin'] = true;
                
                
                echo "<h1>¡Bienvenido, " . $usuario['nombre'] . "!</h1>";
                echo "<p>Inicio de sesión exitoso. Serás redirigido en 3 segundos...</p>";
                
                
                echo "<script>setTimeout(function(){ window.location.href = 'panel.php'; }, 3000);</script>";
                
            } else {
                
                
                echo "<h1>Error de Login</h1>";
                echo "<p class='error-color'>Contraseña incorrecta. Intente de nuevo.</p>";
            }
            
        } else {
            
            echo "<h1>Error de Login</h1>";
            echo "<p class='error-color'>El correo electrónico no está registrado.</p>";
        }

    } catch (PDOException $e) {
        echo "<h1>Error Fatal en el Servidor</h1>";
        echo "<p class='error-color'>Detalles: " . $e->getMessage() . "</p>";
    }

} else {
    
    header("Location: login.php");
    exit();
}

echo "</div></body></html>";
?>