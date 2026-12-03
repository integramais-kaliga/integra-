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

        <form action="{{ route('cadastro.salvar') }}" method="POST">
            @csrf

            <div class="campo">
                <input
                    type="text"
                    name="name"
                    placeholder="Nome completo:"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            @error('name')
                <p class="erro-login">{{ $message }}</p>
            @enderror

            <div class="campo">
                <input
                    type="email"
                    name="email"
                    placeholder="Email:"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            @error('email')
                <p class="erro-login">{{ $message }}</p>
            @enderror

            <div class="campo campo-senha">
                <input
                    type="password"
                    name="password"
                    id="senha"
                    placeholder="Senha:"
                    required
                >

                <button type="button" class="olho"
                    onclick="mostrarSenha('senha', this)">👁</button>
            </div>

            @error('password')
                <p class="erro-login">{{ $message }}</p>
            @enderror

            <div class="campo campo-senha">
                <input
                    type="password"
                    name="password_confirmation"
                    id="confirmarSenha"
                    placeholder="Confirmar senha:"
                    required
                >

                <button type="button" class="olho"
                    onclick="mostrarSenha('confirmarSenha', this)">👁</button>
            </div>

            <button type="submit" class="btn-login">
                CADASTRAR
            </button>

        </form>

        <div class="cadastro-link">
            <p>Já possui uma conta?</p>
            <a href="{{ route('login') }}">Faça login</a>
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