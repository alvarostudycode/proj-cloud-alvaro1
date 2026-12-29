
@extends('layouts.app')

@section('titulo', 'Página Inicial')

@section('conteudo')
    <div class="cartao" style="margin-bottom: 2.25rem;">
        <h3>Informação de Avaliação do Projeto (PWS1 / Cloud)</h3>

        <p>
            <strong>Aluno:</strong> Álvaro Mota — a22510018
        </p>

        <p>
            <strong>Versão da Aplicação:</strong> v2.0
        </p>

        <p>
            <strong>Caminho do Pedido:</strong>
            Browser → DNS → Firewall da Cloud (Azure NSG) →
            Firewall da VM (UFW) → Nginx (HTTPS) →
            Contentor Docker (Laravel)
        </p>

        <p class="cartao-acoes">
            <a href="{{ route('arquitetura') }}" class="botao">
                Ver Arquitetura da Solução
            </a>
        </p>
    </div>

    <section class="hero">
        <h1>Bem-vindo ao {{ config('app.name') }}</h1>
        <p>Explore o catálogo de grandes produções cinematográficas e os seus realizadores.</p>

        <div class="painel-botoes">
            <a href="{{ route('filmes.index') }}" class="botao">🎬 Lista de Filmes</a>
            <a href="{{ route('realizadores.index') }}" class="botao botao-secundario">👤 Lista de Realizadores</a>
        </div>
    </section>

    <h2>Filmes em Destaque</h2>

    @if($filmesDestaque->isEmpty())
        <x-alerta tipo="info">Nenhum filme registado de momento.</x-alerta>
    @else
        <div class="grelha">
            @foreach($filmesDestaque as $filme)
                <x-cartao-filme :filme="$filme" :destaque="true" />
            @endforeach
        </div>
    @endif
@endsection
