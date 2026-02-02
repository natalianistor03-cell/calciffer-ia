document.addEventListener("DOMContentLoaded", () => {

    const launcher = document.querySelector(".chatbot-launcher");
    const widget = document.querySelector(".chatbot-widget");

    const chat = document.querySelector(".chatbot-mensajes");
    const input = document.querySelector(".chatbot-input");
    const botonEnviar = document.querySelector(".chatbot-enviar");

    // Botón de cerrar estilo fuego
    const closeBtn = document.querySelector(".chatbot-close");

    // Abrir/cerrar widget al pulsar la burbuja
    launcher.addEventListener("click", () => {
        widget.style.display = widget.style.display === "none" ? "flex" : "none";
    });

    // Cerrar widget con la X
    closeBtn.addEventListener("click", () => {
        widget.style.display = "none";
    });

    // Añadir mensaje al chat
    function agregarMensaje(texto, tipo) {
        const div = document.createElement("div");
        div.className = "chatbot-mensaje " + tipo;
        div.innerHTML = texto;
        chat.appendChild(div);

        chat.scrollTo({
            top: chat.scrollHeight,
            behavior: "smooth"
        });
    }

    // Mostrar indicador "pensando..."
    function mostrarPensando() {
        const div = document.createElement("div");
        div.className = "chatbot-mensaje bot loading";
        div.innerHTML = "🔥 Pensando...";
        chat.appendChild(div);

        chat.scrollTo({
            top: chat.scrollHeight,
            behavior: "smooth"
        });
    }

    // Quitar indicador "pensando..."
    function quitarPensando() {
        const loader = document.querySelector(".loading");
        if (loader) loader.remove();
    }

    // Eventos de envío
    botonEnviar.addEventListener("click", enviarMensaje);
    input.addEventListener("keypress", (e) => {
        if (e.key === "Enter") enviarMensaje();
    });

    // Enviar mensaje al servidor
    function enviarMensaje() {
        const texto = input.value.trim();
        if (texto === "") return;

        agregarMensaje(texto, "usuario");
        input.value = "";

        botonEnviar.disabled = true;
        mostrarPensando();

        fetch("api_chat.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ mensaje: texto })
        })
        .then(res => res.json())
        .then(data => {
            quitarPensando();

            if (!data || !data.respuesta) {
                agregarMensaje("Lo siento, hubo un problema al procesar tu mensaje.", "bot");
                return;
            }

            agregarMensaje(data.respuesta, "bot");
        })
        .catch(() => {
            quitarPensando();
            agregarMensaje("Lo siento, no puedo responder ahora mismo. Inténtalo más tarde.", "bot");
        })
        .finally(() => {
            botonEnviar.disabled = false;
        });
    }
    // --- Redimensionar el chatbot con el ratón ---
        const resizer = document.querySelector(".chatbot-resizer");
        let isResizing = false;
        let startX, startY, startWidth, startHeight, startTop, startLeft;

        resizer.addEventListener("mousedown", e => {
            e.preventDefault();
            isResizing = true;

            const rect = widget.getBoundingClientRect();

            startX = e.clientX;
            startY = e.clientY;
            startWidth = rect.width;
            startHeight = rect.height;
            startTop = rect.top;
            startLeft = rect.left;

            document.body.style.userSelect = "none";
        });

        document.addEventListener("mousemove", e => {
            if (!isResizing) return;

            const dx = e.clientX - startX;
            const dy = e.clientY - startY;

            const newWidth = startWidth - dx;
            const newHeight = startHeight - dy;
            const newTop = startTop + dy;
            const newLeft = startLeft + dx;

            if (newWidth > 260) {
                widget.style.width = newWidth + "px";
                widget.style.left = newLeft + "px";
            }

            if (newHeight > 300) {
                widget.style.height = newHeight + "px";
                widget.style.top = newTop + "px";
            }
        });

        document.addEventListener("mouseup", () => {
            isResizing = false;
            document.body.style.userSelect = "auto";
        });

        // --- Chispas al pasar el mouse sobre el launcher ---
        const sparkContainer = document.getElementById("spark-container");
        const launcherBtn = document.querySelector(".chatbot-launcher");

        launcherBtn.addEventListener("mousemove", e => {
            const rect = launcherBtn.getBoundingClientRect();
            const x = e.clientX;
            const y = e.clientY;

            crearChispa(x, y);
        });

        function crearChispa(x, y) {
            const spark = document.createElement("div");
            spark.classList.add("spark");

            spark.style.left = x + "px";
            spark.style.top = y + "px";

            sparkContainer.appendChild(spark);

            setTimeout(() => spark.remove(), 600);
        }


});
