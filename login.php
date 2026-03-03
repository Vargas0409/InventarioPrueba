<?php
session_start();
require 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

include 'includes/conexion.php';

$mensaje = "";

$jwtSecret = "ClaveJWT_SuperSegura_2026_1234567890!@#";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuarioInput = $_POST['usuario'] ?? '';
    $passwordInput = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuarioInput]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($passwordInput, $usuario['password'])) {

        $payload = [
            "id" => $usuario['id'],
            "usuario" => $usuario['usuario'],
            "iat" => time(),
            "exp" => time() + 3600
        ];

        $jwt = JWT::encode($payload, $jwtSecret, 'HS256');

        $_SESSION['jwt'] = $jwt;

        header("Location: index.php");
        exit;

    } else {
        $mensaje = "Usuario o contraseña incorrecta";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

</head>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <div class="login-wrapper">

        <h1 class="titulo">Inicio Sesión</h1>

        <div class="login-container">
            <form method="POST">

                <input type="text" name="usuario" placeholder="Usuario" required>

                <input type="password" name="password" placeholder="Contraseña" required>

                <button type="submit">Ingresar</button>

            </form>

            <?php if($mensaje): ?>
                <div class="error"><?= $mensaje ?></div>
            <?php endif; ?>

        </div>

    </div>

</body>
</html>
</html>