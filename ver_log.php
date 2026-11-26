<?php
require_once 'funciones.php';
comprobarSesion();

if ($_SESSION['usuario'] !== 'Admin') {
    escribirLog($_SESSION['usuario'], "Intento NO AUTORIZADO de ver el log");
    die("<h1>Acceso Denegado</h1><p>Solo 'Admin' puede ver esto.</p><a href='index.php'>Volver</a>");
}

escribirLog($_SESSION['usuario'], "Ha consultado el log");
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Log</title><link rel="stylesheet" href="style.css"></head>
<body>
    <?php mostrarCabecera(); ?>
    <h1>Registro de Operaciones</h1>
    <div style="background:#f4f4f4; padding:15px; border:1px solid #ccc; font-family:monospace; white-space:pre-wrap;">
        <?php echo htmlspecialchars(file_get_contents("log.txt")); ?>
    </div>
    <br><a href="index.php">Volver</a>
</body>
</html>