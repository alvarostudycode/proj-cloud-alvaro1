<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Início') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div>
        <h3>Informação de Avaliação do Projeto (PWS1 / Cloud)</h3>

        <p>
            <strong>Aluno:</strong> Álvaro — a22510018
        </p>

        <p>
            <strong>Versão da Aplicação:</strong> v1.0
        </p>

        <p>
            <strong>Caminho do Pedido:</strong>
            Browser → DNS → Firewall da Cloud (Azure NSG) →
            Firewall da VM (UFW) → Nginx (HTTPS) →
            Contentor Docker (Laravel)
        </p>
    </div>

    @include('partials.menu')

    <main class="contentor">
        @yield('conteudo')
    </main>

    @include('partials.rodape')
</body>
</html>