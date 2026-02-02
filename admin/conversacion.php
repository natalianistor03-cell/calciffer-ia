<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM mensajes WHERE conversacion_id = ? ORDER BY enviado_en ASC");
$stmt->execute([$id]);
$mensajes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Conversación <?= $id ?></title>

    <!-- Tipografía -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h1>Conversación #<?= $id ?></h1>

    <!-- BUSCADOR -->
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Buscar en la conversación...">
        <button class="nav-btn" id="prevBtn">⬅</button> 
        <button class="nav-btn" id="nextBtn">➡</button>
        <span id="searchCount"></span>
        <span id="searchIndex"></span>
    </div>

    <!-- MENSAJES -->
    <div style="max-height:400px; overflow-y:auto;" id="chatBox">
        <?php foreach ($mensajes as $m): ?>
        <div class="msg-<?= $m['remitente'] ?>">
            <strong><?= ucfirst($m['remitente']) ?>:</strong><br>
            <div class="msg-text">
                <?= nl2br(htmlspecialchars($m['mensaje'])) ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <p><a class="btn" href="panel.php">Volver</a></p>
</div>

<!-- SCRIPT 1: BUSCAR Y RESALTAR -->
<script>
document.getElementById("searchInput").addEventListener("input", function() {
    const text = this.value.toLowerCase();
    const mensajes = document.querySelectorAll(".msg-text");
    matches = [];
    currentIndex = -1;

    mensajes.forEach(msg => {
        const original = msg.textContent;
        msg.innerHTML = original; // limpiar resaltado previo

        if (text.length > 0 && original.toLowerCase().includes(text)) {
            const regex = new RegExp(`(${text})`, "gi");
            msg.innerHTML = original.replace(regex, "<span class='highlight'>$1</span>");

            msg.querySelectorAll(".highlight").forEach(h => matches.push(h));
        }
    });

    document.getElementById("searchCount").textContent =
        text.length > 0 ? `${matches.length} resultados` : "";

    document.getElementById("searchIndex").textContent = "";
});
</script>

<!-- SCRIPT 2: NAVEGAR ENTRE COINCIDENCIAS -->
<script>
let matches = [];
let currentIndex = -1;

function goToMatch(index) {
    if (matches.length === 0) return;

    currentIndex = (index + matches.length) % matches.length;

    const el = matches[currentIndex];

    el.scrollIntoView({
        behavior: "smooth",
        block: "center"
    });

    matches.forEach(m => m.style.background = "#ff7a00");
    el.style.background = "#ffd000";

    document.getElementById("searchIndex").textContent =
        `${currentIndex + 1} / ${matches.length}`;
}

document.getElementById("nextBtn").addEventListener("click", () => {
    goToMatch(currentIndex + 1);
});

document.getElementById("prevBtn").addEventListener("click", () => {
    goToMatch(currentIndex - 1);
});
</script>

</body>
</html>
