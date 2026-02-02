<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/ia.php';

$data = json_decode(file_get_contents("php://input"), true);
$mensaje = trim($data["mensaje"] ?? "");

if ($mensaje === "") {
    echo json_encode(["respuesta" => "No entendí tu mensaje."]);
    exit;
}

session_start();

if (!isset($_SESSION["conversacion_id"])) {
    $stmt = $pdo->prepare("INSERT INTO conversaciones () VALUES ()");
    $stmt->execute();
    $_SESSION["conversacion_id"] = $pdo->lastInsertId();
}

$conversacion_id = $_SESSION["conversacion_id"];

$stmt = $pdo->prepare("INSERT INTO mensajes (conversacion_id, remitente, mensaje) VALUES (?, 'usuario', ?)");
$stmt->execute([$conversacion_id, $mensaje]);


// --------------------------------------------------
//  1. BUSCAR FAQ (coincidencia parcial e inteligente)
// --------------------------------------------------

$stmt = $pdo->prepare("SELECT pregunta, respuesta FROM faqs");
$stmt->execute();
$faqs = $stmt->fetchAll();

$mejorCoincidencia = null;
$mejorPorcentaje = 0;

foreach ($faqs as $faq) {
    similar_text(strtolower($mensaje), strtolower($faq["pregunta"]), $porcentaje);

    if ($porcentaje > $mejorPorcentaje) {
        $mejorPorcentaje = $porcentaje;
        $mejorCoincidencia = $faq;
    }
}

// Si la coincidencia supera el 60%, se usa la FAQ
$coincidencias = [];

foreach ($faqs as $faq) {
    similar_text(strtolower($mensaje), strtolower($faq["pregunta"]), $porcentaje);

    if ($porcentaje >= 60) {
        $coincidencias[] = $faq;
    }
}

if (!empty($coincidencias)) {
    // Elegir una respuesta aleatoria entre todas las coincidencias
    $faqElegida = $coincidencias[array_rand($coincidencias)];
    $respuesta = $faqElegida["respuesta"];

    $stmt = $pdo->prepare("INSERT INTO mensajes (conversacion_id, remitente, mensaje) VALUES (?, 'bot', ?)");
    $stmt->execute([$conversacion_id, $respuesta]);

    echo json_encode(["respuesta" => nl2br($respuesta)]);
    exit;
}



// --------------------------------------------------
//  2. SI NO HAY FAQ → USAR GEMINI
// --------------------------------------------------

$apiKey = GEMINI_API_KEY;

$url = "https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent?key=" . urlencode($apiKey);

$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $mensaje]
            ]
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
    echo json_encode(["respuesta" => "Error CURL: " . curl_error($ch)]);
    exit;
}

$data = json_decode($response, true);

if (isset($data["error"])) {
    echo json_encode([
        "respuesta" => "Lo siento, ahora mismo no puedo responder. Inténtalo de nuevo en unos segundos."
    ]);
    exit;
}

$respuesta = $data["candidates"][0]["content"]["parts"][0]["text"]
             ?? "Lo siento, no tengo una respuesta en este momento.";

$stmt = $pdo->prepare("INSERT INTO mensajes (conversacion_id, remitente, mensaje) VALUES (?, 'bot', ?)");
$stmt->execute([$conversacion_id, $respuesta]);

echo json_encode(["respuesta" => nl2br($respuesta)]);
