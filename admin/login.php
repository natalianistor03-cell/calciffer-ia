<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        header("Location: panel.php");
        exit;
    } else {
        $errores[] = "Credenciales incorrectas";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🔥 Login Admin</title>
    <!-- Tipografía futurista -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h1>Login</h1>

    <?php foreach ($errores as $e): ?>
        <div class="msg-error"><?= $e ?></div>
    <?php endforeach; ?>

    <form method="post">
        <label>Email:</label>
        <input type="email" name="email">

        <label>Contraseña:</label>
        <input type="password" name="password">

        <br>
        <br>
        <br>

        <button type="submit">Acceder</button>
    </form>
</div>

</body>
</html>
