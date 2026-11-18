<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function escribirLog($usuario, $accion, $datos = "") {
    $fecha = date("Y-m-d H:i:s");
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
    $linea = "[$fecha] IP: $ip | Usuario: $usuario | Acción: $accion";
    if (!empty($datos)) {
        $linea .= " | Datos introducidos: $datos";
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
    echo "<div style='background:#333; color:white; padding:10px; margin-bottom:20px; text-align:right;'>";
    echo "Usuario: <strong>" . htmlspecialchars($usuario) . "</strong> | ";
    if (isset($_SESSION['usuario'])) {
        echo "<a href='logout.php' style='color:#ff4d4d;'>Cerrar Sesión</a>";
    } else {
        echo "<a href='login.php' style='color:#4dff4d;'>Iniciar Sesión</a>";
    }
    echo "</div>";
}
?>