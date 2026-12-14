const URLS_DADOS = (window.MAP_CONFIG && window.MAP_CONFIG.urls) || {
    distritos: "/data/districts_iberia.geojson",
    municipios: "/data/municipalities_iberia.geojson",
    riosPrincipais: "/data/main_rivers_iberia.geojson",
    riosSecundarios: "/data/secondary_rivers_iberia.geojson",
    forais: "/data/forais.json"
};

const ZOOM_DETALHE = 8.5;

const TIPOS_OUTORGANTE_FIXOS = [
    "Condes de Portucale",
    "Reis de Portugal",
    "Ordens Militares",
    "Clero",
    "Nobreza"
];

const COR_PADRAO_MARCADOR = "#8B2628";

const CORES_TIPO_OUTORGANTE = {
    "Condes de Portucale": "#E09F24",
    "Reis de Portugal": "#8B2628",
    "Ordens Militares": "#0077B6",
    "Clero": "#7B2CBF",
    "Nobreza": "#2E8B57",
    "Outro": "#E65100"
};

const DISTRITOS_PT_18 = [
    "Aveiro", "Beja", "Braga", "Bragança", "Castelo Branco", "Coimbra",
    "Évora", "Faro", "Guarda", "Leiria", "Lisboa", "Portalegre",
    "Porto", "Santarém", "Setúbal", "Viana do Castelo", "Vila Real", "Viseu"
];

const CONFIG_DD = [
    {
        id: "OutorganteNome",
        ddId: "ddOutorganteNome",
        btnId: "btnDdOutorganteNome",
        txtId: "txtDdOutorganteNome",
        menuId: "menuDdOutorganteNome",
        name: "optOutorganteNome"
    },
    {
        id: "Municipio",
        ddId: "ddMunicipio",
        btnId: "btnDdMunicipio",
        txtId: "txtDdMunicipio",
        menuId: "menuDdMunicipio",
        name: "optMunicipio"
    },
    {
        id: "NomeForal",
        ddId: "ddNomeForal",
        btnId: "btnDdNomeForal",
        txtId: "txtDdNomeForal",
        menuId: "menuDdNomeForal",
        name: "optNomeForal"
    }
];

let dadosForais = [];
let foraisFiltradosAtuais = [];
let legendaCoresAtuais = { titulo: "", itens: [] };
let zoomMinimo = null;

function normalizarTexto(txt) {
    return String(txt || "")
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();
}

const DISTRITOS_PT = new Set(DISTRITOS_PT_18.map(d => normalizarTexto(d)));

function mapearTipoOutorgante(valor) {
    const n = normalizarTexto(valor);
    if (!n) return "";
    if (n.includes("conde") || n.includes("portucale")) return "Condes de Portucale";
    if (n.includes("rei") || n.includes("coroa") || n.includes("monarc")) return "Reis de Portugal";
    if (n.includes("ordem") || n.includes("militar") || n.includes("templ") || n.includes("hospital") || n.includes("santiago") || n.includes("avis") || n.includes("cristo")) return "Ordens Militares";
    if (n.includes("clero") || n.includes("bispo") || n.includes("igreja") || n.includes("mosteiro") || n.includes("se") || n.includes("cabido")) return "Clero";
    if (n.includes("nobrez") || n.includes("senhor") || n.includes("fidalgo") || n.includes("duque") || n.includes("marques")) return "Nobreza";
    return String(valor).trim();
}

function mapearDistritoAtual(valor) {
    const n = normalizarTexto(valor);
    if (!n) return "";
    return DISTRITOS_PT_18.find(d => normalizarTexto(d) === n) || "";
}

function limparNome(valor) {
    if (!valor) return "";
    let s = String(valor).trim();
    if (s.includes("/")) {
        const partes = s.split("/").map(p => p.trim()).filter(Boolean);
        s = partes[partes.length - 1];
    }
    return s;
}

function obterNomeAdmin(props, chaves) {
    if (!props) return "";
    for (const c of chaves) {
        if (props[c] != null && String(props[c]).trim() !== "" && !/^\d+(\.\d+)?$/.test(String(props[c]).trim())) {
            return String(props[c]).trim();
        }
    }
    for (const [, v] of Object.entries(props)) {
        if (v != null && typeof v === "string" && v.trim() !== "" && !/^\d+(\.\d+)?$/.test(v.trim())) {
            return v.trim();
        }
    }
    return "";
}

function obterCentroPoligono(geometry) {
    let minX = Infinity, minY = Infinity, maxX = -Infinity, maxY = -Infinity;
    function andar(coords) {
        if (typeof coords[0] === "number") {
            if (coords[0] < minX) minX = coords[0];
            if (coords[0] > maxX) maxX = coords[0];
            if (coords[1] < minY) minY = coords[1];
            if (coords[1] > maxY) maxY = coords[1];
        } else {
            coords.forEach(andar);
        }
    }
    if (geometry && geometry.coordinates) andar(geometry.coordinates);
    return [(minX + maxX) / 2, (minY + maxY) / 2];
}

function criarFonteRotulosRios(geojson, distMinGraus = 0.45) {
    const features = [];
    const usadosPorRio = new Map();

    const ROTULOS_FRONTEIRA = {
        tejo:  { coords: [-7.35, 39.68], angulo: 0 },
        douro: { coords: [-6.49, 41.34], angulo: 0 },
        minho: { coords: [-8.35, 42.02], angulo: 0 }
    };

    (geojson.features || []).forEach(f => {
        const nome = f.properties && f.properties.name;
        const geom = f.geometry;
        if (!nome || !geom) return;

        const norm = normalizarTexto(nome);
        const chaveFronteira = Object.keys(ROTULOS_FRONTEIRA).find(k => norm.includes(k));
        if (chaveFronteira) {
            if (!usadosPorRio.has(chaveFronteira)) {
                usadosPorRio.set(chaveFronteira, true);
                const cfg = ROTULOS_FRONTEIRA[chaveFronteira];
                features.push({
                    type: "Feature",
                    geometry: { type: "Point", coordinates: cfg.coords },
                    properties: { name: nome, prioridade: 0, angulo: cfg.angulo }
                });
            }
            return;
        }

        if (!usadosPorRio.has(nome)) usadosPorRio.set(nome, []);
        const usados = usadosPorRio.get(nome);

        const linhas = geom.type === "LineString" ? [geom.coordinates] :
            geom.type === "MultiLineString" ? geom.coordinates : [];

        linhas.forEach(coords => {
            if (coords.length < 2) return;
            [0.5, 0.25, 0.75].forEach(frac => {
                const idx = Math.floor(coords.length * frac);
                if (idx < 0 || idx >= coords.length) return;
                const [lng, lat] = coords[idx];
                if (usados.some(p => Math.hypot(p.lng - lng, p.lat - lat) < distMinGraus)) return;

                const i1 = Math.max(0, idx - 3);
                const i2 = Math.min(coords.length - 1, idx + 3);
                const cosLat = Math.cos((lat * Math.PI) / 180);
                const dx = (coords[i2][0] - coords[i1][0]) * cosLat;
                const dy = (coords[i2][1] - coords[i1][1]);
                let angulo = -(Math.atan2(dy, dx) * 180) / Math.PI;
                if (angulo > 90) angulo -= 180;
                if (angulo < -90) angulo += 180;

                usados.push({ lng, lat });
                const prioridade = (lng >= -9.6 && lng <= -6.18 && lat >= 36.9 && lat <= 42.2) ? 1 : 2;
                features.push({
                    type: "Feature",
                    geometry: { type: "Point", coordinates: [lng, lat] },
                    properties: { name: nome, prioridade, angulo }
                });
            });
        });
    });

    return { type: "FeatureCollection", features };
}

const estiloMapa = {
    version: 8,
    glyphs: "https://demotiles.maplibre.org/font/{fontstack}/{range}.pbf",
    sources: {
        distritos: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        labelsDistritos: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        municipios: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        labelsMunicipios: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        riosPrincipais: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        riosSecundarios: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        labelsRiosPrincipais: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        labelsRiosSecundarios: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        forais: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        guiasForais: { type: "geojson", data: { type: "FeatureCollection", features: [] } },
        rotulosForais: { type: "geojson", data: { type: "FeatureCollection", features: [] } }
    },
    layers: [
        { id: "fundo-oceano", type: "background", paint: { "background-color": "#d8e6f0" } },
        {
            id: "poligonos-distritos",
            type: "fill",
            source: "distritos",
            paint: {
                "fill-color": ["case", ["get", "ehPT"], "#ffffff", "#f4f3ef"],
                "fill-opacity": 1
            }
        },
        {
            id: "bordas-distritos",
            type: "line",
            source: "distritos",
            paint: {
                "line-color": ["case", ["get", "ehPT"], "#9aa5b1", "#c2c5aa"],
                "line-width": ["case", ["get", "ehPT"], 1.3, 0.9]
            }
        },
        {
            id: "bordas-municipios",
            type: "line",
            source: "municipios",
            minzoom: ZOOM_DETALHE,
            paint: { "line-color": "#adb5bd", "line-width": 0.75, "line-dasharray": [3, 3] }
        },
        {
            id: "linhas-rios-secundarios",
            type: "line",
            source: "riosSecundarios",
            minzoom: ZOOM_DETALHE,
            paint: { "line-color": "#74b9d8", "line-width": 1.25, "line-opacity": 0.85 }
        },
        {
            id: "nomes-rios-secundarios",
            type: "symbol",
            source: "labelsRiosSecundarios",
            minzoom: ZOOM_DETALHE,
            layout: {
                "symbol-placement": "point",
                "symbol-sort-key": ["get", "prioridade"],
                "text-field": ["get", "name"],
                "text-font": ["Open Sans Semibold"],
                "text-size": 9.5,
                "text-rotate": ["get", "angulo"],
                "text-rotation-alignment": "map",
                "text-offset": [0, -0.45],
                "text-anchor": "bottom",
                "text-padding": 35
            },
            paint: { "text-color": "#1d4ed8", "text-halo-color": "rgba(255,255,255,0.92)", "text-halo-width": 1.5 }
        },
        {
            id: "linhas-rios-principais",
            type: "line",
            source: "riosPrincipais",
            paint: {
                "line-color": "#4a8fa5",
                "line-width": ["interpolate", ["linear"], ["zoom"], 6, 1.8, 10, 3.0],
                "line-opacity": 0.9
            }
        },
        {
            id: "nomes-rios-principais",
            type: "symbol",
            source: "labelsRiosPrincipais",
            layout: {
                "symbol-placement": "point",
                "symbol-sort-key": ["get", "prioridade"],
                "text-field": ["get", "name"],
                "text-font": ["Open Sans Semibold"],
                "text-size": ["interpolate", ["linear"], ["zoom"], 6, 10, 10, 11.5],
                "text-rotate": ["get", "angulo"],
                "text-rotation-alignment": "map",
                "text-offset": [0, -0.5],
                "text-anchor": "bottom",
                "text-padding": 35
            },
            paint: { "text-color": "#1e40af", "text-halo-color": "rgba(255,255,255,0.95)", "text-halo-width": 1.8 }
        },
        {
            id: "nomes-distritos",
            type: "symbol",
            source: "labelsDistritos",
            maxzoom: 9.2,
            layout: {
                "symbol-sort-key": ["case", ["get", "ehPT"], 0, 1],
                "text-field": ["upcase", ["get", "nome"]],
                "text-font": ["Open Sans Semibold"],
                "text-size": ["case", ["get", "ehPT"], 10.5, 9],
                "text-letter-spacing": 0.06,
                "text-padding": 1,
                "text-allow-overlap": false
            },
            paint: {
                "text-color": ["case", ["get", "ehPT"], "#9aa5b1", "#8d99ae"],
                "text-halo-color": ["case", ["get", "ehPT"], "#ffffff", "#f4f3ef"],
                "text-halo-width": 1.6
            }
        },
        {
            id: "nomes-municipios",
            type: "symbol",
            source: "labelsMunicipios",
            minzoom: ZOOM_DETALHE,
            layout: {
                "text-field": ["get", "nome"],
                "text-font": ["Open Sans Semibold"],
                "text-size": 10,
                "text-padding": 4
            },
            paint: { "text-color": "#6c757d", "text-halo-color": "#ffffff", "text-halo-width": 1.5 }
        },
        {
            id: "pontos-forais",
            type: "circle",
            source: "forais",
            paint: {
                "circle-radius": ["interpolate", ["linear"], ["zoom"], 6, 4.2, 10, 6.2],
                "circle-color": ["coalesce", ["get", "corMarcador"], COR_PADRAO_MARCADOR],
                "circle-stroke-color": "#ffffff",
                "circle-stroke-width": 1.2,
                "circle-opacity": 1,
                "circle-stroke-opacity": 1
            }
        },
        {
            id: "guias-forais",
            type: "line",
            source: "guiasForais",
            paint: {
                "line-color": "#5c1618",
                "line-width": 1.8,
                "line-opacity": 0.95
            }
        },
        {
            id: "numeros-forais",
            type: "symbol",
            source: "rotulosForais",
            layout: {
                "text-field": ["to-string", ["get", "numero"]],
                "text-font": ["Open Sans Semibold"],
                "text-size": 10.5,
                "text-allow-overlap": true
            },
            paint: {
                "text-color": ["coalesce", ["get", "corMarcador"], COR_PADRAO_MARCADOR],
                "text-halo-color": "#ffffff",
                "text-halo-width": 1.8
            }
        }
    ]
};

const map = new maplibregl.Map({
    container: "map",
    style: estiloMapa,
    center: [-8.4, 39.48],
    zoom: 4.85,
    dragRotate: false,
    pitchWithRotate: false,
    touchPitch: false,
    attributionControl: false,
    preserveDrawingBuffer: true
});

window.territoriumMap = map;
window.territoriumGetForaisFiltrados = () => foraisFiltradosAtuais;
window.territoriumGetLegendaCores = () => legendaCoresAtuais;

// Impede que o zoom do navegador (Ctrl/Cmd + scroll ou pinch) dê zoom simultâneo no mapa
map.getContainer().addEventListener("wheel", (e) => {
    if (e.ctrlKey || e.metaKey) {
        e.stopImmediatePropagation();
    }
}, { capture: true, passive: true });

// Ajusta o canvas do mapa automaticamente quando o contentor muda de dimensão (ex.: zoom do browser)
if (typeof ResizeObserver !== "undefined") {
    new ResizeObserver(() => {
        map.resize();
    }).observe(map.getContainer());
}

map.addControl(new maplibregl.NavigationControl({ showCompass: false }), "top-left");
map.addControl(new maplibregl.ScaleControl({ maxWidth: 150, unit: "metric" }), "bottom-left");

map.on("zoom", () => {
    if (zoomMinimo === null) return;
    if (map.getZoom() <= zoomMinimo + 0.02) {
        map.dragPan.disable();
    } else {
        map.dragPan.enable();
    }
});

function obterConfigDd(id) {
    return CONFIG_DD.find(c => c.id === id);
}

function atualizarTextoBotaoDd(id) {
    const cfg = obterConfigDd(id);
    if (!cfg) return;
    const marcadas = [...document.querySelectorAll(`input[name="${cfg.name}"]:checked`)].map(el => el.value);
    const txtEl = document.getElementById(cfg.txtId);
    if (!txtEl) return;
    if (marcadas.length === 0) {
        txtEl.textContent = "Todos";
    } else if (marcadas.length === 1) {
        txtEl.textContent = marcadas[0];
    } else {
        txtEl.textContent = `${marcadas.length} selecionados`;
    }
}

function obterValoresDropdownCheckbox(id) {
    const cfg = obterConfigDd(id);
    if (!cfg) return [];
    return [...document.querySelectorAll(`input[name="${cfg.name}"]:checked`)].map(el => el.value);
}

function resetarDropdownParaTodos(id) {
    const cfg = obterConfigDd(id);
    if (!cfg) return;
    const menu = document.getElementById(cfg.menuId);
    if (!menu) return;
    menu.querySelectorAll(`input[name="${cfg.name}"]`).forEach(c => { c.checked = false; });
    const chkTodos = menu.querySelector(`input[data-todos-para="${cfg.name}"]`);
    if (chkTodos) chkTodos.checked = true;
    atualizarTextoBotaoDd(id);
}

function definirDropdownDesativado(id, desativado) {
    const cfg = obterConfigDd(id);
    if (!cfg) return;
    const dd = document.getElementById(cfg.ddId);
    const btn = document.getElementById(cfg.btnId);
    if (btn) btn.disabled = desativado;
    if (desativado && dd) dd.classList.remove("open");
    if (desativado) resetarDropdownParaTodos(id);
}

function obterTiposSelecionados() {
    return [...document.querySelectorAll('input[name="tipoOutorgante"]:checked')].map(el => el.value);
}

function obterDistritosSelecionados() {
    return [...document.querySelectorAll('input[name="distritoAtual"]:checked')].map(el => el.value);
}

function temFiltro1a5Ativo() {
    const tiposSel = obterTiposSelecionados().length > 0;
    const nomesSel = obterValoresDropdownCheckbox("OutorganteNome").length > 0;
    const distsSel = obterDistritosSelecionados().length > 0;
    const munsSel = obterValoresDropdownCheckbox("Municipio").length > 0;
    const anoIni = (document.getElementById("anoInicial")?.value || "").trim() !== "";
    const anoFim = (document.getElementById("anoFinal")?.value || "").trim() !== "";
    return tiposSel || nomesSel || distsSel || munsSel || anoIni || anoFim;
}

function definirBloco1a5Desativado(desativado) {
    document.querySelectorAll('input[name="tipoOutorgante"], input[name="distritoAtual"]').forEach(chk => {
        chk.disabled = desativado;
        if (desativado) chk.checked = false;
        if (chk.parentElement) chk.parentElement.style.opacity = desativado ? "0.5" : "";
    });

    const anoIniEl = document.getElementById("anoInicial");
    const anoFimEl = document.getElementById("anoFinal");
    if (anoIniEl) {
        anoIniEl.disabled = desativado;
        if (desativado) anoIniEl.value = "";
    }
    if (anoFimEl) {
        anoFimEl.disabled = desativado;
        if (desativado) anoFimEl.value = "";
    }

    if (desativado) {
        definirDropdownDesativado("OutorganteNome", true);
        definirDropdownDesativado("Municipio", true);
    }
}

function atualizarExclusividadeFiltros() {
    const foraisSel = obterValoresDropdownCheckbox("NomeForal").length > 0;

    if (foraisSel) {
        definirBloco1a5Desativado(true);
        definirDropdownDesativado("NomeForal", false);
        return;
    }

    definirBloco1a5Desativado(false);
    definirDropdownDesativado("OutorganteNome", obterTiposSelecionados().length > 0);
    definirDropdownDesativado("Municipio", obterDistritosSelecionados().length > 0);
    definirDropdownDesativado("NomeForal", temFiltro1a5Ativo());
}

function tratarMudancaFiltroDropdown(id) {
    if (id === "OutorganteNome" && obterValoresDropdownCheckbox("OutorganteNome").length > 0) {
        document.querySelectorAll('input[name="tipoOutorgante"]').forEach(c => { c.checked = false; });
    }
    if (id === "Municipio" && obterValoresDropdownCheckbox("Municipio").length > 0) {
        document.querySelectorAll('input[name="distritoAtual"]').forEach(c => { c.checked = false; });
    }
    atualizarExclusividadeFiltros();
    aplicarFiltros();
}

function preencherDropdownCheckbox(id, valores) {
    const cfg = obterConfigDd(id);
    const menu = document.getElementById(cfg.menuId);
    if (!menu) return;

    const itensHtml = valores.map(v => `
        <label class="multi-dd-item">
            <input type="checkbox" name="${cfg.name}" value="${String(v).replace(/"/g, "&quot;")}" />
            <span>${v}</span>
        </label>
    `).join("");

    menu.innerHTML = `
        <label class="multi-dd-item multi-dd-todos">
            <input type="checkbox" data-todos-para="${cfg.name}" checked />
            <span>Todos</span>
        </label>
        ${itensHtml}
    `;

    const chkTodos = menu.querySelector(`input[data-todos-para="${cfg.name}"]`);
    const chksOpcoes = [...menu.querySelectorAll(`input[name="${cfg.name}"]`)];

    chkTodos.addEventListener("change", () => {
        if (chkTodos.checked) {
            chksOpcoes.forEach(c => { c.checked = false; });
        } else if (!chksOpcoes.some(c => c.checked)) {
            chkTodos.checked = true;
        }
        atualizarTextoBotaoDd(id);
        tratarMudancaFiltroDropdown(id);
    });

    chksOpcoes.forEach(chk => {
        chk.addEventListener("change", () => {
            chkTodos.checked = !chksOpcoes.some(c => c.checked);
            atualizarTextoBotaoDd(id);
            tratarMudancaFiltroDropdown(id);
        });
    });

    atualizarTextoBotaoDd(id);
}

CONFIG_DD.forEach(cfg => {
    const btn = document.getElementById(cfg.btnId);
    const dd = document.getElementById(cfg.ddId);
    if (btn && dd) {
        btn.addEventListener("click", (e) => {
            e.stopPropagation();
            if (btn.disabled) return;
            const jaAberto = dd.classList.contains("open");
            document.querySelectorAll(".multi-dd.open").forEach(el => el.classList.remove("open"));
            if (!jaAberto) dd.classList.add("open");
        });
    }
});

document.addEventListener("click", (e) => {
    if (!e.target.closest(".multi-dd")) {
        document.querySelectorAll(".multi-dd.open").forEach(el => el.classList.remove("open"));
    }
});

function popularFiltros(lista) {
    document.getElementById("listaTiposOutorgante").innerHTML = TIPOS_OUTORGANTE_FIXOS.map(t => `
        <label class="check-item">
            <input type="checkbox" name="tipoOutorgante" value="${t.replace(/"/g, "&quot;")}" />
            <span>${t}</span>
        </label>
    `).join("");

    document.getElementById("listaDistritos").innerHTML = DISTRITOS_PT_18.map(d => `
        <label class="check-item">
            <input type="checkbox" name="distritoAtual" value="${d.replace(/"/g, "&quot;")}" />
            <span>${d}</span>
        </label>
    `).join("");

    const nomes = [...new Set(lista.map(d => d.issuer).filter(Boolean))].sort();
    const muns = [...new Set(lista.map(d => d.current_municipality).filter(Boolean))].sort();
    const nomesForais = [...new Set(lista.map(d => d.title || d.locality).filter(Boolean))].sort();

    preencherDropdownCheckbox("OutorganteNome", nomes);
    preencherDropdownCheckbox("Municipio", muns);
    preencherDropdownCheckbox("NomeForal", nomesForais);

    document.querySelectorAll('input[name="tipoOutorgante"], input[name="distritoAtual"]').forEach(chk => {
        chk.addEventListener("change", () => {
            atualizarExclusividadeFiltros();
            aplicarFiltros();
        });
    });
}

function obterCorMarcadorItem(item) {
    const tipo = mapearTipoOutorgante(item.issuer_type);
    return CORES_TIPO_OUTORGANTE[tipo] || CORES_TIPO_OUTORGANTE["Outro"] || COR_PADRAO_MARCADOR;
}

function atualizarLegendaCores(tiposSel, filtrados = []) {
    const boxEl = document.getElementById("colorLegendBox");
    const titleEl = document.getElementById("colorLegendTitle");
    const listEl = document.getElementById("listaCoresLegenda");

    const tiposParaLegenda = tiposSel.length > 0 ? [...tiposSel] : [...TIPOS_OUTORGANTE_FIXOS];

    if (tiposSel.length === 0 && filtrados.some(item => !TIPOS_OUTORGANTE_FIXOS.includes(mapearTipoOutorgante(item.issuer_type)))) {
        tiposParaLegenda.push("Outro");
    }

    const titulo = "LEGENDA DE CORES — OUTORGANTE";
    const itens = tiposParaLegenda.map(t => ({
        label: t,
        cor: CORES_TIPO_OUTORGANTE[t] || COR_PADRAO_MARCADOR
    }));

    legendaCoresAtuais = { titulo, itens };

    if (!boxEl || !titleEl || !listEl) return;

    if (itens.length === 0) {
        boxEl.style.display = "none";
        listEl.innerHTML = "";
        return;
    }

    titleEl.textContent = titulo;
    listEl.innerHTML = itens.map(it => `
        <li class="color-legend-item">
            <span class="color-legend-swatch" style="background-color: ${it.cor};"></span>
            <span>${it.label}</span>
        </li>
    `).join("");
    boxEl.style.display = "block";
}

function aplicarFiltros() {
    const tiposSel = obterTiposSelecionados();
    const nomesSel = obterValoresDropdownCheckbox("OutorganteNome");
    const distsSel = obterDistritosSelecionados();
    const munsSel = obterValoresDropdownCheckbox("Municipio");
    const foraisSel = obterValoresDropdownCheckbox("NomeForal");
    const anoIni = parseInt(document.getElementById("anoInicial").value, 10);
    const anoFim = parseInt(document.getElementById("anoFinal").value, 10);
    const termos = document.getElementById("filtroPalavras").value
        .toLowerCase()
        .match(/"([^"]+)"|\S+/g)?.map(t => t.replace(/^"|"$/g, "").trim()).filter(Boolean) || [];
    const mostrarNumero = document.getElementById("numerarPontos").checked;

    const filtrados = dadosForais
        .filter(item => {
            if (item.lat == null || item.lon == null) return false;
            const nomeForalItem = item.title || item.locality || "";

            if (foraisSel.length > 0) {
                return foraisSel.includes(nomeForalItem);
            }

            const tipoItem = mapearTipoOutorgante(item.issuer_type);
            const distItem = mapearDistritoAtual(item.current_district);

            if (tiposSel.length > 0 && !tiposSel.includes(tipoItem)) return false;
            if (tiposSel.length === 0 && nomesSel.length > 0 && !nomesSel.includes(item.issuer)) return false;
            if (distsSel.length > 0 && !distsSel.includes(distItem)) return false;
            if (distsSel.length === 0 && munsSel.length > 0 && !munsSel.includes(item.current_municipality)) return false;

            if (item.year != null) {
                if (!Number.isNaN(anoIni) && item.year < anoIni) return false;
                if (!Number.isNaN(anoFim) && item.year > anoFim) return false;
            }

            if (termos.length > 0) {
                const alvo = `${item.locality || ""} ${item.title || ""} ${item.issuer || ""} ${item.current_municipality || ""}`.toLowerCase();
                if (!termos.every(p => alvo.includes(p))) return false;
            }

            return true;
        })
        .sort((a, b) => {
            const lonA = Number(a.lon);
            const lonB = Number(b.lon);
            if (lonA !== lonB) return lonA - lonB;
            return Number(b.lat) - Number(a.lat);
        });

    foraisFiltradosAtuais = filtrados;
    atualizarLegendaCores(tiposSel, filtrados);

    const featuresPontos = filtrados.map((item, idx) => ({
        type: "Feature",
        geometry: { type: "Point", coordinates: [item.lon, item.lat] },
        properties: {
            ...item,
            numero: idx + 1,
            mostrarNumero,
            emRevisao: Boolean(item.validation_flags && item.validation_flags.length > 0),
            corMarcador: obterCorMarcadorItem(item)
        }
    }));

    const gruposCoord = new Map();
    filtrados.forEach((item, idx) => {
        const chave = `${Number(item.lon).toFixed(6)},${Number(item.lat).toFixed(6)}`;
        if (!gruposCoord.has(chave)) gruposCoord.set(chave, []);
        gruposCoord.get(chave).push({ item, idx });
    });

    const featuresRotulos = [];
    const featuresGuias = [];

    if (mostrarNumero) {
        gruposCoord.forEach((grupo) => {
            const total = grupo.length;
            grupo.forEach(({ item, idx }, i) => {
                const baseCoord = [Number(item.lon), Number(item.lat)];
                const cosLat = Math.cos((baseCoord[1] * Math.PI) / 180);
                const angulo = total > 1 ? (2 * Math.PI * i) / total : -Math.PI / 4;
                const raioGraus = total > 1 ? 0.085 : 0.045;

                const rotuloCoord = [
                    baseCoord[0] + (Math.cos(angulo) * raioGraus) / Math.max(cosLat, 0.2),
                    baseCoord[1] + Math.sin(angulo) * raioGraus
                ];

                featuresGuias.push({
                    type: "Feature",
                    geometry: { type: "LineString", coordinates: [baseCoord, rotuloCoord] },
                    properties: {}
                });

                featuresRotulos.push({
                    type: "Feature",
                    geometry: { type: "Point", coordinates: rotuloCoord },
                    properties: {
                        numero: idx + 1,
                        emRevisao: Boolean(item.validation_flags && item.validation_flags.length > 0),
                        corMarcador: obterCorMarcadorItem(item)
                    }
                });
            });
        });
    }

    if (map.getSource("forais")) {
        map.getSource("forais").setData({ type: "FeatureCollection", features: featuresPontos });
    }
    if (map.getSource("guiasForais")) {
        map.getSource("guiasForais").setData({ type: "FeatureCollection", features: featuresGuias });
    }
    if (map.getSource("rotulosForais")) {
        map.getSource("rotulosForais").setData({ type: "FeatureCollection", features: featuresRotulos });
    }

    document.getElementById("contadorFiltros").textContent = `${filtrados.length} OCORRÊNCIAS ENCONTRADAS`;
    document.getElementById("contadorLegenda").textContent = "LISTA DE OCORRÊNCIAS";
    document.getElementById("listaLegenda").innerHTML = filtrados.map((item, idx) => {
        const titulo = item.title || item.locality || "Foral";
        const ano = item.year ? ` (${item.year})` : "";
        const cor = obterCorMarcadorItem(item);
        const marcador = mostrarNumero
            ? `<span class="legend-num" style="color: ${cor};">${idx + 1}.</span>`
            : `<span class="legend-bullet" style="color: ${cor};">•</span>`;
        return `<li>${marcador}<span>${titulo}${ano}</span></li>`;
    }).join("");
}

async function carregarDados() {
    const [distritos, municipios, riosPrinc, riosSec, forais] = await Promise.all([
        fetch(URLS_DADOS.distritos).then(r => r.json()),
        fetch(URLS_DADOS.municipios).then(r => r.json()),
        fetch(URLS_DADOS.riosPrincipais).then(r => r.json()),
        fetch(URLS_DADOS.riosSecundarios).then(r => r.json()),
        fetch(URLS_DADOS.forais).then(r => r.json())
    ]);

    map.resize();
    zoomMinimo = 4.85;

    const limitesRestritos = [
        [-11.8, 35.8],
        [-5.6, 43.2]
    ];

    map.setMinZoom(0);
    map.setMaxBounds(null);
    map.jumpTo({ center: [-8.4, 39.48], zoom: zoomMinimo });
    map.setMinZoom(zoomMinimo);
    map.setMaxBounds(limitesRestritos);
    map.dragPan.disable();

    const pontosDistritos = [];
    distritos.features.forEach(f => {
        const props = f.properties || {};
        const pais = normalizarTexto(props.COUNTRY || props.country || props.ADMIN || "");
        const bruto = obterNomeAdmin(props, [
            "NAMEUNIT", "Distrito", "DISTRITO", "distrito",
            "Provincia", "PROVINCIA", "NAME_1", "name"
        ]);

        const ehPT =
            pais === "pt" ||
            pais === "prt" ||
            pais === "portugal" ||
            DISTRITOS_PT.has(normalizarTexto(bruto)) ||
            Object.values(props).some(v => typeof v === "string" && DISTRITOS_PT.has(normalizarTexto(v)));

        const nome = ehPT ? bruto : limparNome(bruto);
        f.properties.ehPT = ehPT;
        if (nome) {
            pontosDistritos.push({
                type: "Feature",
                geometry: { type: "Point", coordinates: obterCentroPoligono(f.geometry) },
                properties: { nome, ehPT }
            });
        }
    });

    const pontosMunicipios = [];
    municipios.features.forEach(f => {
        const bruto = obterNomeAdmin(f.properties, ["Concelho", "CONCELHO", "Municipio", "MUNICIPIO", "NAMEUNIT", "NAME_2", "name"]);
        const nome = limparNome(bruto);
        if (nome) {
            pontosMunicipios.push({
                type: "Feature",
                geometry: { type: "Point", coordinates: obterCentroPoligono(f.geometry) },
                properties: { nome }
            });
        }
    });

    map.getSource("distritos").setData(distritos);
    map.getSource("labelsDistritos").setData({ type: "FeatureCollection", features: pontosDistritos });
    map.getSource("municipios").setData(municipios);
    map.getSource("labelsMunicipios").setData({ type: "FeatureCollection", features: pontosMunicipios });
    map.getSource("riosPrincipais").setData(riosPrinc);
    map.getSource("riosSecundarios").setData(riosSec);
    map.getSource("labelsRiosPrincipais").setData(criarFonteRotulosRios(riosPrinc, 1.2));
    map.getSource("labelsRiosSecundarios").setData(criarFonteRotulosRios(riosSec, 0.45));

    dadosForais = Array.isArray(forais)
        ? forais
        : (forais.features || []).map(f => ({ ...f.properties, lon: f.geometry?.coordinates?.[0], lat: f.geometry?.coordinates?.[1] }));

    popularFiltros(dadosForais);
    atualizarExclusividadeFiltros();
    aplicarFiltros();
}

const hoverCard = document.getElementById("foralHoverCard");

function exibirCardForal(e) {
    map.getCanvas().style.cursor = "pointer";
    const p = e.features[0].properties;
    const flags = typeof p.validation_flags === "string"
        ? JSON.parse(p.validation_flags || "[]")
        : (p.validation_flags || []);

    const localidade = p.locality || "Foral";
    const ano = p.year ? ` (${p.year})` : "";
    const titulo = p.title || "";
    const outorgante = `${p.issuer || "—"}${p.issuer_type ? ` (${p.issuer_type})` : ""}`;
    const concelhoDistrito = [p.current_municipality, p.current_district].filter(Boolean).join(" / ") || "—";
    const fonte = p.source || "—";

    hoverCard.innerHTML = `
        <div class="card-titulo">${p.numero}. ${localidade}${ano}</div>
        ${titulo ? `<div class="card-subtitulo">${titulo}</div>` : ""}
        <div class="card-linha"><strong>Outorgante:</strong> ${outorgante}</div>
        <div class="card-linha"><strong>Concelho / Distrito:</strong> ${concelhoDistrito}</div>
        <div class="card-linha"><strong>Fonte:</strong> ${fonte}</div>
        ${flags.length ? `<div class="card-badge">Em validação: ${flags.join(", ")}</div>` : ""}
    `;
    hoverCard.style.display = "block";
}

function ocultarCardForal() {
    map.getCanvas().style.cursor = "";
    hoverCard.style.display = "none";
}

map.on("mousemove", "pontos-forais", exibirCardForal);
map.on("mouseleave", "pontos-forais", ocultarCardForal);

["anoInicial", "anoFinal"].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    const aoMudar = () => {
        atualizarExclusividadeFiltros();
        aplicarFiltros();
    };
    el.addEventListener("input", aoMudar);
    el.addEventListener("change", aoMudar);
});

["filtroPalavras", "numerarPontos"].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener("input", aplicarFiltros);
    el.addEventListener("change", aplicarFiltros);
});

document.getElementById("btnLimparFiltros").addEventListener("click", () => {
    document.querySelectorAll('input[name="tipoOutorgante"], input[name="distritoAtual"]').forEach(c => { c.checked = false; });
    resetarDropdownParaTodos("OutorganteNome");
    resetarDropdownParaTodos("Municipio");
    resetarDropdownParaTodos("NomeForal");
    document.getElementById("anoInicial").value = "";
    document.getElementById("anoFinal").value = "";
    document.getElementById("filtroPalavras").value = "";
    document.getElementById("numerarPontos").checked = false;
    atualizarExclusividadeFiltros();
    aplicarFiltros();
});

map.on("load", carregarDados);
