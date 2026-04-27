
<?php
session_start();
include 'config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conexion, $query);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);

        if (password_verify($password, $usuario['password'])) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['id_rol'] = $usuario['id_rol'];

            header("Location: index.php"); 
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "El usuario no existe.";
    }
}
?>
<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Iniciar Sesión</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <div style="text-align: center; margin-top: 15px;">
        <p>¿No tienes cuenta? <a href="registro.php" style="color: #27ae60; font-weight: bold;">Regístrate aquí</a></p>
    </div>
    <form id="loginForm" method="POST" onsubmit="return validarLogin()">
        <input type="email" name="email" id="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" id="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <script>
    function validarLogin() {
        let email = document.getElementById('email').value;
        if (email.indexOf('@') === -1) {
            alert("Por favor, ingresa un correo válido.");
            return false;
        }
        return true;
    }
    </script>
</body>
</html>
<?php include 'includes/footer.php'; ?>