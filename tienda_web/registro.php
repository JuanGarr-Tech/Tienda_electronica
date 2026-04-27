<head>
    <meta charset="UTF-8">
    <title>Tienda en Línea</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<?php
session_start();
include 'config/conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];
    
    $id_rol = 2; 

    $check_email = mysqli_query($conexion, "SELECT email FROM usuarios WHERE email = '$email'");
    
    if (mysqli_num_rows($check_email) > 0) {
        $mensaje = "<p style='color:red;'>El correo electrónico ya está registrado.</p>";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO usuarios (nombre, email, password, id_rol) VALUES ('$nombre', '$email', '$password_hash', $id_rol)";
        
        if (mysqli_query($conexion, $query)) {
            $mensaje = "<p style='color:green;'>¡Usuario creado con éxito! <a href='login.php'>Inicia sesión aquí</a>.</p>";
        } else {
            $mensaje = "<p style='color:red;'>Error al registrar: " . mysqli_error($conexion) . "</p>";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Crear Cuenta (Docente/Cliente)</h1>
        <nav>
            <a href="login.php">Ya tengo cuenta</a>
            <a href="index.php">Ir a la Tienda</a>
        </nav>
    </header>

    <main style="max-width: 400px; margin: 40px auto;">
        <?php echo $mensaje; ?>

        <form method="POST" onsubmit="return validarRegistro()">
            <input type="text" name="nombre" id="nombre" placeholder="Nombre completo" required>
            <input type="email" name="email" id="email" placeholder="Correo electrónico" required>
            <input type="password" name="password" id="password" placeholder="Contraseña (mínimo 6 caracteres)" required>
            
            <button type="submit">Registrarme</button>
        </form>
    </main>

    <script>
    function validarRegistro() {
        let nombre = document.getElementById('nombre').value;
        let password = document.getElementById('password').value;

        if (nombre.trim().length < 3) {
            alert("Por favor, ingresa un nombre real.");
            return false;
        }

        if (password.length < 6) {
            alert("La contraseña debe tener al menos 6 caracteres por seguridad.");
            return false;
        }

        return true;
    }
    </script>
</body>
</html>
<?php include 'includes/footer.php'; ?>