<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function escribirLog($usuario, $accion, $datos = "") {
    $fecha = date("Y-m-d H:i:s");
    $linea = "[$fecha] Usuario: $usuario | Acción: $accion";
    if (!empty($datos)) {
        $linea .= " | Datos: $datos";
    }
    $linea .= PHP_EOL;
    file_put_contents("log.txt", $linea, FILE_APPEND);
}

function comprobarSesion() {
    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }
}

function mostrarCabecera() {
    $usuario = $_SESSION['usuario'] ?? 'Invitado';
    echo "<div class='menu' style='text-align:right; background:#111;'>";
    echo "Usuario: <strong>" . htmlspecialchars($usuario) . "</strong> | ";
    if (isset($_SESSION['usuario'])) {
        echo "<a href='logout.php' style='color:#ff6b6b;'>Cerrar Sesión</a>";
    }
    echo "</div>";
}
?>