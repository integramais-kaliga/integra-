<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | INTEGRA+</title>
    <link rel="stylesheet" href="{{ asset('css/integra.css') }}">
</head>
<body>

    <main class="pagina-login">

        <header class="logo-area">
            <div class="cap">🎓</div>
            <h1>Bem vindo ao INTEGRA<span>+</span></h1>
        </header>

        <section class="card-login">

            <h2>Login</h2>

            <form id="formLogin">

                <div class="campo">
                    <input type="email" placeholder="Email:" required>
                </div>

                <div class="campo campo-senha">
                    <input type="password" id="senha" placeholder="Senha:" required>

                    <button type="button" class="olho" onclick="mostrarSenha('senha', this)">
                        👁
                    </button>
                </div>

                <button type="submit" class="btn-login">
                    ENTRAR
                </button>

            </form>

            <div class="cadastro-link">
                <p>Não possui uma conta?</p>
                <a href="{{ route('cadastro') }}">Cadastre-se</a>
            </div>

        </section>

    </main>

    <script>
        function mostrarSenha(id, botao) {

            const campo = document.getElementById(id);

            if (campo.type === 'password') {
                campo.type = 'text';
                botao.textContent = '◡';
            }

            else {
                campo.type = 'password';
                botao.textContent = '👁';
            }

        }
    </script>

</body>
</html>
