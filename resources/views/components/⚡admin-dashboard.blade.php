<?php

use Livewire\Component;

new class extends Component
{
    // Dashboard administrativo inicial sem cadastro funcional.
};
?>

<div class="dashboard-shell">
    <header class="dashboard-header">
        <div>
            <p class="eyebrow dark">Painel administrativo</p>
            <h1>Bem-vindo(a) à cozinha</h1>
        </div>
        <button type="button" class="header-button">+ Novo pedido</button>
    </header>

    <section class="stats-grid">
        <article class="stat-card accent">
            <span>Pedidos hoje</span>
            <strong>128</strong>
            <small>+18% em relação a ontem</small>
        </article>
        <article class="stat-card">
            <span>Faturamento</span>
            <strong>R$ 3.840</strong>
            <small>Meta mensal em andamento</small>
        </article>
        <article class="stat-card">
            <span>Estoque</span>
            <strong>84%</strong>
            <small>Itens em nível ideal</small>
        </article>
    </section>

    <section class="content-grid">
        <article class="panel-block">
            <div class="panel-title-row">
                <h2>Pedidos recentes</h2>
                <a href="#">Ver todos</a>
            </div>

            <ul class="order-list">
                <li>
                    <div>
                        <strong>Pedido #1042</strong>
                        <small>Maria Clara • 12 unidades</small>
                    </div>
                    <span class="status confirmed">Confirmado</span>
                </li>
                <li>
                    <div>
                        <strong>Pedido #1041</strong>
                        <small>João Pedro • 8 unidades</small>
                    </div>
                    <span class="status preparing">Em preparo</span>
                </li>
                <li>
                    <div>
                        <strong>Pedido #1039</strong>
                        <small>Laura Souza • 15 unidades</small>
                    </div>
                    <span class="status done">Entregue</span>
                </li>
            </ul>
        </article>

        <article class="panel-block">
            <div class="panel-title-row">
                <h2>Produtos em alta</h2>
                <a href="#">Detalhes</a>
            </div>

            <ul class="mini-list">
                <li><span>Bolacha de Nata</span><strong>42 vendas</strong></li>
                <li><span>Bolacha de Chocolate</span><strong>38 vendas</strong></li>
                <li><span>Bolacha de Coco</span><strong>31 vendas</strong></li>
            </ul>
        </article>
    </section>
</div>