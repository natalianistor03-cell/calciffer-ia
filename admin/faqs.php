<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/ia.php';

// -------------------------------------------------------------
// FUNCIÓN PARA GENERAR EMBEDDINGS
// -------------------------------------------------------------
function generarEmbedding($texto) {
    $apiKey = GEMINI_API_KEY;

    // Endpoint correcto para embeddings
    $url = "https://generativelanguage.googleapis.com/v1beta/models/text-embedding-004:embedContent?key=" . urlencode($apiKey);

    $payload = [
        "model" => "text-embedding-004",
        "content" => [
            "parts" => [
                ["text" => $texto]
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $response = curl_exec($ch);

    if (!$response) {
        return [];
    }

    $data = json_decode($response, true);

    return $data["embedding"]["values"] ?? [];
}

// -------------------------------------------------------------
// CREAR FAQ
// -------------------------------------------------------------
if (isset($_POST['pregunta'], $_POST['respuesta'])) {
    $pregunta = trim($_POST['pregunta']);
    $respuesta = trim($_POST['respuesta']);

    if ($pregunta !== "" && $respuesta !== "") {

        // Generar embedding
        $embedding = generarEmbedding($pregunta);
        $embeddingJSON = json_encode($embedding);

        $stmt = $pdo->prepare("INSERT INTO faqs (pregunta, respuesta, embedding) VALUES (?, ?, ?)");
        $stmt->execute([$pregunta, $respuesta, $embeddingJSON]);
    }
}

// -------------------------------------------------------------
// ELIMINAR FAQ
// -------------------------------------------------------------
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $pdo->prepare("DELETE FROM faqs WHERE id = ?")->execute([$id]);
}

// -------------------------------------------------------------
// LISTAR FAQs
// -------------------------------------------------------------
$faqs = $pdo->query("SELECT * FROM faqs ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>FAQs</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h1>Preguntas Frecuentes</h1>

    <!-- FORMULARIO PARA CREAR FAQ -->
    <form method="post">
        <label>Pregunta:</label>
        <input type="text" name="pregunta" required>

        <label>Respuesta:</label>
        <textarea name="respuesta" required></textarea> 
        <br>
        <br>
        <button type="submit">Guardar FAQ</button>
    </form>

    <h2>Listado de FAQs</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Pregunta</th>
            <th>Respuesta</th>
            <th>Eliminar</th>
        </tr>

        <?php foreach ($faqs as $f): ?>
            <tr>
                <td><?= $f['id'] ?></td>
                <td><?= htmlspecialchars($f['pregunta']) ?></td>
                <td><?= htmlspecialchars($f['respuesta']) ?></td>
                <td>
                    <a class="btn" href="faqs.php?eliminar=<?= $f['id'] ?>" 
                       onclick="return confirm('¿Eliminar esta FAQ?')">X</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a class="btn" href="panel.php">Volver</a></p>
</div>

</body>
</html>
