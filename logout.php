<?php
require_once 'funciones.php';

if (isset($_SESSION['usuario'])) {
    escribirLog($_SESSION['usuario'], "Cierre de sesión");
}

session_destroy();
header("Location: login.php");
exit();
?>