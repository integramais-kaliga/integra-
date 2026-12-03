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

            <form id="formLogin" method="POST" action="{{ route('login') }}">
                @csrf

                <div class="campo">
                    <input type="email" name="email" placeholder="Email:" value="{{ old('email') }}" required>
                </div>

                <div class="campo campo-senha">
                    <input type="password" id="senha" name="password" placeholder="Senha:" required>

                    <button type="button" class="olho" onclick="mostrarSenha('senha', this)">
                        👁
                    </button>
                </div>

                @error('email')
                    <p style="color: #e3342f; font-size: 14px; margin-bottom: 15px; text-align: left;">{{ $message }}</p>
                @enderror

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
            } else {
                campo.type = 'password';
                botao.textContent = '👁';
            }
        }
    </script>

</body>
</html>