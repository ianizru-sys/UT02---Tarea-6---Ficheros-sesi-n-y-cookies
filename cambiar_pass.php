<?php
require_once 'funciones.php';
comprobarSesion();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevaPass = trim($_POST['nueva_pass']);
    $usuarioLogueado = $_SESSION['usuario'];
    
    $lineas = file("usuarios.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $nuevasLineas = [];
    $encontrado = false;
    
    foreach ($lineas as $linea) {
        list($u, $p) = explode(":", $linea);
        if ($u == $usuarioLogueado) {
            $nuevasLineas[] = "$u:$nuevaPass";
            $encontrado = true;
        } else {
            $nuevasLineas[] = $linea;
        }
    }
    
    if ($encontrado) {
        file_put_contents("usuarios.txt", implode(PHP_EOL, $nuevasLineas) . PHP_EOL);
        escribirLog($usuarioLogueado, "Cambio de contraseña");
        $mensaje = "¡Contraseña actualizada!";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Cambiar Contraseña</title><link rel="stylesheet" href="style.css"></head>
<body>
    <?php mostrarCabecera(); ?>
    <h1>Cambiar Contraseña</h1>
    <?php if ($mensaje) echo "<p style='color:blue'>$mensaje</p>"; ?>
    <form method="POST">
        <label>Nueva Contraseña: <input type="password" name="nueva_pass" required></label><br><br>
        <button type="submit">Cambiar</button>
    </form>
    <br><a href="index.php">Volver al menú</a>
</body>
</html>