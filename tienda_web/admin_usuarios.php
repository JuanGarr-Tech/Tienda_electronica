<?php
include 'config/conexion.php';
include 'includes/header.php'; 

if ($_SESSION['id_rol'] != 1) { header("Location: index.php"); exit(); }

if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    mysqli_query($conexion, "DELETE FROM usuarios WHERE id_usuario = $id");
    echo "<script>window.location='admin_usuarios.php';</script>";
}

$res = mysqli_query($conexion, "SELECT * FROM usuarios");
?>

<h2>Gestión de Usuarios (Clientes / Docentes)</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
    <tr>
        <td><?php echo $row['id_usuario']; ?></td>
        <td><?php echo $row['nombre']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo ($row['id_rol'] == 1) ? 'Administrador' : 'Docente/Cliente'; ?></td>
        <td>
            <?php if($row['id_usuario'] != $_SESSION['id_usuario']): ?>
                <a href="admin_usuarios.php?del=<?php echo $row['id_usuario']; ?>" onclick="return confirm('¿Borrar usuario?');" style="color:red">Eliminar</a>
            <?php else: ?>
                <span style="color: gray;">(Tú)</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include 'includes/footer.php';  ?>