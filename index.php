<?php
require_once 'funciones.php';
comprobarSesion(); // Obliga a estar logueado para ver el index
escribirLog($_SESSION['usuario'], "Ha visitado index.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>UT02 - Tarea 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'menu.php'; ?>
    <?php mostrarCabecera(); ?>
    <div class="contenedor">
        <h1>Tarea 6: Ficheros, Sesiones y Cookies</h1>
        <p>Utiliza el menú superior para navegar entre las distintas opciones.</p>
    </div>
</body>
</html>