@extends('layouts.app')

@section('titulo', 'Nova matrícula')

@section('conteudo')
    <h1>Nova matrícula</h1>
    @include('matriculas._form', [
        'action' => route('matriculas.store'),
        'metodo' => null,
        'aluno' => null,
        'botao' => 'Cadastrar aluno',
    ])
@endsection
