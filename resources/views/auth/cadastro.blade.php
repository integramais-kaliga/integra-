<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | INTEGRA+</title>
    <link rel="stylesheet" href="{{ asset('css/integra.css') }}">
</head>
<body>

    <main class="pagina-login">

        <header class="logo-area">
            <div class="cap">🎓</div>
            <h1>Bem vindo ao INTEGRA<span>+</span></h1>
        </header>

        <section class="card-login card-cadastro">
            <h2>Cadastro</h2>

            <form id="formCadastro">

                <div class="campo">
                    <input type="text" placeholder="Nome de usuário:" required>
                </div>

                <div class="campo">
                    <input type="email" placeholder="Email:" required>
                </div>

                <div class="campo campo-senha">
                    <input type="password" id="senha" placeholder="Senha:" required>

                    <button type="button" class="olho" onclick="mostrarSenha('senha', this)">
                        👁
                    </button>
                </div>

                <div class="campo campo-senha">
                    <input type="password" id="confirmarSenha" placeholder="Confirmar senha:" required>

                    <button type="button" class="olho" onclick="mostrarSenha('confirmarSenha', this)">
                        👁
                    </button>
                </div>

                <p id="mensagemSenha"></p>

                <button type="submit" class="btn-login">
                    CADASTRE-SE
                </button>

            </form>

            <div class="cadastro-link">
                <p>Já possui uma conta?</p>
                <a href="{{ route('login') }}">Entrar</a>
            </div>

        </section>

    </main>

    <script>
        const senha = document.getElementById('senha');
        const confirmarSenha = document.getElementById('confirmarSenha');
        const mensagem = document.getElementById('mensagemSenha');
        const formulario = document.getElementById('formCadastro');

        function verificarSenhas() {

            if (confirmarSenha.value === '') {
                mensagem.textContent = '';
                mensagem.className = '';
            }

            else if (senha.value === confirmarSenha.value) {
                mensagem.textContent = '✓ As senhas coincidem!';
                mensagem.className = 'senha-correta';
            }

            else {
                mensagem.textContent = '✗ As senhas não coincidem!';
                mensagem.className = 'senha-erro';
            }
        }


        senha.addEventListener('input', verificarSenhas);
        confirmarSenha.addEventListener('input', verificarSenhas);

        formulario.addEventListener('submit', function(event) {

            if (senha.value !== confirmarSenha.value) {
                event.preventDefault();

                mensagem.textContent = '✗ As senhas não coincidem!';
                mensagem.className = 'senha-erro';

                confirmarSenha.focus();
            }

        });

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
