@extends('layouts.app')

@section('titulo', 'Arquitetura')

@section('conteudo')
    <div class="cartao">
        <h1>Arquitetura da Solução</h1>
        <p><strong>Aluno:</strong> Álvaro Mota — a22510018</p>
        <p><strong>Versão da Aplicação:</strong> v2.0</p>

        <h3>DNS</h3>
        <p>app.thedomain34050.me e portal.thedomain34050.me têm registos A para o mesmo IP, 9.205.252.120. O Nginx distingue os pedidos pelo nome.</p>

        <h3>Percurso do pedido</h3>
        <p><strong>Cinema App:</strong> Browser → DNS → Azure NSG → UFW → Nginx da VM (443) → 127.0.0.1:8080 → webserver → app (9000)</p>
        <p>A aplicação Laravel comunica com a base de dados pela rede Docker (db:3306).</p>
        <p><strong>Portal:</strong> Browser → DNS → Azure NSG → UFW → Nginx da VM (443) → 127.0.0.1:8081 → portal</p>

        <h3>Portas</h3>
        <ul>
            <li><strong>Públicas:</strong> 80, 443 e 22 (só administração).</li>
            <li><strong>Locais:</strong> 8080 e 8081.</li>
            <li><strong>Só na rede Docker:</strong> 9000 e 3306.</li>
        </ul>
    </div>
@endsection