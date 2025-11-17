<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="estilos.css"> 
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="img/Banco_Pichincha_logo.png" alt="Logo Banco Pichincha" width="350">
        </div>
        <h3>¡Bienvenido a tu banco de confianza!</h3>
        
        <form action="validar_login.php" method="POST">
            <label for="correo">Correo Electrónico:</label><br>
            <input type="email" id="correo" name="correo" placeholder="Ej: datorres@utpl.edu.ec" required><br>
            
            <label for="contrasena">Contraseña:</label><br>
            <input type="password" id="contrasena" name="contrasena" placeholder="Escribe tu contraseña" required><br><br>
            
            <button type="submit">Entrar</button>
            
            <p style="margin-top: 20px;">
                ¿Todavía no tienes cuenta? <a href="registro.php">Regístrate aquí</a>
            </p>
        </form>
    </div>
</body>
</html>