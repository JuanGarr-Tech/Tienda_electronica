<?php
session_start();
include 'config/conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = []; }

if (isset($_POST['agregar'])) {
    $id_producto = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];
    if (isset($_SESSION['carrito'][$id_producto])) {
        $_SESSION['carrito'][$id_producto] += $cantidad;
    } else {
        $_SESSION['carrito'][$id_producto] = $cantidad;
    }
    header("Location: carrito.php");
    exit();
}

if (isset($_GET['vaciar'])) {
    unset($_SESSION['carrito']);
    header("Location: carrito.php");
    exit();
}

include 'includes/header.php';
?>

<h2>Mi Carrito</h2>
<p><a href="carrito.php?vaciar=1" style="color: red; text-decoration: none;">🗑️ Vaciar Carrito</a></p>

<?php if (empty($_SESSION['carrito'])): ?>
    <p>Tu carrito está vacío.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
        </tr>
        <?php 
        $total_compra = 0;
        foreach ($_SESSION['carrito'] as $id_prod => $cant): 
            $query = "SELECT nombre, precio FROM productos WHERE id_producto = $id_prod";
            $res = mysqli_query($conexion, $query);
            $producto = mysqli_fetch_assoc($res);
            
            $subtotal = $producto['precio'] * $cant;
            $total_compra += $subtotal;
        ?>
        <tr>
            <td><?php echo $producto['nombre']; ?></td>
            <td><?php echo $cant; ?></td>
            <td>$<?php echo number_format($subtotal, 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <h3>Total: $<?php echo number_format($total_compra, 2); ?></h3>
    
    <form action="comprar.php" method="POST">
        <input type="hidden" name="total" value="<?php echo $total_compra; ?>">
        <button type="submit" name="comprar">Confirmar Compra</button>
    </form>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>