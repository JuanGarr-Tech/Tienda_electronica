<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Tienda</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">🛒 Tienda Virtual</div>
    <nav>
        <a href="index.php">Inicio</a>
        <?php if(isset($_SESSION['id_rol'])): ?>
            <?php if($_SESSION['id_rol'] == 1): ?>
                <a href="admin_productos.php">Productos</a>
                <a href="admin_usuarios.php">Usuarios</a>
            <?php endif; ?>
            <a href="carrito.php">Carrito</a>
            <a href="logout.php" style="color: #e74c3c;">Salir (<?php echo $_SESSION['nombre']; ?>)</a>
        <?php else: ?>
            <a href="login.php">Entrar</a>
            <a href="registro.php">Registrarse</a>
        <?php endif; ?>
    </nav>
</header>
<main>