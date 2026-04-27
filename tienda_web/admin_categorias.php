<?php 
include 'config/conexion.php';
include 'includes/header.php';

if ($_SESSION['id_rol'] != 1) { header("Location: index.php"); exit(); }

// ELIMINAR
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conexion, "DELETE FROM categorias WHERE id_categoria = $id");
    header("Location: admin_categorias.php");
}

// CREAR
if (isset($_POST['guardar'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $desc = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    mysqli_query($conexion, "INSERT INTO categorias (nombre, descripcion) VALUES ('$nombre', '$desc')");
}

$res = mysqli_query($conexion, "SELECT * FROM categorias");
?>

<h2>Gestión de Categorías</h2>
<form method="POST" onsubmit="return validarGenerico('nombre')">
    <input type="text" name="nombre" id="nombre" placeholder="Nombre de Categoría" required>
    <input type="text" name="descripcion" placeholder="Descripción">
    <button type="submit" name="guardar">Agregar Categoría</button>
</form>

<table>
    <tr><th>ID</th><th>Nombre</th><th>Acciones</th></tr>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
    <tr>
        <td><?php echo $row['id_categoria']; ?></td>
        <td><?php echo $row['nombre']; ?></td>
        <td><a href="admin_categorias.php?del=<?php echo $row['id_categoria']; ?>" style="color:red">Eliminar</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
function validarGenerico(id) {
    if(document.getElementById(id).value.length < 3) {
        alert("El nombre es muy corto");
        return false;
    }
    return true;
}
</script>
<?php include 'includes/footer.php'; ?>