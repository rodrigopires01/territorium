@extends('layouts.main')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/contacts.css') }}" />

    <div class="contacto contact-wrap">
        <div class="contact-header">
            <h1>CONTACTOS</h1>
        </div>

        <div class="contactos-container contact-grid">
            <!-- COLUNA ESQUERDA: FORMULÁRIO DE CONTACTO -->
            <section class="contacto-form contact-card">
                <h2 class="contact-card-title">Envie-nos uma mensagem:</h2>

                <form id="formContactos" aria-label="Formulário de contacto" novalidate>
                    @csrf

                    <div class="contact-field-group">
                        <label for="nome_contacto" class="contact-label">NOME COMPLETO</label>
                        <input
                            type="text"
                            placeholder="Nome Completo"
                            class="nome_contacto contact-input"
                            id="nome_contacto"
                            name="nome"
                            aria-label="Nome completo"
                            required
                        />
                        <div class="mensagem-erro" id="erro-nome" aria-live="polite" aria-label="Nome não pode estar vazio"></div>
                    </div>

                    <div class="contact-field-group">
                        <label for="email_contacto" class="contact-label">E-MAIL</label>
                        <input
                            type="email"
                            placeholder="Email"
                            class="email_contacto contact-input"
                            id="email_contacto"
                            name="email"
                            aria-label="Endereço de e-mail"
                            required
                        />
                        <div class="mensagem-erro" id="erro-email" aria-live="polite" aria-label="Email não pode estar vazio"></div>
                    </div>

                    <div class="contact-field-group">
                        <label for="telemovel_contacto" class="contact-label">TELEMÓVEL</label>
                        <div class="telemovel-group">
                            <select aria-label="País de residência" class="indicativo_contacto contact-select" required>
                                <option value="+351">🇵🇹 +351</option>
                            </select>
                            <input
                                type="tel"
                                placeholder="Número de Telemóvel"
                                class="telemovel_contacto contact-input"
                                id="telemovel_contacto"
                                name="telemovel"
                            />
                        </div>
                        <div class="mensagem-erro" id="erro-telemovel" aria-live="polite" aria-label="Telemóvel não pode estar vazio"></div>
                    </div>

                    <div class="contact-field-group">
                        <label for="assunto_contacto" class="contact-label">ASSUNTO</label>
                        <select class="assunto_contacto contact-select" id="assunto_contacto" name="assunto" aria-label="Assunto da mensagem">
                            <option value="default">Selecione um assunto</option>
                            <option value="opt1">Pedido de informações</option>
                            <option value="opt2">Proposta de parceria/colaboração</option>
                            <option value="opt3">Sugestão/Reclamação</option>
                            <option value="opt4">Outro Assunto</option>
                        </select>
                        <div class="mensagem-erro" id="erro-assunto" aria-live="polite" aria-label="Assunto não pode estar vazio"></div>
                    </div>

                    <div class="contact-field-group">
                        <label for="mensagem_contacto" class="contact-label">MENSAGEM</label>
                        <textarea
                            placeholder="Mensagem"
                            class="mensagem_contacto contact-textarea"
                            id="mensagem_contacto"
                            name="mensagem"
                            rows="5"
                            aria-label="Conteúdo da mensagem"
                            required
                        ></textarea>
                        <div class="mensagem-erro" id="erro-mensagem" aria-live="polite" aria-label="Mensagem não pode estar vazio"></div>
                    </div>

                    <button type="submit" class="enviar btn-contact-submit">Enviar mensagem</button>

                    <div id="contactoSucesso" class="contact-feedback-ok" role="status" aria-live="polite"></div>
                </form>
            </section>

            <!-- COLUNA DIREITA: CONTACTOS EM CIMA + MAPA EM BAIXO -->
            <div class="contact-right-col">
                <aside class="contacto-info contact-card">
                    <h2 class="contact-card-title">INFORMAÇÕES INSTITUCIONAIS</h2>

                    <div class="info-block">
                        <h3 class="info-label">📍 Morada:</h3>
                        <p>Centro de Estudos Humanísticos (CEHu)</p>
                        <p>Universidade dos Açores</p>
                        <p>9500-018 Ponta Delgada, Ilha de São Miguel, Açores, Portugal</p>
                    </div>

                    <div class="info-inline-grid">
                        <div class="info-block">
                            <h3 class="info-label">📞 Telefone:</h3>
                            <p>(+351) 296 650 000</p>
                        </div>

                        <div class="info-block">
                            <h3 class="info-label">📧 Email:</h3>
                            <a href="mailto:contacto@territorium.uac.pt"
                               class="info-link"
                               aria-label="Enviar e-mail para contacto@territorium.uac.pt">contacto@territorium.uac.pt</a>
                        </div>
                    </div>
                </aside>

                <div class="contacto-mapa contact-map-card">
                    <iframe
                        src="https://www.google.com/maps?q=Universidade+dos+A%C3%A7ores+Ponta+Delgada&output=embed"
                        title="Mapa da Universidade dos Açores em Ponta Delgada"
                        aria-label="Mapa mostrando a localização da Universidade dos Açores"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("formContactos")?.addEventListener("submit", (e) => {
            e.preventDefault();

            const nome = document.getElementById("nome_contacto");
            const email = document.getElementById("email_contacto");
            const assunto = document.getElementById("assunto_contacto");
            const mensagem = document.getElementById("mensagem_contacto");

            const erroNome = document.getElementById("erro-nome");
            const erroEmail = document.getElementById("erro-email");
            const erroAssunto = document.getElementById("erro-assunto");
            const erroMensagem = document.getElementById("erro-mensagem");
            const sucesso = document.getElementById("contactoSucesso");

            erroNome.textContent = "";
            erroEmail.textContent = "";
            erroAssunto.textContent = "";
            erroMensagem.textContent = "";
            sucesso.textContent = "";

            let valido = true;

            if (!nome.value.trim()) {
                erroNome.textContent = "O nome não pode estar vazio.";
                valido = false;
            }

            const emailVal = email.value.trim();
            if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                erroEmail.textContent = "Introduza um endereço de e-mail válido.";
                valido = false;
            }

            if (assunto.value === "default") {
                erroAssunto.textContent = "Selecione um assunto.";
                valido = false;
            }

            if (!mensagem.value.trim()) {
                erroMensagem.textContent = "A mensagem não pode estar vazia.";
                valido = false;
            }

            if (!valido) return;

            sucesso.textContent = "Mensagem enviada com sucesso.";
            e.target.reset();
        });
    </script>
@endsection
