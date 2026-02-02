<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$errores = [];
$exito = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password2 = trim($_POST['password2'] ?? '');

    // Validaciones básicas
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido";
    }

    if (strlen($password) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres";
    }

    if ($password !== $password2) {
        $errores[] = "Las contraseñas no coinciden";
    }

    // Si no hay errores, comprobar si el email ya existe
    if (empty($errores)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errores[] = "Este email ya está registrado";
        } else {
            // Registrar usuario
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->execute([$email, $hash]);

            $exito = "Registro completado. Ahora puedes iniciar sesión.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🔥 Registro Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h1>Crear Cuenta</h1>

    <?php foreach ($errores as $e): ?>
        <div class="msg-error"><?= $e ?></div>
    <?php endforeach; ?>

    <?php if ($exito): ?>
        <div class="msg-exito"><?= $exito ?></div>
        <a href="login.php" class="btn-volver">Ir al Login</a>
    <?php endif; ?>

    <?php if (!$exito): ?>
    <form method="post">

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <label>Repetir Contraseña:</label>
        <input type="password" name="password2" required>

        <br>
        <br>
        <br>

        <button type="submit">Registrarse</button>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
