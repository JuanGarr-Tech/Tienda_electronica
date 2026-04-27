<?php
include 'config/conexion.php';
include 'includes/header.php'; 

if ($_SESSION['id_rol'] != 1) { header("Location: index.php"); exit(); }

$id = (int)$_GET['id']; 

if (isset($_POST['actualizar'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $precio = (float)$_POST['precio'];
    $stock = (int)$_POST['stock'];
    
    mysqli_query($conexion, "UPDATE productos SET nombre='$nombre', precio=$precio, stock=$stock WHERE id_producto=$id");
    
    echo "<script>window.location='admin_productos.php';</script>";
    exit();
}

$res = mysqli_query($conexion, "SELECT * FROM productos WHERE id_producto = $id");
$prod = mysqli_fetch_assoc($res);
?>

<h2>Editar Producto</h2>
<form method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $prod['nombre']; ?>" required>
    
    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" value="<?php echo $prod['precio']; ?>" required>
    
    <label>Stock:</label>
    <input type="number" name="stock" value="<?php echo $prod['stock']; ?>" required>
    
    <button type="submit" name="actualizar" style="background: #f39c12;">Actualizar Producto</button>
</form>

<?php include 'includes/footer.php'; ?>