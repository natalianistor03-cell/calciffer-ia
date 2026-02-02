<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>🔥 Calciffer — IA</title>

    <!-- Tipografía futurista -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Estilos del widget -->
    <link rel="stylesheet" href="widget.css">

    <style>
        /* Fondo épico estilo fuego */
        body {
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at center, #2a0f00, #0d0300 70%);
            color: #ffb38a;
            font-family: "Inter", sans-serif;
            overflow-x: hidden;
        }

        /* Hero principal */
        .hero {
            text-align: center;
            padding: 120px 20px;
        }

        .hero h1 {
            font-family: "Orbitron", sans-serif;
            font-size: 3.5rem;
            color: #ff6a00;
            text-shadow: 0 0 20px rgba(255, 80, 0, 0.8);
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.2rem;
            color: #ffddc7;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* Sección de características */
        .features {
            margin-top: 80px;
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            padding: 20px;
        }

        .feature-box {
            background: rgba(255, 80, 0, 0.08);
            border: 1px solid rgba(255, 80, 0, 0.3);
            padding: 20px;
            width: 260px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 0 15px rgba(255, 80, 0, 0.2);
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 25px rgba(255, 80, 0, 0.4);
        }

        .feature-box h3 {
            font-family: "Orbitron", sans-serif;
            color: #ff6a00;
            margin-bottom: 10px;
        }

        /* Footer */
        footer {
            margin-top: 100px;
            text-align: center;
            padding: 20px;
            color: #ffb38a;
            opacity: 0.7;
        }
    </style>
</head>


<body>
<canvas id="fireParticles"></canvas>
    <!-- HERO -->
    <div class="hero">
        <h1>🔥 Calciffer Bot 1.0</h1>
        <br>
        <p>Bienvenido al reino del fuego. Aquí, tu asistente arde con conocimiento y responde con la fuerza de un volcán.</p>
    </div>

    <!-- FEATURES -->
    <div class="features">
        <div class="feature-box">
            <h3>⚡ Respuestas rápidas</h3>
            <p>Tu asistente procesa tus preguntas con velocidad incandescente.</p>
        </div>

        <div class="feature-box">
            <h3>🔥 Estilo volcánico</h3>
            <p>Un diseño ardiente que combina con tu launcher animado.</p>
        </div>

        <div class="feature-box">
            <h3>🛡️ Modo oscuro</h3>
            <p>Automático, elegante y perfecto para la noche.</p>
        </div>
    </div>

    <!-- Botón flotante del chatbot (FIRE MODE) -->
    <div id="spark-container"></div>
    <div class="chatbot-launcher">
        <div class="loader">
          <svg width="100" height="100" viewBox="0 0 100 100">
            <defs>
              <mask id="clipping">
                <polygon points="0,0 100,0 100,100 0,100" fill="black"></polygon>
                <polygon points="25,25 75,25 50,75" fill="white"></polygon>
                <polygon points="50,25 75,75 25,75" fill="white"></polygon>
                <polygon points="35,35 65,35 50,65" fill="white"></polygon>
                <polygon points="35,35 65,35 50,65" fill="white"></polygon>
                <polygon points="35,35 65,35 50,65" fill="white"></polygon>
                <polygon points="35,35 65,35 50,65" fill="white"></polygon>
              </mask>
            </defs>
          </svg>
          <div class="box"></div>
        </div>
    </div>

    <!-- Ventana del chatbot -->
    <div class="chatbot-widget" style="display:none;">
        <div class="chatbot-header">
            🔥 CALCIFFER
            <span class="chatbot-close">✖</span>
        </div>


        <div class="chatbot-mensajes"></div>

        <div class="chatbot-footer">
            <input type="text" class="chatbot-input" placeholder="Invoca una pregunta...">
            <button class="chatbot-enviar">Enviar</button>
        </div>
        <div class="chatbot-resizer"></div>
    </div>

    <!-- Script del widget -->
    <script src="widget.js"></script>

    <footer>
        © 2026 Calciffer Bot 1.0 — Tu asistente ardiente <br>
        © Desarrollado por — NN
    </footer>
<script>
const canvas = document.getElementById("fireParticles");
const ctx = canvas.getContext("2d");

function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener("resize", resizeCanvas);

const particles = [];
const particleCount = 120;

function createParticle() {
    return {
        x: Math.random() * canvas.width,
        y: canvas.height + Math.random() * 100,
        size: Math.random() * 3 + 1,
        speedY: Math.random() * 1.5 + 0.5,
        speedX: (Math.random() - 0.5) * 0.4,
        opacity: Math.random() * 0.6 + 0.2,
        color: `rgba(${255}, ${Math.floor(Math.random()*120)}, 0,`
    };
}

for (let i = 0; i < particleCount; i++) {
    particles.push(createParticle());
}

function animateParticles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach(p => {
        ctx.beginPath();
        ctx.fillStyle = p.color + p.opacity + ")";
        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
        ctx.fill();

        p.y -= p.speedY;
        p.x += p.speedX;
        p.opacity -= 0.002;

        if (p.y < -20 || p.opacity <= 0) {
            Object.assign(p, createParticle());
        }
    });

    requestAnimationFrame(animateParticles);
}

animateParticles();
</script>
</body>
</html>
