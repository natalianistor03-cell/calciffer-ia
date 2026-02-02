<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->query("
    SELECT c.id, c.creado_en,
           (SELECT mensaje FROM mensajes WHERE conversacion_id = c.id ORDER BY enviado_en DESC LIMIT 1) AS ultimo
    FROM conversaciones c
    ORDER BY c.creado_en DESC
");
$conversaciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h1>Conversaciones</h1>

    <p><a class="btn" href="faqs.php">Gestionar FAQs</a></p>

    <table>
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Último mensaje</th>
            <th>Ver</th>
        </tr>

        <?php foreach ($conversaciones as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= $c['creado_en'] ?></td>
                <td><?= htmlspecialchars($c['ultimo']) ?></td>
                <td><a class="btn" href="conversacion.php?id=<?= $c['id'] ?>">Abrir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
            <br>
    <p><a class="btn" href="estadisticas.php">Ver estadísticas</a></p>
    <br>
    <p><a class="btn" href="logout.php">Cerrar sesión</a></p>
</div>

</body>
</html>
