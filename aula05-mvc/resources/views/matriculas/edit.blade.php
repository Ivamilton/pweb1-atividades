@extends('layouts.app')

@section('titulo', 'Editar matrícula')

@section('conteudo')
    <h1>Editar matrícula</h1>
    @include('matriculas._form', [
        'action' => route('matriculas.update', $indice),
        'metodo' => 'PUT',
        'botao' => 'Salvar alterações',
    ])
@endsection
