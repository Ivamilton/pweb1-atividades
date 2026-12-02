@extends('layouts.app')

@section('titulo', 'Detalhes da matrícula')

@section('conteudo')
    <h1>{{ $aluno->getNome() }}</h1>
    <dl>
        <dt>CPF</dt>
        <dd>{{ $aluno->getCpfFormatado() }}</dd>
        <dt>Plano</dt>
        <dd>{{ $aluno->getPlano()->getTipo() }} — {{ $aluno->getPlano()->getNome() }}</dd>
        <dt>Valor total</dt>
        <dd>R$ {{ number_format($aluno->getPlano()->calcularValorTotal(), 2, ',', '.') }}</dd>
    </dl>
    <a href="{{ route('matriculas.index') }}">Voltar às matrículas</a>
@endsection
