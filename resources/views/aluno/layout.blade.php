<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTEGRA+ | Área do aluno</title>
    <link rel="stylesheet" href="{{ asset('css/aluno.css') }}">
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">

        <h2>🎓 INTEGRA<span>+</span></h2>

        <nav>
            <a href="{{ route('aluno.inicio') }}">🏠 Início</a>
            <a href="{{ route('aluno.meus-cursos') }}">Meus cursos</a>
            <a href="{{ route('aluno.disponiveis') }}">Cursos disponíveis</a>
            <a href="{{ route('aluno.certificados') }}">Certificados</a>
            <a href="{{ route('aluno.perfil') }}">Meu perfil</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sair">Sair</button>
        </form>

    </aside>

    <main class="conteudo">

        <header class="topo">
            <div>
                <h1>@yield('titulo')</h1>
                <p>Bem-vindo, {{ Auth::user()->name }}!</p>
            </div>

            <div class="perfil">
                👤 {{ Auth::user()->name }}
            </div>
        </header>

        @yield('conteudo')

    </main>

</div>

</body>
</html>