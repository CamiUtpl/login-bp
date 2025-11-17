<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <img src="img/Bancopi_logo.png" alt="Logo Banco Pichincha" width="350">

    
    <form action="procesar_registro.php" method="POST">
        
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre"placeholder="Tu nombre aqui" required><br><br>
        
        <label for="apellido_pat">Apellido Paterno:</label><br>
        <input type="text" id="apellido_pat" name="apellido_pat" placeholder="Tu apellido paterno aqui" required><br><br>
        
        <label for="apellido_mat">Apellido Materno:</label><br>
        <input type="text" id="apellido_mat" name="apellido_mat" placeholder="Tu apellido materno aqui"required><br><br>
        
        <label for="correo">Correo Electrónico:</label><br>
        <input type="email" id="correo" name="correo" placeholder="Tu correo aqui" required><br><br>
        
        <label for="contrasena">Contraseña:</label><br>
        <input type="password" id="contrasena" name="contrasena" placeholder="Que incluyan mayusculas y numeros" required><br><br>
        
        <button type="submit">Registrar Usuario</button>
        
    </form>
</body>
</html>
