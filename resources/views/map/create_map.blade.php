@extends('layouts.main')

@section('content')
    <link href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/map.css') }}" />

    <div class="builder-wrap">
        <div class="builder-header">
            <h1>GERADOR DE MAPAS HISTÓRICOS</h1>
            <p>Configure os filtros à esquerda e passe o rato sobre os pontos para consultar o foral.</p>
        </div>

        <div class="builder-grid">
            <!-- COLUNA 1: FILTROS + DOWNLOADS -->
            <aside class="panel">
                <div class="panel-title">FILTROS DO MAPA</div>

                <div class="filter-block">
                    <span class="filter-label">1. OUTORGANTE — TIPO (Exclusivo com Nome)</span>
                    <div id="listaTiposOutorgante" class="check-list two-cols"></div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">2. OUTORGANTE — NOME (Exclusivo com Tipo)</span>
                    <div id="ddOutorganteNome" class="multi-dd">
                        <button type="button" id="btnDdOutorganteNome" class="multi-dd-btn">
                            <span id="txtDdOutorganteNome">Todos</span>
                            <span>▾</span>
                        </button>
                        <div id="menuDdOutorganteNome" class="multi-dd-menu"></div>
                    </div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">3. DISTRITOS ATUAIS (Exclusivo com Municipios)</span>
                    <div id="listaDistritos" class="check-list two-cols"></div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">4. MUNICÍPIOS ATUAIS (Exclusivo com Distritos)</span>
                    <div id="ddMunicipio" class="multi-dd">
                        <button type="button" id="btnDdMunicipio" class="multi-dd-btn">
                            <span id="txtDdMunicipio">Todos</span>
                            <span>▾</span>
                        </button>
                        <div id="menuDdMunicipio" class="multi-dd-menu"></div>
                    </div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">5. PERÍODO CRONOLÓGICO (Anos)</span>
                    <div class="year-row">
                        <input type="number" id="anoInicial" class="field-input" placeholder="1150" />
                        <span>–</span>
                        <input type="number" id="anoFinal" class="field-input" placeholder="1520" />
                    </div>
                </div>

                <div class="filter-block">
                    <span class="filter-label">FORAIS</span>
                    <div id="ddNomeForal" class="multi-dd">
                        <button type="button" id="btnDdNomeForal" class="multi-dd-btn">
                            <span id="txtDdNomeForal">Todos</span>
                            <span>▾</span>
                        </button>
                        <div id="menuDdNomeForal" class="multi-dd-menu"></div>
                    </div>
                </div>

                <div class="filter-block">
                    <label for="filtroPalavras" class="filter-label">6. CONTENDO AS PALAVRAS</label>
                    <input type="text" id="filtroPalavras" class="field-input" placeholder='Ex.: "jugada", "relego"...' />
                </div>

                <div class="filter-block">
                    <label class="check-item" style="font-size:13px;">
                        <input type="checkbox" id="numerarPontos" />
                        <span>Numerar pontos de ocorrência</span>
                    </label>
                </div>

                <button type="button" id="btnLimparFiltros" class="btn-clear-filters">LIMPAR FILTROS</button>
                <div id="contadorFiltros" class="filter-occurrences-count">0 OCORRÊNCIAS ENCONTRADAS</div>

                <div class="export-box">
                    @auth
                        <button type="button" id="btnExportSvg" class="btn-export">DESCARREGAR MAPA (SVG)</button>
                        <button type="button" id="btnExportCsv" class="btn-export secondary">DESCARREGAR DADOS (CSV)</button>
                    @else
                        <span class="export-login-msg">
            Para download faça <a href="/login">login</a>.
          </span>
                    @endauth
                </div>
            </aside>

            <!-- COLUNA 2: MAPA VERTICAL -->
            <div class="map-card">
                <div class="north-arrow" aria-label="Norte">
                    <span>N</span>
                    <svg viewBox="0 0 24 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L21 26L12 20L3 26L12 2Z" fill="#2B2523"/>
                    </svg>
                </div>

                <div id="foralHoverCard" class="foral-hover-card"></div>
                <div id="map"></div>
            </div>

            <!-- COLUNA 3: LEGENDA -->
            <section class="legend-panel">
                <div class="legend-top">
                    <div class="legend-count" id="contadorLegenda">LISTA DE OCORRÊNCIAS</div>
                </div>
                <ul id="listaLegenda" class="legend-list"></ul>
            </section>
        </div>
    </div>

    <script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
    <script>
        const URLS_DADOS = {
            distritos: "{{ asset('data/districts_iberia.geojson') }}",
            municipios: "{{ asset('data/municipalities_iberia.geojson') }}",
            riosPrincipais: "{{ asset('data/main_rivers_iberia.geojson') }}",
            riosSecundarios: "{{ asset('data/secondary_rivers_iberia.geojson') }}",
            forais: "{{ asset('data/forais.json') }}"
        };

        const ZOOM_DETALHE = 8.5;

        const TIPOS_OUTORGANTE_FIXOS = [
            "Condes de Portucale",
            "Reis de Portugal",
            "Ordens Militares",
            "Clero",
            "Nobreza"
        ];

        const DISTRITOS_PT_18 = [
            "Aveiro", "Beja", "Braga", "Bragança", "Castelo Branco", "Coimbra",
            "Évora", "Faro", "Guarda", "Leiria", "Lisboa", "Portalegre",
            "Porto", "Santarém", "Setúbal", "Viana do Castelo", "Vila Real", "Viseu"
        ];

        const DISTRITOS_PT = new Set(DISTRITOS_PT_18.map(d => d.toUpperCase()));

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
        let zoomMinimo = null;

        function normalizarTexto(txt) {
            return String(txt || "")
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .toLowerCase()
                .trim();
        }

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
            const encontrado = DISTRITOS_PT_18.find(d => normalizarTexto(d) === n);
            return encontrado || "";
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

            (geojson.features || []).forEach(f => {
                const nome = f.properties && f.properties.name;
                const geom = f.geometry;
                if (!nome || !geom) return;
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
                        "fill-color": ["case", ["get", "ehPT"], "#f8f9fa", "#f4f3ef"],
                        "fill-opacity": 0.95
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
                        "text-field": ["upcase", ["get", "nome"]],
                        "text-font": ["Open Sans Semibold"],
                        "text-size": ["case", ["get", "ehPT"], 10.5, 9],
                        "text-letter-spacing": 0.06,
                        "text-padding": 4
                    },
                    paint: {
                        "text-color": ["case", ["get", "ehPT"], "#495057", "#8d99ae"],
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
                        "circle-radius": ["interpolate", ["linear"], ["zoom"], 6, 6.5, 10, 9],
                        "circle-color": ["case", ["get", "emRevisao"], "#d97706", "#8B2628"],
                        "circle-stroke-color": "#ffffff",
                        "circle-stroke-width": 1.5,
                        "circle-opacity": ["case", ["get", "mostrarNumero"], 0, 1],
                        "circle-stroke-opacity": ["case", ["get", "mostrarNumero"], 0, 1]
                    }
                },
                {
                    id: "guias-forais",
                    type: "line",
                    source: "guiasForais",
                    paint: {
                        "line-color": "#5c1618",
                        "line-width": 2.4,
                        "line-opacity": 1
                    }
                },
                {
                    id: "numeros-forais",
                    type: "symbol",
                    source: "rotulosForais",
                    layout: {
                        "text-field": ["to-string", ["get", "numero"]],
                        "text-font": ["Open Sans Semibold"],
                        "text-size": 11,
                        "text-allow-overlap": true
                    },
                    paint: {
                        "text-color": ["case", ["get", "emRevisao"], "#d97706", "#8B2628"],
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
            attributionControl: false
        });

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
            const menu = document.getElementById(cfg.menuId);
            if (!menu) return;
            menu.querySelectorAll(`input[name="${cfg.name}"]`).forEach(c => { c.checked = false; });
            const chkTodos = menu.querySelector(`input[data-todos-para="${cfg.name}"]`);
            if (chkTodos) chkTodos.checked = true;
            atualizarTextoBotaoDd(id);
        }

        function definirDropdownDesativado(id, desativado) {
            const cfg = obterConfigDd(id);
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

        function atualizarExclusividadeFiltros() {
            const temTipo = obterTiposSelecionados().length > 0;
            definirDropdownDesativado("OutorganteNome", temTipo);

            const temDistrito = obterDistritosSelecionados().length > 0;
            definirDropdownDesativado("Municipio", temDistrito);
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
                    const algumaMarcada = chksOpcoes.some(c => c.checked);
                    chkTodos.checked = !algumaMarcada;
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
        <input type="checkbox" name="tipoOutorgante" value="${t.replace(/"/g, '&quot;')}" />
        <span>${t}</span>
      </label>
    `).join("");

            document.getElementById("listaDistritos").innerHTML = DISTRITOS_PT_18.map(d => `
      <label class="check-item">
        <input type="checkbox" name="distritoAtual" value="${d.replace(/"/g, '&quot;')}" />
        <span>${d}</span>
      </label>
    `).join("");

            const nomes = [...new Set(lista.map(d => d.issuer).filter(Boolean))].sort();
            const muns  = [...new Set(lista.map(d => d.current_municipality).filter(Boolean))].sort();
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
                    const tipoItem = mapearTipoOutorgante(item.issuer_type);
                    const distItem = mapearDistritoAtual(item.current_district);
                    const nomeForalItem = item.title || item.locality || "";

                    if (tiposSel.length > 0 && !tiposSel.includes(tipoItem)) return false;
                    if (tiposSel.length === 0 && nomesSel.length > 0 && !nomesSel.includes(item.issuer)) return false;
                    if (distsSel.length > 0 && !distsSel.includes(distItem)) return false;
                    if (distsSel.length === 0 && munsSel.length > 0 && !munsSel.includes(item.current_municipality)) return false;
                    if (foraisSel.length > 0 && !foraisSel.includes(nomeForalItem)) return false;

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

            const featuresPontos = filtrados.map((item, idx) => ({
                type: "Feature",
                geometry: { type: "Point", coordinates: [item.lon, item.lat] },
                properties: {
                    ...item,
                    numero: idx + 1,
                    mostrarNumero,
                    emRevisao: Boolean(item.validation_flags && item.validation_flags.length > 0)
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
                        let rotuloCoord = baseCoord;

                        if (total > 1) {
                            const angulo = (2 * Math.PI * i) / total;
                            const raioGraus = 0.08;
                            const cosLat = Math.cos((baseCoord[1] * Math.PI) / 180);
                            rotuloCoord = [
                                baseCoord[0] + (Math.cos(angulo) * raioGraus) / Math.max(cosLat, 0.2),
                                baseCoord[1] + Math.sin(angulo) * raioGraus
                            ];
                            featuresGuias.push({
                                type: "Feature",
                                geometry: { type: "LineString", coordinates: [baseCoord, rotuloCoord] },
                                properties: {}
                            });
                        }

                        featuresRotulos.push({
                            type: "Feature",
                            geometry: { type: "Point", coordinates: rotuloCoord },
                            properties: {
                                numero: idx + 1,
                                emRevisao: Boolean(item.validation_flags && item.validation_flags.length > 0)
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
                return `<li><span>•</span><span class="legend-num">${idx + 1}.</span><span>${titulo}${ano}</span></li>`;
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
            map.jumpTo({
                center: [-8.4, 39.48],
                zoom: zoomMinimo
            });
            map.setMinZoom(zoomMinimo);
            map.setMaxBounds(limitesRestritos);
            map.dragPan.disable();

            const pontosDistritos = [];
            distritos.features.forEach(f => {
                const bruto = obterNomeAdmin(f.properties, ["Distrito", "DISTRITO", "Provincia", "PROVINCIA", "NAMEUNIT", "NAME_1", "name"]);
                const ehPT = DISTRITOS_PT.has(bruto.toUpperCase());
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
            aplicarFiltros();
        }

        // Card fixo do foral por baixo do + e - ao passar o rato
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

        ["anoInicial", "anoFinal", "filtroPalavras", "numerarPontos"].forEach(id => {
            document.getElementById(id).addEventListener("input", aplicarFiltros);
            document.getElementById(id).addEventListener("change", aplicarFiltros);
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

        const btnCsv = document.getElementById("btnExportCsv");
        if (btnCsv) {
            btnCsv.addEventListener("click", () => {
                const colunas = ["numero", "locality", "title", "year", "issuer", "issuer_type", "current_municipality", "current_district", "source", "lat", "lon"];
                const linhas = [colunas.join(",")];
                foraisFiltradosAtuais.forEach((item, i) => {
                    const vals = [i + 1, item.locality, item.title, item.year, item.issuer, item.issuer_type, item.current_municipality, item.current_district, item.source, item.lat, item.lon]
                        .map(v => `"${String(v ?? "").replace(/"/g, '""')}"`);
                    linhas.push(vals.join(","));
                });
                const blob = new Blob([linhas.join("\n")], { type: "text/csv;charset=utf-8;" });
                const a = document.createElement("a");
                a.href = URL.createObjectURL(blob);
                a.download = "forais_filtrados.csv";
                a.click();
            });
        }

        const btnSvg = document.getElementById("btnExportSvg");
        if (btnSvg) {
            btnSvg.addEventListener("click", () => {
                const canvas = map.getCanvas();
                const w = canvas.width;
                const h = canvas.height;
                const dataUrl = canvas.toDataURL("image/png");
                const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${w}" height="${h}"><image href="${dataUrl}" width="${w}" height="${h}"/></svg>`;
                const blob = new Blob([svg], { type: "image/svg+xml;charset=utf-8;" });
                const a = document.createElement("a");
                a.href = URL.createObjectURL(blob);
                a.download = "mapa_forais_territorium.svg";
                a.click();
            });
        }

        map.on("load", carregarDados);
    </script>
@endsection
