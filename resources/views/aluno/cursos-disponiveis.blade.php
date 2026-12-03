@extends('aluno.layout')

@section('titulo', 'Cursos disponíveis')

@section('conteudo')

<div class="secao">

    <h2>Cursos disponíveis para inscrição</h2>

    <div class="cards">

        @forelse($cursos as $curso)

            <div class="card">
                <h3>{{ $curso->nome }}</h3>
                <p>{{ $curso->descricao ?? 'Sem descrição disponível' }}</p>
                <p>Carga horária: {{ $curso->carga_horaria }}h</p>

                <form action="{{ route('aluno.inscrever', $curso->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-inscrever">Inscrever-me</button>
                </form>
            </div>

        @empty

            <div class="vazio">
                <h3>Nenhum curso disponível</h3>
                <p>No momento não há novos cursos abertos para inscrição.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection