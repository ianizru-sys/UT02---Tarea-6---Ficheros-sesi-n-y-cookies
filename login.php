<?php
require_once 'funciones.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['usuario']);
    $pass = trim($_POST['password']);
    $datosLog = "Intento de login con usuario: " . $user;

    $lineas = file("usuarios.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $valido = false;

    foreach ($lineas as $linea) {
        list($u, $p) = explode(":", $linea);
        if ($u == $user && $p == $pass) {
            $valido = true;
            break;
        }
    }

    if ($valido) {
        $_SESSION['usuario'] = $user;
        escribirLog($user, "Login correcto", $datosLog);
        header("Location: index.php");
        exit();
    } else {
        escribirLog($user, "Login FALLIDO", $datosLog);
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
    <?php mostrarCabecera(); ?>
    <h1>Iniciar Sesión</h1>
    <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
        <label>Usuario: <input type="text" name="usuario" required></label><br><br>
        <label>Contraseña: <input type="password" name="password" required></label><br><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>