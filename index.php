<?php
require_once 'funciones.php';
comprobarSesion(); // Obliga a estar logueado para ver el index
escribirLog($_SESSION['usuario'], "Ha visitado index.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>UT02 - Tarea 5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require 'menu.php'; ?>
    <?php mostrarCabecera(); ?>
    <div class="contenedor">
        <h1>Tarea 5: POO, Excepciones y Formularios</h1>
        <p>Utiliza el menú superior para navegar entre las calculadoras orientadas a objetos y los formularios.</p>
    </div>
</body>
</html>