<div class="menu">
    <a href="index.php">Inicio</a>
    <a href="calculadora_basica.php">Calc. Básica</a>
    <a href="calculadora_cientifica.php">Calc. Científica</a>
    <a href="edad.php">Formulario Edad</a>
    <a href="secuencia.php">Secuencia Numérica</a>
    
    <!-- NUEVO -->
    <a href="cambiar_pass.php">Cambiar Pass</a>
    <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario'] === 'Admin'): ?>
        <a href="ver_log.php" style="color:#4dff4d;">Ver Log (Admin)</a>
    <?php endif; ?>
</div>