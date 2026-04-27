<?php
session_start();
include 'config/conexion.php';

if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != 1) {
    die("Acceso denegado.");
}

if (isset($_GET['eliminar'])) {
    $id_eliminar = (int)$_GET['eliminar'];
    mysqli_query($conexion, "DELETE FROM productos WHERE id_producto = $id_eliminar");
    header("Location: admin_productos.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $desc = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $stock = (int)$_POST['stock'];
    
    $query_insert = "INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria, id_proveedor) 
                     VALUES ('$nombre', '$desc', $precio, $stock, 1, 1)";
    mysqli_query($conexion, $query_insert);
    header("Location: admin_productos.php");
    exit();
}

$query_productos = "SELECT * FROM productos";
$resultado_productos = mysqli_query($conexion, $query_productos);

include 'includes/header.php';
?>

<h2>Añadir Nuevo Producto</h2>
<form method="POST" action="admin_productos.php">
    <input type="hidden" name="crear" value="1">
    <input type="text" name="nombre" placeholder="Nombre del producto" required>
    <input type="text" name="descripcion" placeholder="Descripción breve" required>
    <input type="number" step="0.01" name="precio" placeholder="Precio (ej. 19.99)" required>
    <input type="number" name="stock" placeholder="Cantidad en stock" required>
    <button type="submit">Guardar Producto</button>
</form>

<hr>

<h2>Lista de Productos Actuales</h2>
<table>
    <thead>
        <tr>
            <th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($prod = mysqli_fetch_assoc($resultado_productos)): ?>
        <tr>
            <td><?php echo $prod['id_producto']; ?></td>
            <td><?php echo $prod['nombre']; ?></td>
            <td>$<?php echo number_format($prod['precio'], 2); ?></td>
            <td><?php echo $prod['stock']; ?></td>
            <td>
            <a href="editar_producto.php?id=<?php echo $prod['id_producto']; ?>" style="color: blue;">Editar</a> | 
            <a href="admin_productos.php?eliminar=<?php echo $prod['id_producto']; ?>" onclick="return confirm('¿Seguro?');" style="color: red;">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>