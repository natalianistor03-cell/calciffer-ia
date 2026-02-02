<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

// Total de conversaciones
$totalConversaciones = $pdo->query("SELECT COUNT(*) FROM conversaciones")->fetchColumn();

// Total de mensajes
$totalMensajes = $pdo->query("SELECT COUNT(*) FROM mensajes")->fetchColumn();

// Mensajes del usuario
$mensajesUsuario = $pdo->query("SELECT COUNT(*) FROM mensajes WHERE remitente='usuario'")->fetchColumn();

// Mensajes del bot
$mensajesBot = $pdo->query("SELECT COUNT(*) FROM mensajes WHERE remitente='bot'")->fetchColumn();

// Uso de FAQs
$usoFAQ = $pdo->query("
    SELECT COUNT(*) 
    FROM mensajes 
    WHERE remitente='bot' 
    AND mensaje IN (SELECT respuesta FROM faqs)
")->fetchColumn();

// Uso de IA
$usoIA = $mensajesBot - $usoFAQ;

// Conversaciones por día (últimos 7 días)
$porDia = $pdo->query("
    SELECT DATE(creado_en) AS fecha, COUNT(*) AS total
    FROM conversaciones
    WHERE creado_en >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(creado_en)
    ORDER BY fecha ASC
")->fetchAll();

// Preparar datos para Chart.js
$labels = [];
$values = [];

foreach ($porDia as $d) {
    $labels[] = $d['fecha'];
    $values[] = $d['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Estadísticas del Chatbot</title>
    <link rel="stylesheet" href="../assets/style.css">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="container">
    <h1>Estadísticas del Chatbot</h1>

    <div class="stats-grid">

        <div class="stat-card">
            <h2><?= $totalConversaciones ?></h2>
            <p>Conversaciones totales</p>
        </div>

        <div class="stat-card">
            <h2><?= $totalMensajes ?></h2>
            <p>Mensajes totales</p>
        </div>

        <div class="stat-card">
            <h2><?= $mensajesUsuario ?></h2>
            <p>Mensajes de usuarios</p>
        </div>

        <div class="stat-card">
            <h2><?= $mensajesBot ?></h2>
            <p>Mensajes del bot</p>
        </div>

        <div class="stat-card">
            <h2><?= $usoFAQ ?></h2>
            <p>Respuestas por FAQ</p>
        </div>

        <div class="stat-card">
            <h2><?= $usoIA ?></h2>
            <p>Respuestas por IA</p>
        </div>

    </div>

    <h2>Gráfico: Conversaciones por día</h2>
    <canvas id="graficoLineas" height="120"></canvas>

    <h2>Gráfico: IA vs FAQs</h2>
    <canvas id="graficoDonut" height="120"></canvas>

    <p><a class="btn" href="panel.php">Volver</a></p>
</div>

<script>
// Datos PHP → JS
const labels = <?= json_encode($labels) ?>;
const values = <?= json_encode($values) ?>;

// Gráfico de líneas
new Chart(document.getElementById('graficoLineas'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Conversaciones',
            data: values,
            borderColor: '#ff6a00',
            backgroundColor: '#bb4e00',
            borderWidth: 3,
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        plugins: { legend: { labels: { color: '#fff' } } },
        scales: {
            x: { ticks: { color: '#fff' } },
            y: { ticks: { color: '#fff' } }
        }
    }
});

// Gráfico donut IA vs FAQ
new Chart(document.getElementById('graficoDonut'), {
    type: 'doughnut',
    data: {
        labels: ['IA', 'FAQs'],
        datasets: [{
            data: [<?= $usoIA ?>, <?= $usoFAQ ?>],
            backgroundColor: [
                'rgba(0, 120, 255, 0.7)',
                'rgba(255, 255, 255, 0.5)'
            ],
            borderColor: 'rgba(255,255,255,0.3)',
            borderWidth: 2
        }]
    },
    options: {
        plugins: { legend: { labels: { color: '#fff' } } }
    }
});
</script>

</body>
</html>
