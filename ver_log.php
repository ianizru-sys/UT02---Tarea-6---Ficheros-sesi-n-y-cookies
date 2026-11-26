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
<html>
<head><meta charset="UTF-8"><title>Log</title><link rel="stylesheet" href="style.css"></head>
<body>
    <?php require 'menu.php'; ?>
    <div class="contenedor">
        <h2>Registro de Operaciones</h2>
        <div style="background:#2a2a2a; padding:15px; border-radius:5px; font-family:monospace;">
            <?php echo htmlspecialchars(file_get_contents("log.txt")); ?>
        </div>
    </div>
</body>
</html>