
<head>
    <meta charset="UTF-8">
    <title>Tienda en Línea</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<?php
include 'config/conexion.php';

$email = "admin@tienda.com";
$password_plana = "123456";

$password_encriptada = password_hash($password_plana, PASSWORD_DEFAULT);

mysqli_query($conexion, "DELETE FROM usuarios WHERE email = '$email'");

$query = "INSERT INTO usuarios (nombre, email, password, id_rol)
          VALUES ('Administrador', '$email', '$password_encriptada', 1)";

if (mysqli_query($conexion, $query)) {
    echo "<h1>¡Usuario creado con éxito!</h1>";
    echo "<p>Ya puedes ir al login e iniciar sesión con:</p>";
    echo "<ul>";
    echo "<li><b>Correo:</b> $email</li>";
    echo "<li><b>Contraseña:</b> $password_plana</li>";
    echo "</ul>";
    echo '<a href="login.php">Ir a Iniciar Sesión</a>';
} else {
    echo "Hubo un error: " . mysqli_error($conexion);
}
?>