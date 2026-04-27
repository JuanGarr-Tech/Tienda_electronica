<head>
    <meta charset="UTF-8">
    <title>Tienda en Línea</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<?php
session_start();
include 'config/conexion.php';

if (!isset($_SESSION['id_usuario']) || empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['comprar'])) {
    $id_usuario = $_SESSION['id_usuario'];
    $total = (float)$_POST['total'];

    $query_venta = "INSERT INTO ventas (id_usuario, total) VALUES ($id_usuario, $total)";
    mysqli_query($conexion, $query_venta);
    
    $id_venta = mysqli_insert_id($conexion); 

    foreach ($_SESSION['carrito'] as $id_prod => $cant) {
        $query_precio = "SELECT precio FROM productos WHERE id_producto = $id_prod";
        $res = mysqli_query($conexion, $query_precio);
        $prod = mysqli_fetch_assoc($res);
        $precio_unitario = $prod['precio'];

        $query_detalle = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario) 
                          VALUES ($id_venta, $id_prod, $cant, $precio_unitario)";
        mysqli_query($conexion, $query_detalle);

        mysqli_query($conexion, "UPDATE productos SET stock = stock - $cant WHERE id_producto = $id_prod");
    }

    unset($_SESSION['carrito']);

    echo "<h1>¡Compra realizada con éxito!</h1>";
    echo "<p>Gracias por tu compra. Tu número de pedido es: #$id_venta</p>";
    echo '<a href="index.php">Volver a la tienda</a>';
}
?>