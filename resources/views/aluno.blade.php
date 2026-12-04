@extends('aluno.layout')

@section('titulo', 'Área do aluno')

@section('conteudo')

<div class="banner-container" style="margin-bottom: 20px;">
    <img src="{{ asset('img/banner.png') }}" alt="Bem-vindo ao INTEGRA+" style="width: 100%; max-height: 160px; object-fit: cover; border-radius: 8px;">
</div>

<div class="cards">

    <div class="card">
        <h3>Meus cursos</h3>
        <p>{{ $totalCursos }} cursos inscritos.</p>
        <a href="{{ route('aluno.meus-cursos') }}">Acessar</a>
    </div>

    <div class="card">
        <h3>Explorar cursos</h3>
        <p>Encontre novos cursos para aprender.</p>
        <a href="{{ route('aluno.disponiveis') }}">Explorar</a>
    </div>

    <div class="card">
        <h3>Certificados</h3>
        <p>{{ $totalCertificados }} certificados conquistados.</p>
        <a href="{{ route('aluno.certificados') }}">Visualizar</a>
    </div>

</div>

<div class="secao">

    <h2>Continue aprendendo</h2>

    @forelse($cursos as $curso)

        <div class="card">
            <h3>{{ $curso->nome }}</h3>
            <p>Progresso: {{ $curso->progresso }}%</p>
        </div>

    @empty

        <div class="vazio">
            <h3>Nenhum curso iniciado</h3>
            <p>Quando você se inscrever em um curso, ele aparecerá aqui.</p>
        </div>

    @endforelse

</div>

@endsection
