@extends('aluno.layout')

@section('titulo', 'Meus certificados')

@section('conteudo')

<div class="secao">

    <h2>Certificados Conquistados</h2>

    <div class="cards">

        @forelse($certificados as $certificado)

            <div class="card">
                <h3>{{ $certificado->nome }}</h3>
                <p>Curso: {{ $certificado->curso_nome ?? 'Curso Concluído' }}</p>
                <p>Código: <strong>{{ $certificado->codigo }}</strong></p>
                <p>Emitido em: {{ \Carbon\Carbon::parse($certificado->data_emissao)->format('d/m/Y') }}</p>
            </div>

        @empty

            <div class="vazio">
                <h3>Nenhum certificado ainda</h3>
                <p>Conclua os seus cursos para desbloquear os certificados.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection