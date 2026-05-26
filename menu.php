<?php
session_start();

// Evitar que el navegador guarde caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Verificar sesión activa
if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="diseño.css">
</head>
<body>
    <nav style="background:#333; padding:10px;">
        <a href="seleccionar_restaurante.php" style="color:white; margin-right:15px;">Restaurantes</a>
        <a href="mis_pedidos.php" style="color:white; margin-right:15px;">Mis Pedidos</a>
        <a href="logout.php" class="logout-btn">Cerrar Sesión</a>

         

    </nav>
</body>
</html>