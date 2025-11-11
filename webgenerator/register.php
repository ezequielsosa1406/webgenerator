<?php
session_start();
include("conexion.php");

if (isset($_SESSION['idUsuario'])) {
    header("Location: panel.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass1 = $_POST['password'];
    $pass2 = $_POST['repassword'];

    if ($pass1 != $pass2) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {
        $check = $conn->prepare("SELECT * FROM usuarios WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $mensaje = "Este email ya está registrado.";
        } else {
            $insert = $conn->prepare("INSERT INTO usuarios (email, password) VALUES (?, ?)");
            $insert->bind_param("ss", $email, $pass1);
            $insert->execute();
            $mensaje = "Registro exitoso. Redirigiendo...";
            header("refresh:2;url=login.php");
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registrarte es simple.</title>
</head>
<body>
    <h2>Registrarte es simple.</h2>
    <form method="POST">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>
        <label>Repetir contraseña:</label><br>
        <input type="password" name="repassword" required><br><br>
        <input type="submit" value="Registrar">
    </form>
    <p><a href="login.php">Volver al login</a></p>
    <p style="color:red;"><?php echo $mensaje; ?></p>
</body>
</html>
