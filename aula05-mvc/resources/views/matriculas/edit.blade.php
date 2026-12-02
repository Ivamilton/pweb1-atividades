@extends('layouts.app')

@section('titulo', 'Editar matrícula')

@section('conteudo')
    <div class="page-header">
        <div>
            <h2>Editar Matrícula</h2>
            <p class="page-subtitle">Atualize os dados cadastrais e o plano contratado.</p>
        </div>
    </div>

    <div class="form-card">
        @include('matriculas._form', [
            'action' => route('matriculas.update', $indice),
            'metodo' => 'PUT',
            'botao' => 'Salvar Alterações',
        ])
    </div>
@endsection
