<?php
require_once 'funciones.php';
comprobarSesion();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevaPass = trim($_POST['nueva_pass']);
    $usuarioLogueado = $_SESSION['usuario'];
    
    $lineas = file("usuarios.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $nuevasLineas = [];
    
    foreach ($lineas as $linea) {
        list($u, $p) = explode(":", $linea);
        if ($u == $usuarioLogueado) {
            $nuevasLineas[] = "$u:$nuevaPass";
        } else {
            $nuevasLineas[] = $linea;
        }
    }
    file_put_contents("usuarios.txt", implode(PHP_EOL, $nuevasLineas) . PHP_EOL);
    escribirLog($usuarioLogueado, "Cambio de contraseña");
    $mensaje = "¡Contraseña actualizada!";
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Cambiar Contraseña</title><link rel="stylesheet" href="style.css"></head>
<body>
    <?php require 'menu.php'; ?>
    <div class="contenedor">
        <h2>Cambiar Contraseña</h2>
        <?php if ($mensaje) echo "<p style='color:lightgreen'>$mensaje</p>"; ?>
        <form method="POST">
            <label>Nueva Contraseña:</label><br>
            <input type="password" name="nueva_pass" required><br><br>
            <button type="submit">Cambiar</button>
        </form>
    </div>
</body>
</html>