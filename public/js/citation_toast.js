(function () {
    function obterTextoCitacao() {
        const hoje = new Date();
        const dia = String(hoje.getDate()).padStart(2, "0");
        const mes = String(hoje.getMonth() + 1).padStart(2, "0");
        const ano = hoje.getFullYear();
        const urlBase = window.location.origin;

        return `GABRIEL, Daniela; PIRES, Rodrigo; DIAS, Rafael; MEDEIROS, Nádia; VIANA, Mário. Territorium: Plataforma e Gerador de Mapas Históricos de Forais. Disponível em: ${urlBase}. Acesso em: ${dia}/${mes}/${ano}.`;
    }

    function garantirToastExiste() {
        let toast = document.getElementById("citationToast");
        if (toast) return toast;

        toast = document.createElement("div");
        toast.id = "citationToast";
        toast.className = "citation-toast";
        toast.setAttribute("role", "status");
        toast.setAttribute("aria-live", "polite");
        toast.innerHTML = `
            <div class="citation-toast-header">
                <span class="citation-toast-title">COMO CITAR</span>
                <button type="button" class="citation-toast-close" aria-label="Fechar aviso">✕</button>
            </div>
            <p class="citation-toast-desc">
                Ao utilizar este mapa ou os dados em trabalhos académicos, cite a fonte:
            </p>
            <div class="citation-toast-quote" id="citationToastText"></div>
            <div class="citation-toast-actions">
                <a href="/about" class="citation-toast-link">Ver detalhes na página Sobre</a>
                <button type="button" class="citation-toast-copy" id="btnCopyToastCitation">COPIAR CITAÇÃO</button>
            </div>
        `;
        document.body.appendChild(toast);

        toast.querySelector(".citation-toast-close")?.addEventListener("click", () => {
            toast.classList.remove("show");
        });

        toast.querySelector("#btnCopyToastCitation")?.addEventListener("click", async (e) => {
            const btn = e.currentTarget;
            const texto = obterTextoCitacao();
            try {
                await navigator.clipboard.writeText(texto);
                btn.textContent = "COPIADO";
                setTimeout(() => {
                    btn.textContent = "COPIAR CITAÇÃO";
                }, 1800);
            } catch (_) {
                // Ignora caso o navegador bloqueie o clipboard
            }
        });

        return toast;
    }

    function mostrarToastCitacao() {
        const toast = garantirToastExiste();
        const quoteEl = document.getElementById("citationToastText");
        if (quoteEl) {
            quoteEl.textContent = obterTextoCitacao();
        }
        toast.classList.add("show");
    }

    window.territoriumObterTextoCitacao = obterTextoCitacao;
    window.territoriumMostrarToastCitacao = mostrarToastCitacao;

    document.addEventListener("click", (event) => {
        const trigger = event.target.closest("[data-open-citation-toast]");
        if (!trigger) return;
        event.preventDefault();
        mostrarToastCitacao();
    });
})();