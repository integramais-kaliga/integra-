@extends('aluno.layout')

@section('titulo', 'Meus cursos')

@section('conteudo')

<div class="secao">

    <h2>Seus cursos inscritos</h2>

    <div class="cards">

        @forelse($cursos as $curso)

            <div class="card">

                <h3>{{ $curso->nome }}</h3>

                <p>{{ $curso->descricao ?? 'Descrição indisponível' }}</p>

                <p>Progresso: {{ $curso->progresso ?? 0 }}%</p>

                <div class="barra">
                    <div style="width: {{ $curso->progresso ?? 0 }}%"></div>
                </div>

                <p>Status: {{ $curso->status }}</p>

            </div>

        @empty

            <div class="vazio">
                <h3>Nenhum curso iniciado</h3>
                <p>Você ainda não está inscrito em nenhum curso.</p>
                <a href="{{ route('aluno.disponiveis') }}">Explorar cursos</a>
            </div>

        @endforelse

    </div>

</div>

@endsection