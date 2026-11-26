<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Aluno | INTEGRA+</title>
    <link rel="stylesheet" href="{{ asset('css/aluno.css') }}">
</head>
<body>

    <div class="dashboard">

        <!-- MENU LATERAL -->
        <aside class="sidebar">

            <div class="logo">
                <span class="cap">🎓</span>
                <h2>INTEGRA<span>+</span></h2>
            </div>

            <nav>
                <a href="#" class="ativo">🏠 Início</a>
                <a href="#">📚 Meus cursos</a>
                <a href="#">📋 Cursos disponíveis</a>
                <a href="#">🏆 Certificados</a>
                <a href="#">👤 Meu perfil</a>
            </nav>

            <div class="sair">
                <a href="{{ route('login') }}">🚪 Sair</a>
            </div>

        </aside>

        <!-- CONTEÚDO PRINCIPAL -->
        <main class="conteudo">

            <!-- TOPO -->
            <header class="topo">
                <div>
                    <h1>Área do aluno</h1>
                    <p>Bem-vindo ao INTEGRA+!</p>
                </div>

                <div class="perfil">
                    <span>👤</span>
                    <p>Aluno</p>
                </div>
            </header>

            <!-- BOAS VINDAS COM IMAGEM -->
            <section class="boas-vindas">

                <div class="texto-boas-vindas">
                    <h2>Olá, aluno! 👋</h2>

                    <p>
                        Bem-vindo à sua área de aprendizagem.
                        Continue seus cursos e desenvolva novas habilidades!
                    </p>
                </div>

                <div class="imagem-boas-vindas">
                    <img src="{{ asset('BEM-VINDOS AO.png') }}" alt="Aluno estudando">
                </div>

            </section>

            <!-- CARDS -->
            <section class="cards">

                <div class="card">
                    <div class="icone">📚</div>
                    <h3>Meus cursos</h3>
                    <p>Acompanhe seus cursos em andamento.</p>
                    <a href="#">Acessar</a>
                </div>

                <div class="card">
                    <div class="icone">🔎</div>
                    <h3>Explorar cursos</h3>
                    <p>Encontre novos cursos para aprender.</p>
                    <a href="#">Explorar</a>
                </div>

                <div class="card">
                    <div class="icone">🏆</div>
                    <h3>Certificados</h3>
                    <p>Visualize seus certificados conquistados.</p>
                    <a href="#">Visualizar</a>
                </div>

            </section>

            <!-- ÁREA DE CURSOS -->
            <section class="cursos">

                <h2>Continue aprendendo</h2>

                <div class="curso-vazio">

                    <div class="icone">📖</div>

                    <h3>Nenhum curso iniciado</h3>

                    <p>
                        Quando você se inscrever em um curso,
                        ele aparecerá aqui.
                    </p>

                </div>

            </section>

        </main>

    </div>

</body>
</html>
