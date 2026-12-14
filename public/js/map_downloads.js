function obterListaForaisAtual() {
    if (typeof window.territoriumGetForaisFiltrados === "function") {
        return window.territoriumGetForaisFiltrados() || [];
    }
    return [];
}

function obterLegendaCoresAtual() {
    if (typeof window.territoriumGetLegendaCores === "function") {
        return window.territoriumGetLegendaCores() || { titulo: "", itens: [] };
    }
    return { titulo: "", itens: [] };
}

function obterCorMarcadorParaExportacao(item) {
    const legenda = obterLegendaCoresAtual();
    if (!legenda || !Array.isArray(legenda.itens) || legenda.itens.length === 0) {
        return "#8B2628";
    }

    const valorBruto = String(item.issuer_type || "").trim();
    const norm = s => String(s || "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
    const nVal = norm(valorBruto);

    const encontrado = legenda.itens.find(it => {
        const nIt = norm(it.label);
        if (nIt.includes("conde") && (nVal.includes("conde") || nVal.includes("portucale"))) return true;
        if (nIt.includes("rei") && (nVal.includes("rei") || nVal.includes("coroa") || nVal.includes("monarc"))) return true;
        if (nIt.includes("ordem") && (nVal.includes("ordem") || nVal.includes("militar") || nVal.includes("templ") || nVal.includes("hospital") || nVal.includes("santiago") || nVal.includes("avis") || nVal.includes("cristo"))) return true;
        if (nIt.includes("clero") && (nVal.includes("clero") || nVal.includes("bispo") || nVal.includes("igreja") || nVal.includes("mosteiro") || nVal.includes("se") || nVal.includes("cabido"))) return true;
        if (nIt.includes("nobrez") && (nVal.includes("nobrez") || nVal.includes("senhor") || nVal.includes("fidalgo") || nVal.includes("duque") || nVal.includes("marques"))) return true;
        return nIt === nVal;
    });

    return encontrado ? encontrado.cor : "#E65100";
}

function obterMapaAtual() {
    return window.territoriumMap || (typeof map !== "undefined" ? map : null);
}

function obterFiltrosUtilizadosTexto() {
    const foraisSel = [...document.querySelectorAll('input[name="optNomeForal"]:checked')].map(el => el.value);
    if (foraisSel.length > 0) {
        return `Forais: ${foraisSel.join(", ")}`;
    }

    const partes = [];

    const tiposOutorgante = [...document.querySelectorAll('input[name="tipoOutorgante"]:checked')].map(el => el.value);
    const nomesOutorgante = [...document.querySelectorAll('input[name="optOutorganteNome"]:checked')].map(el => el.value);
    const outorgantes = tiposOutorgante.length > 0 ? tiposOutorgante : nomesOutorgante;
    if (outorgantes.length > 0) {
        partes.push(`Outorgantes: ${outorgantes.join(", ")}`);
    }

    const distritos = [...document.querySelectorAll('input[name="distritoAtual"]:checked')].map(el => el.value);
    if (distritos.length > 0) {
        partes.push(`Distritos: ${distritos.join(", ")}`);
    }

    const municipios = [...document.querySelectorAll('input[name="optMunicipio"]:checked')].map(el => el.value);
    if (municipios.length > 0) {
        partes.push(`Concelhos: ${municipios.join(", ")}`);
    }

    const anoIni = (document.getElementById("anoInicial")?.value || "").trim();
    const anoFim = (document.getElementById("anoFinal")?.value || "").trim();
    if (anoIni || anoFim) {
        if (anoIni && anoFim) {
            partes.push(`Período: ${anoIni}–${anoFim}`);
        } else if (anoIni) {
            partes.push(`Período: a partir de ${anoIni}`);
        } else {
            partes.push(`Período: até ${anoFim}`);
        }
    }

    const palavras = (document.getElementById("filtroPalavras")?.value || "").trim();
    if (palavras) {
        partes.push(`Pesquisa: ${palavras}`);
    }

    return partes.length > 0 ? partes.join(" | ") : "Todos os registos (sem filtros aplicados)";
}

function obterFiltrosEstruturados(formato) {
    const dados = {};

    if (formato) {
        dados.formato = formato;
    }

    const foraisSel = [...document.querySelectorAll('input[name="optNomeForal"]:checked')].map(el => el.value);
    if (foraisSel.length > 0) {
        dados.forais = foraisSel;
        return dados;
    }

    const tiposOutorgante = [...document.querySelectorAll('input[name="tipoOutorgante"]:checked')].map(el => el.value);
    const nomesOutorgante = [...document.querySelectorAll('input[name="optOutorganteNome"]:checked')].map(el => el.value);
    const outorgantes = tiposOutorgante.length > 0 ? tiposOutorgante : nomesOutorgante;
    if (outorgantes.length > 0) {
        dados.outorgantes = outorgantes;
    }

    const distritos = [...document.querySelectorAll('input[name="distritoAtual"]:checked')].map(el => el.value);
    if (distritos.length > 0) {
        dados.distritos = distritos;
    }

    const municipios = [...document.querySelectorAll('input[name="optMunicipio"]:checked')].map(el => el.value);
    if (municipios.length > 0) {
        dados.concelhos = municipios;
    }

    const anoIni = (document.getElementById("anoInicial")?.value || "").trim();
    const anoFim = (document.getElementById("anoFinal")?.value || "").trim();
    if (anoIni || anoFim) {
        if (anoIni && anoFim) {
            dados.periodo = `${anoIni}–${anoFim}`;
        } else if (anoIni) {
            dados.periodo = `a partir de ${anoIni}`;
        } else {
            dados.periodo = `até ${anoFim}`;
        }
    }

    const palavras = (document.getElementById("filtroPalavras")?.value || "").trim();
    if (palavras) {
        dados.pesquisa = palavras;
    }

    return dados;
}

function dispararDownloadBlob(blob, nomeFicheiro) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url;
    a.download = nomeFicheiro;
    a.style.display = "none";
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(() => URL.revokeObjectURL(url), 4000);
}

async function registarDownloadNoServidor(resourceType, formato) {
    const url = window.MAP_CONFIG?.urls?.registarDownload || "/downloads";
    const csrfToken = window.MAP_CONFIG?.csrfToken
        || document.querySelector('meta[name="csrf-token"]')?.getAttribute("content")
        || "";

    try {
        const resp = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            credentials: "same-origin",
            body: JSON.stringify({
                resource_type: resourceType,
                search_filters: obterFiltrosEstruturados(formato)
            })
        });

        if (!resp.ok) {
            console.error("Falha ao registar download:", resp.status, await resp.text());
        }
    } catch (err) {
        console.error("Erro de rede ao registar download no histórico:", err);
    }
}

function quebrarTextoEmLinhas(ctx, texto, larguraMax) {
    const palavras = String(texto || "").split(/\s+/).filter(Boolean);
    if (palavras.length === 0) return [""];

    const linhas = [];
    let linhaAtual = palavras[0];

    for (let i = 1; i < palavras.length; i++) {
        const candidata = `${linhaAtual} ${palavras[i]}`;
        if (ctx.measureText(candidata).width <= larguraMax) {
            linhaAtual = candidata;
        } else {
            linhas.push(linhaAtual);
            linhaAtual = palavras[i];
        }
    }
    linhas.push(linhaAtual);
    return linhas;
}

function desenharSetaNorte(ctx, x, y, tamanho = 36) {
    ctx.save();
    ctx.translate(x, y);

    ctx.fillStyle = "rgba(255, 255, 255, 0.94)";
    ctx.strokeStyle = "#2B2523";
    ctx.lineWidth = 1.5;
    const w = tamanho;
    const h = tamanho * 1.25;
    ctx.beginPath();
    ctx.roundRect(-w / 2, -h / 2, w, h, 6);
    ctx.fill();
    ctx.stroke();

    ctx.fillStyle = "#2B2523";
    ctx.font = `700 ${Math.round(tamanho * 0.34)}px Inter, sans-serif`;
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText("N", 0, -h * 0.24);

    ctx.beginPath();
    ctx.moveTo(0, -h * 0.04);
    ctx.lineTo(w * 0.26, h * 0.34);
    ctx.lineTo(0, h * 0.18);
    ctx.lineTo(-w * 0.26, h * 0.34);
    ctx.closePath();
    ctx.fill();

    ctx.restore();
}

function desenharEscalaGrafica(ctx, x, y, larguraMaxPx = 140) {
    ctx.save();
    ctx.translate(x, y);

    const scaleEl = document.querySelector(".maplibregl-ctrl-scale");
    const labelScale = scaleEl && scaleEl.textContent.trim() ? scaleEl.textContent.trim() : "Escala gráfica";

    ctx.fillStyle = "rgba(255, 255, 255, 0.94)";
    ctx.strokeStyle = "#2B2523";
    ctx.lineWidth = 1.5;

    const boxW = larguraMaxPx + 24;
    const boxH = 34;
    ctx.beginPath();
    ctx.roundRect(0, -boxH, boxW, boxH, 6);
    ctx.fill();
    ctx.stroke();

    const barX = 12;
    const barY = -12;
    const barW = larguraMaxPx;
    ctx.beginPath();
    ctx.moveTo(barX, barY - 6);
    ctx.lineTo(barX, barY);
    ctx.lineTo(barX + barW, barY);
    ctx.lineTo(barX + barW, barY - 6);
    ctx.stroke();

    ctx.beginPath();
    ctx.moveTo(barX + barW / 2, barY - 4);
    ctx.lineTo(barX + barW / 2, barY);
    ctx.stroke();

    ctx.fillStyle = "#2B2523";
    ctx.font = "600 11px Inter, sans-serif";
    ctx.textAlign = "left";
    ctx.textBaseline = "bottom";
    ctx.fillText(labelScale, barX, barY - 8);

    ctx.restore();
}

function desenharListaEsquerda(ctx, x, y, largura, altura, mostrarNumero, itens) {
    ctx.save();

    ctx.fillStyle = "#FAF7F2";
    ctx.strokeStyle = "#E5DEC9";
    ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.roundRect(x, y, largura, altura, 10);
    ctx.fill();
    ctx.stroke();

    let cursorY = y + 14;
    const legendaCores = obterLegendaCoresAtual();

    if (legendaCores && Array.isArray(legendaCores.itens) && legendaCores.itens.length > 0) {
        ctx.fillStyle = "#2A5A68";
        ctx.font = "700 10.5px Cinzel, serif";
        ctx.textAlign = "left";
        ctx.textBaseline = "top";
        ctx.fillText(legendaCores.titulo, x + 14, cursorY);
        cursorY += 18;

        legendaCores.itens.forEach((it) => {
            ctx.fillStyle = it.cor;
            ctx.beginPath();
            ctx.arc(x + 19, cursorY + 6, 4.5, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = "#2B2523";
            ctx.font = "500 11px Inter, sans-serif";
            ctx.textAlign = "left";
            ctx.textBaseline = "middle";
            ctx.fillText(it.label, x + 30, cursorY + 6);
            cursorY += 16;
        });

        cursorY += 4;
        ctx.strokeStyle = "#E5DEC9";
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(x + 14, cursorY);
        ctx.lineTo(x + largura - 14, cursorY);
        ctx.stroke();
        cursorY += 10;
    }

    ctx.fillStyle = "#8B2628";
    ctx.font = "700 13px Cinzel, serif";
    ctx.textAlign = "left";
    ctx.textBaseline = "top";
    ctx.fillText("LISTA DE FORAIS", x + 14, cursorY);

    ctx.fillStyle = "#2A5A68";
    ctx.font = "700 11px Inter, sans-serif";
    ctx.fillText(`${itens.length} ocorrências`, x + 14, cursorY + 18);

    ctx.strokeStyle = "#E5DEC9";
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(x + 14, cursorY + 36);
    ctx.lineTo(x + largura - 14, cursorY + 36);
    ctx.stroke();

    const listaTop = cursorY + 44;
    const linhaAltura = 20;
    const maxLinhas = Math.max(1, Math.floor((y + altura - listaTop - 10) / linhaAltura));

    ctx.textBaseline = "middle";

    const itensVisiveis = itens.slice(0, maxLinhas);
    itensVisiveis.forEach((item, idx) => {
        const cy = listaTop + idx * linhaAltura + linhaAltura / 2;
        const titulo = item.title || item.locality || "Foral";
        const ano = item.year ? ` (${item.year})` : "";
        const prefixo = mostrarNumero ? `${idx + 1}. ` : "• ";

        ctx.fillStyle = obterCorMarcadorParaExportacao(item);
        ctx.font = "700 11.5px Inter, sans-serif";
        ctx.fillText(prefixo, x + 14, cy);

        const prefixoW = ctx.measureText(prefixo).width;
        ctx.fillStyle = "#2B2523";
        ctx.font = "400 11.5px Inter, sans-serif";

        let textoItem = `${titulo}${ano}`;
        const maxTextoW = largura - 28 - prefixoW;
        while (textoItem.length > 3 && ctx.measureText(textoItem).width > maxTextoW) {
            textoItem = textoItem.slice(0, -4) + "...";
        }
        ctx.fillText(textoItem, x + 14 + prefixoW, cy);
    });

    if (itens.length > maxLinhas) {
        const extraY = listaTop + maxLinhas * linhaAltura + 6;
        ctx.fillStyle = "#6B7280";
        ctx.font = "italic 11px Inter, sans-serif";
        ctx.fillText(`+ ${itens.length - maxLinhas} ocorrências adicionais`, x + 14, extraY);
    }

    ctx.restore();
}

function calcularAlturaBarraRecorte(ctx, larguraTotal, esquerdaW) {
    const filtrosTexto = `Filtros utilizados: ${obterFiltrosUtilizadosTexto()}`;
    const direitaW = Math.max(180, larguraTotal - esquerdaW - 44);
    ctx.save();
    ctx.font = "500 11px Inter, sans-serif";
    const linhas = quebrarTextoEmLinhas(ctx, filtrosTexto, direitaW);
    ctx.restore();
    return Math.max(52, 22 + linhas.length * 15);
}

function desenharBarraRecorte(ctx, x, y, largura, altura) {
    ctx.save();

    ctx.fillStyle = "#F9F6F0";
    ctx.fillRect(x, y, largura, altura);

    ctx.strokeStyle = "#8B2628";
    ctx.lineWidth = 1.2;
    ctx.setLineDash([6, 4]);
    ctx.beginPath();
    ctx.moveTo(x, y);
    ctx.lineTo(x + largura, y);
    ctx.stroke();
    ctx.setLineDash([]);

    const anoAtual = new Date().getFullYear();
    const logoImg = document.querySelector(".map-brand-logo, header img, nav img, .navbar-brand img, .logo img");
    let esqX = x + 16;

    if (logoImg && logoImg.complete && logoImg.naturalWidth > 0) {
        const maxLogoH = 26;
        const logoW = (logoImg.naturalWidth / logoImg.naturalHeight) * maxLogoH;
        const logoY = y + (altura - maxLogoH) / 2;
        try {
            ctx.drawImage(logoImg, esqX, logoY, logoW, maxLogoH);
            esqX += logoW + 8;
        } catch (_) {
            // Ignora caso o logo não esteja acessível
        }
    }

    ctx.fillStyle = "#8B2628";
    ctx.font = "700 12.5px Cinzel, serif";
    ctx.textAlign = "left";
    ctx.textBaseline = "middle";
    const marcaTexto = `TERRITORIUM © ${anoAtual}`;
    ctx.fillText(marcaTexto, esqX, y + altura / 2);

    const marcaW = esqX - x + ctx.measureText(marcaTexto).width + 20;
    const filtrosTexto = `Filtros utilizados: ${obterFiltrosUtilizadosTexto()}`;
    const dirX = x + marcaW;
    const dirW = Math.max(160, x + largura - 16 - dirX);

    ctx.fillStyle = "#2B2523";
    ctx.font = "500 11px Inter, sans-serif";
    ctx.textAlign = "left";
    ctx.textBaseline = "top";

    const linhas = quebrarTextoEmLinhas(ctx, filtrosTexto, dirW);
    const linhaH = 15;
    const blocoH = linhas.length * linhaH;
    const inicioY = y + Math.max(8, (altura - blocoH) / 2);

    linhas.forEach((linha, idx) => {
        ctx.fillText(linha, dirX, inicioY + idx * linhaH);
    });

    ctx.restore();
}

function gerarCanvasPrancha(pretoEBranco = false, escalaDpi = 2) {
    const mapaInstancia = obterMapaAtual();
    if (!mapaInstancia) return null;

    const srcCanvas = mapaInstancia.getCanvas();
    const mapW = srcCanvas.width;
    const mapH = srcCanvas.height;

    const listaW = Math.max(220, Math.round(mapW * 0.42));
    const gutter = 16;
    const padding = 18;
    const corpoW = listaW + gutter + mapW;
    const corpoH = mapH;

    const medidaCanvas = document.createElement("canvas");
    const medidaCtx = medidaCanvas.getContext("2d");
    const barraRecorteH = calcularAlturaBarraRecorte(medidaCtx, corpoW, 210);

    const totalW = padding * 2 + corpoW;
    const totalH = padding * 2 + corpoH + gutter + barraRecorteH;

    const outCanvas = document.createElement("canvas");
    outCanvas.width = totalW * escalaDpi;
    outCanvas.height = totalH * escalaDpi;

    const ctx = outCanvas.getContext("2d");
    ctx.scale(escalaDpi, escalaDpi);
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = "high";

    ctx.fillStyle = "#FFFFFF";
    ctx.fillRect(0, 0, totalW, totalH);

    const corpoY = padding;
    const listaX = padding;
    const mapX = padding + listaW + gutter;

    const mostrarNumero = Boolean(document.getElementById("numerarPontos")?.checked);
    const itens = obterListaForaisAtual();

    desenharListaEsquerda(ctx, listaX, corpoY, listaW, corpoH, mostrarNumero, itens);

    ctx.save();
    ctx.beginPath();
    ctx.roundRect(mapX, corpoY, mapW, mapH, 10);
    ctx.clip();

    if (pretoEBranco) {
        ctx.filter = "grayscale(100%) contrast(118%)";
    }
    ctx.drawImage(srcCanvas, mapX, corpoY, mapW, mapH);
    ctx.filter = "none";
    ctx.restore();

    ctx.strokeStyle = "#E5DEC9";
    ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.roundRect(mapX, corpoY, mapW, mapH, 10);
    ctx.stroke();

    desenharSetaNorte(ctx, mapX + mapW - 34, corpoY + 38, 36);
    desenharEscalaGrafica(ctx, mapX + 14, corpoY + mapH - 14, 140);

    const barraY = padding + corpoH + gutter;
    desenharBarraRecorte(ctx, padding, barraY, corpoW, barraRecorteH);

    return { outCanvas, totalW, totalH };
}

function exportarPranchaMapa(pretoEBranco = false, escalaDpi = 2, formato = "png") {
    const resultado = gerarCanvasPrancha(pretoEBranco, escalaDpi);
    if (!resultado) return false;

    const { outCanvas, totalW, totalH } = resultado;
    const sufixo = pretoEBranco ? "pb" : "cores";

    if (formato === "png") {
        outCanvas.toBlob((blob) => {
            if (!blob) return;
            dispararDownloadBlob(blob, `mapa_forais_${sufixo}.png`);
        }, "image/png");
        return true;
    }

    const dataUrl = outCanvas.toDataURL("image/png", 1.0);
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${totalW}" height="${totalH}" viewBox="0 0 ${totalW} ${totalH}"><image href="${dataUrl}" x="0" y="0" width="${totalW}" height="${totalH}"/></svg>`;
    const blob = new Blob([svg], { type: "image/svg+xml;charset=utf-8;" });
    dispararDownloadBlob(blob, "mapa_forais.svg");
    return true;
}

function obterLinhasTabela() {
    const itens = obterListaForaisAtual();

    const mapaColunas = [
        { pt: "nº",                 val: (item, i) => i + 1 },
        { pt: "fonte publicada",    val: item => item.source ?? "" },
        { pt: "volume",             val: item => item.volume ?? "" },
        { pt: "nº de documento",    val: item => item.item ?? "" },
        { pt: "página inicial",     val: item => item.page ?? "" },
        { pt: "p. inicial",         val: item => item.ini_page ?? item["p. inicial"] ?? "" },
        { pt: "p. final",           val: item => item.end_page ?? item["p. final"] ?? "" },
        { pt: "título",             val: item => item.title ?? "" },
        { pt: "data",               val: item => item.date ?? "" },
        { pt: "ano",                val: item => item.year ?? "" },
        { pt: "família de forais",  val: item => item.diploma_family ?? "" },
        { pt: "localidade",         val: item => item.locality ?? "" },
        { pt: "concelho atual",     val: item => item.current_municipality ?? "" },
        { pt: "distrito atual",     val: item => item.current_district ?? "" },
        { pt: "latitude",           val: item => item.lat ?? item.latitude ?? "" },
        { pt: "longitude",          val: item => item.lon ?? item.longitude ?? "" },
        { pt: "outorgante",         val: item => item.issuer ?? "" },
        { pt: "tipologia",          val: item => item.issuer_type ?? item.type ?? "" },
        { pt: "fonte manuscrita",   val: item => item.handwritten_source ?? "" },
        { pt: "observações",        val: item => item.notes ?? "" },
        { pt: "sumário",            val: item => item.summary ?? "" },
        { pt: "texto original",     val: item => item.transcription ?? "" }
    ];

    const colunas = mapaColunas.map(c => c.pt);
    const linhas = itens.map((item, i) => mapaColunas.map(c => c.val(item, i)));

    return { colunas, linhas };
}

function obterTextoCitacao() {
    const hoje = new Date();
    const dia = String(hoje.getDate()).padStart(2, "0");
    const mes = String(hoje.getMonth() + 1).padStart(2, "0");
    const ano = hoje.getFullYear();
    const urlBase = window.location.origin;

    return `GABRIEL, Daniela; PIRES, Rodrigo; DIAS, Rafael; MEDEIROS, Nádia; VIANA, Mário. Territorium: Plataforma e Gerador de Mapas Históricos de Forais. Disponível em: ${urlBase}. Acesso em: ${dia}/${mes}/${ano}.`;
}

function mostrarToastCitacao() {
    let toast = document.getElementById("citationToast");

    if (!toast) {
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
    }

    const quoteEl = document.getElementById("citationToastText");
    if (quoteEl) {
        quoteEl.textContent = obterTextoCitacao();
    }

    toast.classList.add("show");
}

document.getElementById("btnExportPngColor")?.addEventListener("click", () => {
    if (exportarPranchaMapa(false, 2, "png")) {
        registarDownloadNoServidor("image_hd", "PNG (Cores)");
    }
    mostrarToastCitacao();
});

document.getElementById("btnExportPngBw")?.addEventListener("click", () => {
    if (exportarPranchaMapa(true, 2, "png")) {
        registarDownloadNoServidor("image_hd", "PNG (Preto e Branco)");
    }
    mostrarToastCitacao();
});

document.getElementById("btnExportSvg")?.addEventListener("click", () => {
    if (exportarPranchaMapa(false, 2, "svg")) {
        registarDownloadNoServidor("image_hd", "SVG");
    }
    mostrarToastCitacao();
});

document.getElementById("btnExportCsv")?.addEventListener("click", () => {
    const { colunas, linhas } = obterLinhasTabela();
    const csvLinhas = [
        colunas.join(";"),
        ...linhas.map(row => row.map(v => `"${String(v).replace(/"/g, '""')}"`).join(";"))
    ];
    const blob = new Blob(["\uFEFF" + csvLinhas.join("\n")], { type: "text/csv;charset=utf-8;" });
    dispararDownloadBlob(blob, "forais_filtrados.csv");
    registarDownloadNoServidor("dataset_csv", "CSV");
    mostrarToastCitacao();
});

document.getElementById("btnExportXls")?.addEventListener("click", () => {
    const { colunas, linhas } = obterLinhasTabela();
    const esc = v => String(v)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");

    const thead = `<tr>${colunas.map(c => `<th>${esc(c)}</th>`).join("")}</tr>`;
    const tbody = linhas.map(row => `<tr>${row.map(v => `<td>${esc(v)}</td>`).join("")}</tr>`).join("");
    const html = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
        <head><meta charset="utf-8"></head>
        <body><table><thead>${thead}</thead><tbody>${tbody}</tbody></table></body>
        </html>
    `;
    const blob = new Blob(["\uFEFF" + html], { type: "application/vnd.ms-excel;charset=utf-8;" });
    dispararDownloadBlob(blob, "forais_filtrados.xls");
    registarDownloadNoServidor("dataset_csv", "XLS");
    mostrarToastCitacao();
});
