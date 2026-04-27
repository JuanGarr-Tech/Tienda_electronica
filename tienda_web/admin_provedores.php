<?php 
include 'config/conexion.php';
include 'includes/header.php';

if ($_SESSION['id_rol'] != 1) { header("Location: index.php"); exit(); }

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conexion, "DELETE FROM proveedores WHERE id_proveedor = $id");
    header("Location: admin_proveedores.php");
}

if (isset($_POST['guardar'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $contacto = mysqli_real_escape_string($conexion, $_POST['contacto']);
    mysqli_query($conexion, "INSERT INTO proveedores (nombre, contacto) VALUES ('$nombre', '$contacto')");
}

$res = mysqli_query($conexion, "SELECT * FROM proveedores");
?>

<h2>Gestión de Proveedores</h2>
<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre de Empresa" required>
    <input type="text" name="contacto" placeholder="Email o Teléfono de contacto">
    <button type="submit" name="guardar">Agregar Proveedor</button>
</form>

<table>
    <tr><th>ID</th><th>Proveedor</th><th>Contacto</th><th>Acciones</th></tr>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
    <tr>
        <td><?php echo $row['id_proveedor']; ?></td>
        <td><?php echo $row['nombre']; ?></td>
        <td><?php echo $row['contacto']; ?></td>
        <td><a href="admin_proveedores.php?del=<?php echo $row['id_proveedor']; ?>" style="color:red">Eliminar</a></td>
    </tr>
    <?php endwhile; ?>
</table>
<?php include 'includes/footer.php'; ?>