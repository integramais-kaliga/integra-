@extends('aluno.layout')

@section('titulo', 'Meu perfil')

@section('conteudo')

<div class="card perfil-aluno">

    <div class="avatar">👤</div>

    <h2>{{ $aluno->name }}</h2>

    <p>Aluno INTEGRA+</p>

    <div class="dados">

        <div>
            <strong>Nome completo</strong>
            <p>{{ $aluno->name }}</p>
        </div>

        <div>
            <strong>E-mail</strong>
            <p>{{ $aluno->email }}</p>
        </div>

        <div>
            <strong>Data de cadastro</strong>
            <p>
                {{ $aluno->created_at ? \Carbon\Carbon::parse($aluno->created_at)->format('d/m/Y') : 'Não informado' }}
            </p>
        </div>

    </div>

</div>

@endsection
