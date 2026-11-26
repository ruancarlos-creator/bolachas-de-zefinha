<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bolachas de Zefinha</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="home-page">
    <header class="topbar">
        <div class="brand-block">
            <div class="brand-mark">B</div>
            <div>
                <span class="brand-name">Bolachas de Zefinha</span>
                <small>Padaria artesanal</small>
            </div>
        </div>

        <nav class="topnav" aria-label="Navegação principal">
            <a href="#sobre">Sobre</a>
            <a href="#cardapio">Cardápio</a>
            <a href="#contato">Contato</a>
        </nav>
    </header>

    <main class="hero-section">
        <section class="hero-copy" id="sobre">
            <span class="eyebrow">Sabor caseiro e acolhedor</span>
            <h1>As bolachas mais queridas da cidade.</h1>
            <p>
                Uma experiência de padaria artesanal com ingredientes selecionados, receitas tradicionais
                e um atendimento que lembra a casa da família.
            </p>

            <div class="feature-list">
                <div>
                    <strong>100%</strong>
                    <span>feito com carinho</span>
                </div>
                <div>
                    <strong>+50</strong>
                    <span>sabores exclusivos</span>
                </div>
                <div>
                    <strong>24h</strong>
                    <span>para seu pedido</span>
                </div>
            </div>

            <div class="cta-row">
                <a href="#cardapio" class="primary-button">Ver cardápio</a>
                <a href="/admin" class="secondary-button">Área administrativa</a>
            </div>
        </section>

        <section class="auth-panel-wrapper" aria-label="Acesso do cliente">
            @livewire('auth-panel')
        </section>
    </main>

    <section class="menu-section" id="cardapio">
        <div class="section-header">
            <span class="eyebrow">Cardápio</span>
            <h2>Nosso cardápio artesanal</h2>
            <p>Receitas preparadas com carinho para deixar seu dia mais gostoso.</p>
        </div>

        <div class="menu-grid">
            <article class="menu-card">
                <div class="menu-image image-one" aria-hidden="true"></div>
                <div class="menu-body">
                    <h3>Bolacha de Nata</h3>
                    <p>Crocante por fora e macia por dentro, com toque de baunilha.</p>
                    <span>R$ 12,90</span>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image image-two" aria-hidden="true"></div>
                <div class="menu-body">
                    <h3>Bolacha de Chocolate</h3>
                    <p>Gotas de chocolate gourmet com massa suave e aromática.</p>
                    <span>R$ 14,50</span>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image image-three" aria-hidden="true"></div>
                <div class="menu-body">
                    <h3>Bolacha de Coco</h3>
                    <p>Especialmente preparada com coco fresco e toque de limão.</p>
                    <span>R$ 13,20</span>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image image-four" aria-hidden="true"></div>
                <div class="menu-body">
                    <h3>Sequilho de Leite Condensado</h3>
                    <p>Levinho e delicado, perfeito para acompanhar um café.</p>
                    <span>R$ 11,90</span>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image image-five" aria-hidden="true"></div>
                <div class="menu-body">
                    <h3>Bolacha Amanteigada</h3>
                    <p>Uma receita clássica, dourada e que derrete na boca.</p>
                    <span>R$ 12,50</span>
                </div>
            </article>

            <article class="menu-card">
                <div class="menu-image image-six" aria-hidden="true"></div>
                <div class="menu-body">
                    <h3>Bolacha de Goiabada</h3>
                    <p>Massa macia com pedacinhos de goiabada artesanal.</p>
                    <span>R$ 14,00</span>
                </div>
            </article>
        </div>
    </section>

    <footer class="site-footer" id="contato">
        <p>Bolachas de Zefinha • Rua das Flores, 145 • contato@bolachasdezefinha.com.br</p>
    </footer>

    @livewireScripts
</body>
</html>