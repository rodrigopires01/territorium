@extends('layouts.main')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}" />

    <div class="about-wrap">
        <div class="about-header">
            <h1>SOBRE O PROJETO</h1>
        </div>

        <section class="about-card">
            <h2 class="about-section-title teal">ENQUADRAMENTO HISTÓRICO E CIENTÍFICO</h2>
            <p class="about-text">
                A plataforma Territorium integra investigação histórica e tecnologias web para permitir o cruzamento
                espacial das cartas de foral. Através de filtros dinâmicos, investigadores e estudantes podem gerar
                mapas personalizados e exportar os conjuntos de dados (CSV / XLS) e imagens cartográficas (PNG / SVG) resultantes.
            </p>
        </section>

        <section class="about-block">
            <h2 class="about-section-title crimson">EQUIPA DE DESENVOLVIMENTO (ALUNOS)</h2>
            <div class="team-grid three-cols">
                <article class="person-card">
                    <div class="person-avatar" aria-hidden="true"></div>
                    <h3 class="person-name crimson">DOUTORA DANIELA GABRIEL</h3>
                    <p class="person-role">Investigação Histórica, Dados &amp; Design</p>
                </article>

                <article class="person-card">
                    <div class="person-avatar" aria-hidden="true"></div>
                    <h3 class="person-name crimson">RODRIGO PIRES</h3>
                    <p class="person-role">Arquitetura de Sistema &amp; Backend Laravel</p>
                </article>

                <article class="person-card">
                    <div class="person-avatar" aria-hidden="true"></div>
                    <h3 class="person-name crimson">RAFAEL DIAS</h3>
                    <p class="person-role">Desenvolvimento Frontend &amp; Base de Dados</p>
                </article>
            </div>
        </section>

        <section class="about-block">
            <h2 class="about-section-title teal">COORDENAÇÃO E ORIENTAÇÃO DOCENTE</h2>
            <div class="team-grid two-cols">
                <article class="person-card">
                    <div class="person-avatar" aria-hidden="true"></div>
                    <h3 class="person-name teal">PROF. DOUTORA NÁDIA MEDEIROS</h3>
                    <p class="person-role">Docente de Programação Web -- Orientação Técnica</p>
                </article>

                <article class="person-card">
                    <div class="person-avatar" aria-hidden="true"></div>
                    <h3 class="person-name teal">PROF. DOUTOR MÁRIO VIANA</h3>
                    <p class="person-role">Docente de História Medieval -- Orientação Científica</p>
                </article>
            </div>
        </section>

        <section class="about-card citation-card">
            <h2 class="about-section-title teal">COMO CITAR O PROJETO</h2>
            <p class="about-text">
                Caso utilize mapas, filtros ou dados exportados desta plataforma em trabalhos académicos,
                artigos ou publicações, utilize a referência abaixo e indique a data de consulta:
            </p>
            <div class="citation-box">
                <code id="citationText">
                    GABRIEL, Daniela; PIRES, Rodrigo; DIAS, Rafael; MEDEIROS, Nádia; VIANA, Mário.
                    <em>Territorium: Plataforma e Gerador de Mapas Históricos de Forais</em>.
                    Disponível em: {{ url('/') }}. Acesso em: {{ now()->format('d/m/Y') }}.
                </code>
                <button type="button" id="btnCopyCitation" class="btn-copy-citation">
                    COPIAR CITAÇÃO
                </button>
            </div>
        </section>
    </div>

    <script>
        document.getElementById("btnCopyCitation")?.addEventListener("click", async () => {
            const el = document.getElementById("citationText");
            const btn = document.getElementById("btnCopyCitation");
            if (!el || !btn) return;

            const texto = el.innerText.replace(/\s+/g, " ").trim();
            try {
                await navigator.clipboard.writeText(texto);
                const original = btn.textContent;
                btn.textContent = "COPIADO";
                setTimeout(() => { btn.textContent = original; }, 1800);
            } catch (_) {
                // Fallback caso o clipboard API seja bloqueado pelo navegador
            }
        });
    </script>
@endsection
