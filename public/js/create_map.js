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

const TONS_CINZENTO_OUTORGANTE = {
    "Reis de Portugal": "#1F1F1F",
    "Clero": "#4D4D4D",
    "Ordens Militares": "#7A7A7A",
    "Nobreza": "#A6A6A6",
    "Condes de Portucale": "#D4D4D4",
    "Outro": "#636363"
};

const FORMAS_OUTORGANTE_BW = {
    "Reis de Portugal": "circle",
    "Clero": "square",
    "Ordens Militares": "diamond",
    "Nobreza": "triangle",
    "Condes de Portucale": "cross",
    "Outro": "star"
};

function normalizarTipoOutorganteParaExportacao(valor) {
    const norm = s => String(s || "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
    const nVal = norm(valor);
    if (!nVal) return "";
    if (nVal.includes("conde") || nVal.includes("portucale")) return "Condes de Portucale";
    if (nVal.includes("rei") || nVal.includes("coroa") || nVal.includes("monarc")) return "Reis de Portugal";
    if (nVal.includes("ordem") || nVal.includes("militar") || nVal.includes("templ") || nVal.includes("hospital") || nVal.includes("santiago") || nVal.includes("avis") || nVal.includes("cristo")) return "Ordens Militares";
    if (nVal.includes("clero") || nVal.includes("bispo") || nVal.includes("igreja") || nVal.includes("mosteiro") || nVal.includes("se") || nVal.includes("cabido")) return "Clero";
    if (nVal.includes("nobrez") || nVal.includes("senhor") || nVal.includes("fidalgo") || nVal.includes("duque") || nVal.includes("marques")) return "Nobreza";
    return String(valor || "").trim();
}

function obterTipoPrincipalItemBw(item) {
    const tiposSel = [...document.querySelectorAll('input[name="tipoOutorgante"]:checked')].map(el => el.value);

    let issuersArr = item.issuers;
    if (typeof issuersArr === "string" && issuersArr.trim()) {
        try {
            issuersArr = JSON.parse(issuersArr);
        } catch {
            issuersArr = [];
        }
    }

    if (Array.isArray(issuersArr) && issuersArr.length > 0) {
        const tiposItem = issuersArr
            .map(em => normalizarTipoOutorganteParaExportacao(em && em.type))
            .filter(Boolean);
        const matching = tiposSel.length > 0 ? tiposItem.find(t => tiposSel.includes(t)) : null;
        return matching || tiposItem[0] || item.issuer_type || "Outro";
    }

    if (Array.isArray(item.issuer_types) && item.issuer_types.length > 0) {
        const tiposItem = item.issuer_types
            .map(t => normalizarTipoOutorganteParaExportacao(t))
            .filter(Boolean);
        const matching = tiposSel.length > 0 ? tiposItem.find(t => tiposSel.includes(t)) : null;
        return matching || tiposItem[0] || item.issuer_type || "Outro";
    }

    return item.issuer_type || "Outro";
}

function obterTonCinzentoPorTipo(tipo) {
    const canon = normalizarTipoOutorganteParaExportacao(tipo);
    return TONS_CINZENTO_OUTORGANTE[canon] || TONS_CINZENTO_OUTORGANTE["Outro"];
}

function obterFormaPorTipoBw(tipo) {
    const canon = normalizarTipoOutorganteParaExportacao(tipo);
    return FORMAS_OUTORGANTE_BW[canon] || "star";
}

function desenharFormaSimbolo(ctx, forma, cx, cy, raio, preenchimento, contorno = "#2B2523") {
    ctx.save();
    ctx.fillStyle = preenchimento;
    ctx.strokeStyle = contorno;
    ctx.lineWidth = 1.1;

    ctx.beginPath();
    if (forma === "square") {
        ctx.rect(cx - raio, cy - raio, raio * 2, raio * 2);
    } else if (forma === "diamond") {
        ctx.moveTo(cx, cy - raio * 1.2);
        ctx.lineTo(cx + raio * 1.15, cy);
        ctx.lineTo(cx, cy + raio * 1.2);
        ctx.lineTo(cx - raio * 1.15, cy);
        ctx.closePath();
    } else if (forma === "triangle") {
        ctx.moveTo(cx, cy - raio * 1.15);
        ctx.lineTo(cx + raio * 1.1, cy + raio * 0.95);
        ctx.lineTo(cx - raio * 1.1, cy + raio * 0.95);
        ctx.closePath();
    } else if (forma === "cross") {
        const b = raio * 0.42;
        const l = raio * 1.1;
        ctx.moveTo(cx - b, cy - l);
        ctx.lineTo(cx + b, cy - l);
        ctx.lineTo(cx + b, cy - b);
        ctx.lineTo(cx + l, cy - b);
        ctx.lineTo(cx + l, cy + b);
        ctx.lineTo(cx + b, cy + b);
        ctx.lineTo(cx + b, cy + l);
        ctx.lineTo(cx - b, cy + l);
        ctx.lineTo(cx - b, cy + b);
        ctx.lineTo(cx - l, cy + b);
        ctx.lineTo(cx - l, cy - b);
        ctx.lineTo(cx - b, cy - b);
        ctx.closePath();
    } else if (forma === "star") {
        const pontas = 5;
        const rExt = raio * 1.2;
        const rInt = raio * 0.52;
        for (let i = 0; i < pontas * 2; i++) {
            const r = i % 2 === 0 ? rExt : rInt;
            const ang = (i * Math.PI) / pontas - Math.PI / 2;
            const px = cx + Math.cos(ang) * r;
            const py = cy + Math.sin(ang) * r;
            if (i === 0) ctx.moveTo(px, py);
            else ctx.lineTo(px, py);
        }
        ctx.closePath();
    } else {
        ctx.arc(cx, cy, raio, 0, Math.PI * 2);
    }

    ctx.fill();
    ctx.stroke();
    ctx.restore();
}

function obterCorMarcadorParaExportacao(item, pretoEBranco = false) {
    if (pretoEBranco) {
        return obterTonCinzentoPorTipo(obterTipoPrincipalItemBw(item));
    }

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
    const incluirEspanha = Boolean(document.getElementById("incluirEspanha")?.checked);
    if (distritos.length > 0 && incluirEspanha) {
        partes.push(`Distritos: ${distritos.join(", ")} + Espanha`);
    } else if (distritos.length > 0) {
        partes.push(`Distritos: ${distritos.join(", ")}`);
    } else if (incluirEspanha) {
        partes.push("Inclui distritos em Espanha");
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

    const incluirEspanha = Boolean(document.getElementById("incluirEspanha")?.checked);
    if (incluirEspanha) {
        dados.incluir_espanha = true;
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

function desenharListaEsquerda(ctx, x, y, largura, altura, mostrarNumero, itens, pretoEBranco = false) {
    ctx.save();

    ctx.fillStyle = pretoEBranco ? "#F7F7F7" : "#FAF7F2";
    ctx.strokeStyle = pretoEBranco ? "#CCCCCC" : "#E5DEC9";
    ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.roundRect(x, y, largura, altura, 10);
    ctx.fill();
    ctx.stroke();

    let cursorY = y + 14;
    const legendaCores = obterLegendaCoresAtual();

    if (legendaCores && Array.isArray(legendaCores.itens) && legendaCores.itens.length > 0) {
        const tituloLegenda = String(legendaCores.titulo || "").replace("LEGENDA DE CORES", "LEGENDA");

        ctx.fillStyle = pretoEBranco ? "#333333" : "#2A5A68";
        ctx.font = "700 11.5px Cinzel, serif";
        ctx.textAlign = "left";
        ctx.textBaseline = "top";
        const linhasTitulo = quebrarTextoEmLinhas(ctx, tituloLegenda, largura - 28);
        linhasTitulo.forEach((linha, idx) => {
            ctx.fillText(linha, x + 14, cursorY + idx * 15);
        });
        cursorY += linhasTitulo.length * 15 + 5;

        legendaCores.itens.forEach((it) => {
            if (pretoEBranco) {
                const forma = obterFormaPorTipoBw(it.label);
                const tonCinzento = obterTonCinzentoPorTipo(it.label);
                desenharFormaSimbolo(ctx, forma, x + 19, cursorY + 7, 5, tonCinzento);
            } else {
                ctx.fillStyle = it.cor;
                ctx.beginPath();
                ctx.arc(x + 19, cursorY + 7, 5, 0, Math.PI * 2);
                ctx.fill();
            }

            ctx.fillStyle = "#2B2523";
            ctx.font = "500 13px Inter, sans-serif";
            ctx.textAlign = "left";
            ctx.textBaseline = "middle";
            ctx.fillText(it.label, x + 31, cursorY + 7);
            cursorY += 18;
        });

        cursorY += 4;
        ctx.strokeStyle = pretoEBranco ? "#D4D4D4" : "#E5DEC9";
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(x + 14, cursorY);
        ctx.lineTo(x + largura - 14, cursorY);
        ctx.stroke();
        cursorY += 10;
    }

    ctx.fillStyle = pretoEBranco ? "#1A1A1A" : "#8B2628";
    ctx.font = "700 16px Cinzel, serif";
    ctx.textAlign = "left";
    ctx.textBaseline = "top";
    ctx.fillText("LISTA DE FORAIS", x + 14, cursorY);

    ctx.fillStyle = pretoEBranco ? "#444444" : "#2A5A68";
    ctx.font = "700 13px Inter, sans-serif";
    ctx.fillText(`${itens.length} ocorrências`, x + 14, cursorY + 21);

    ctx.strokeStyle = pretoEBranco ? "#D4D4D4" : "#E5DEC9";
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(x + 14, cursorY + 41);
    ctx.lineTo(x + largura - 14, cursorY + 41);
    ctx.stroke();

    const listaTop = cursorY + 50;
    const linhaAltura = 24;
    const maxLinhas = Math.max(1, Math.floor((y + altura - listaTop - 22) / linhaAltura));

    ctx.textBaseline = "middle";

    const itensVisiveis = itens.slice(0, maxLinhas);
    itensVisiveis.forEach((item, idx) => {
        const cy = listaTop + idx * linhaAltura + linhaAltura / 2;
        const titulo = item.title || item.locality || "Foral";
        const ano = item.year ? ` (${item.year})` : "";
        let prefixoW = 0;

        if (pretoEBranco && !mostrarNumero) {
            const tipoItem = obterTipoPrincipalItemBw(item);
            const forma = obterFormaPorTipoBw(tipoItem);
            const tonCinzento = obterTonCinzentoPorTipo(tipoItem);
            desenharFormaSimbolo(ctx, forma, x + 19, cy, 4.2, tonCinzento);
            prefixoW = 14;
        } else {
            const prefixo = mostrarNumero ? `${idx + 1}. ` : "• ";
            ctx.fillStyle = obterCorMarcadorParaExportacao(item, pretoEBranco);
            ctx.font = "700 14px Inter, sans-serif";
            ctx.fillText(prefixo, x + 14, cy);
            prefixoW = ctx.measureText(prefixo).width;
        }

        ctx.fillStyle = "#2B2523";
        ctx.font = "400 14px Inter, sans-serif";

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
        ctx.font = "italic 13px Inter, sans-serif";
        ctx.fillText(`+ ${itens.length - maxLinhas} ocorrências adicionais`, x + 14, extraY);
    }

    ctx.restore();
}

function calcularAlturaBarraRecorte(ctx, larguraTotal, esquerdaW) {
    const filtrosTexto = `Filtros utilizados: ${obterFiltrosUtilizadosTexto()}`;
    const direitaW = Math.max(180, larguraTotal - esquerdaW - 44);
    ctx.save();
    ctx.font = "500 13.5px Inter, sans-serif";
    const linhas = quebrarTextoEmLinhas(ctx, filtrosTexto, direitaW);
    ctx.restore();
    return Math.max(58, 24 + linhas.length * 18);
}

function desenharBarraRecorte(ctx, x, y, largura, altura, pretoEBranco = false) {
    ctx.save();

    ctx.fillStyle = pretoEBranco ? "#F5F5F5" : "#F9F6F0";
    ctx.fillRect(x, y, largura, altura);

    ctx.strokeStyle = pretoEBranco ? "#333333" : "#8B2628";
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
        const maxLogoH = 28;
        const logoW = (logoImg.naturalWidth / logoImg.naturalHeight) * maxLogoH;
        const logoY = y + (altura - maxLogoH) / 2;
        try {
            if (pretoEBranco) {
                ctx.filter = "grayscale(100%) contrast(118%)";
            }
            ctx.drawImage(logoImg, esqX, logoY, logoW, maxLogoH);
            ctx.filter = "none";
            esqX += logoW + 8;
        } catch (_) {
            ctx.filter = "none";
        }
    }

    ctx.fillStyle = pretoEBranco ? "#1A1A1A" : "#8B2628";
    ctx.font = "700 15px Cinzel, serif";
    ctx.textAlign = "left";
    ctx.textBaseline = "middle";
    const marcaTexto = `TERRITORIUM © ${anoAtual}`;
    ctx.fillText(marcaTexto, esqX, y + altura / 2);

    const marcaW = esqX - x + ctx.measureText(marcaTexto).width + 24;
    const filtrosTexto = `Filtros utilizados: ${obterFiltrosUtilizadosTexto()}`;
    const dirX = x + marcaW;
    const dirW = Math.max(160, x + largura - 16 - dirX);

    ctx.fillStyle = "#2B2523";
    ctx.font = "500 13.5px Inter, sans-serif";
    ctx.textAlign = "left";
    ctx.textBaseline = "top";

    const linhas = quebrarTextoEmLinhas(ctx, filtrosTexto, dirW);
    const linhaH = 18;
    const blocoH = linhas.length * linhaH;
    const inicioY = y + Math.max(8, (altura - blocoH) / 2);

    linhas.forEach((linha, idx) => {
        ctx.fillText(linha, dirX, inicioY + idx * linhaH);
    });

    ctx.restore();
}

function gerarCanvasPrancha(pretoEBranco = false, escalaDpi = 2) {
    const mapaInstancia = obterMapaAtual();
    if (!mapaInstancia) {
        console.error("Instância do mapa não encontrada para exportação.");
        return null;
    }

    const srcCanvas = mapaInstancia.getCanvas();
    const dpr = window.devicePixelRatio || 1;
    const mapW = Math.round(srcCanvas.clientWidth || (srcCanvas.width / dpr));
    const mapH = Math.round(srcCanvas.clientHeight || (srcCanvas.height / dpr));

    if (!mapW || !mapH) {
        console.error("Dimensões do mapa inválidas:", mapW, mapH);
        return null;
    }

    const listaW = Math.max(240, Math.round(mapW * 0.44));
    const gutter = 16;
    const padding = 18;
    const corpoW = listaW + gutter + mapW;
    const corpoH = mapH;

    const medidaCanvas = document.createElement("canvas");
    const medidaCtx = medidaCanvas.getContext("2d");
    const barraRecorteH = calcularAlturaBarraRecorte(medidaCtx, corpoW, 250);

    const totalW = padding * 2 + corpoW;
    const totalH = padding * 2 + corpoH + gutter + barraRecorteH;

    const escalaSegura = Math.min(escalaDpi, 4096 / Math.max(totalW, totalH));

    const outCanvas = document.createElement("canvas");
    outCanvas.width = Math.round(totalW * escalaSegura);
    outCanvas.height = Math.round(totalH * escalaSegura);

    const ctx = outCanvas.getContext("2d");
    ctx.scale(escalaSegura, escalaSegura);
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = "high";

    ctx.fillStyle = "#FFFFFF";
    ctx.fillRect(0, 0, totalW, totalH);

    const corpoY = padding;
    const listaX = padding;
    const mapX = padding + listaW + gutter;

    const mostrarNumero = Boolean(document.getElementById("numerarPontos")?.checked);
    const itens = obterListaForaisAtual();

    desenharListaEsquerda(ctx, listaX, corpoY, listaW, corpoH, mostrarNumero, itens, pretoEBranco);

    const camadaPontosExiste = Boolean(mapaInstancia.getLayer("pontos-forais"));
    if (pretoEBranco && camadaPontosExiste) {
        mapaInstancia.setLayoutProperty("pontos-forais", "visibility", "none");
        if (typeof mapaInstancia._render === "function") {
            mapaInstancia._render();
        }
    }

    ctx.save();
    ctx.beginPath();
    ctx.roundRect(mapX, corpoY, mapW, mapH, 10);
    ctx.clip();

    if (pretoEBranco) {
        ctx.filter = "grayscale(100%) contrast(118%)";
    }
    ctx.drawImage(srcCanvas, mapX, corpoY, mapW, mapH);
    ctx.filter = "none";

    if (pretoEBranco) {
        itens.forEach((item) => {
            if (item.lat == null || item.lon == null) return;
            const pt = mapaInstancia.project([Number(item.lon), Number(item.lat)]);
            const cx = mapX + pt.x;
            const cy = corpoY + pt.y;
            const tipoItem = obterTipoPrincipalItemBw(item);
            const forma = obterFormaPorTipoBw(tipoItem);
            const tonCinzento = obterTonCinzentoPorTipo(tipoItem);
            desenharFormaSimbolo(ctx, forma, cx, cy, 5.5, tonCinzento, "#FFFFFF");
        });
    }

    ctx.restore();

    if (pretoEBranco && camadaPontosExiste) {
        mapaInstancia.setLayoutProperty("pontos-forais", "visibility", "visible");
        if (typeof mapaInstancia._render === "function") {
            mapaInstancia._render();
        }
    }

    ctx.strokeStyle = pretoEBranco ? "#CCCCCC" : "#E5DEC9";
    ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.roundRect(mapX, corpoY, mapW, mapH, 10);
    ctx.stroke();

    desenharSetaNorte(ctx, mapX + mapW - 34, corpoY + 38, 36);
    desenharEscalaGrafica(ctx, mapX + 14, corpoY + mapH - 14, 140);

    const barraY = padding + corpoH + gutter;
    desenharBarraRecorte(ctx, padding, barraY, corpoW, barraRecorteH, pretoEBranco);

    return { outCanvas, totalW, totalH };
}

function exportarPranchaMapa(pretoEBranco = false, escalaDpi = 2, formato = "png") {
    try {
        const resultado = gerarCanvasPrancha(pretoEBranco, escalaDpi);
        if (!resultado) return false;

        const { outCanvas, totalW, totalH } = resultado;
        const sufixo = pretoEBranco ? "pb" : "cores";

        if (formato === "png") {
            const nomeFicheiro = `mapa_forais_${sufixo}.png`;
            if (typeof outCanvas.toBlob === "function") {
                outCanvas.toBlob((blob) => {
                    if (blob) {
                        dispararDownloadBlob(blob, nomeFicheiro);
                    } else {
                        const a = document.createElement("a");
                        a.href = outCanvas.toDataURL("image/png");
                        a.download = nomeFicheiro;
                        a.click();
                    }
                }, "image/png");
            } else {
                const a = document.createElement("a");
                a.href = outCanvas.toDataURL("image/png");
                a.download = nomeFicheiro;
                a.click();
            }
            return true;
        }

        const dataUrl = outCanvas.toDataURL("image/png", 1.0);
        const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${totalW}" height="${totalH}" viewBox="0 0 ${totalW} ${totalH}"><image href="${dataUrl}" x="0" y="0" width="${totalW}" height="${totalH}"/></svg>`;
        const blob = new Blob([svg], { type: "image/svg+xml;charset=utf-8;" });
        dispararDownloadBlob(blob, "mapa_forais.svg");
        return true;
    } catch (err) {
        console.error("Erro ao exportar prancha do mapa:", err);
        return false;
    }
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
