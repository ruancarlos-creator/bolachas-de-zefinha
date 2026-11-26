<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel administrativo | Bolachas de Zefinha</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="admin-page">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <span>BZ</span>
                <div>
                    <strong>Bolachas de Zefinha</strong>
                    <small>Área administrativa</small>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Menu administrativo">
                <a href="#" class="active">Dashboard</a>
                <a href="#">Pedidos</a>
                <a href="#">Produtos</a>
                <a href="#">Clientes</a>
                <a href="#">Relatórios</a>
            </nav>

            <div class="sidebar-footer">
                <a href="/">Voltar para a loja</a>
            </div>
        </aside>

        <main class="admin-content">
            @livewire('admin-dashboard')
        </main>
    </div>

    @livewireScripts
</body>
</html>
