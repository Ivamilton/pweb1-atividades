@extends('layouts.app')

@section('titulo', 'Nova matrícula')

@section('conteudo')
    <div class="page-header">
        <div>
            <h2>Matrícula de Novo Aluno</h2>
            <p class="page-subtitle">Preencha os dados cadastrais e selecione o plano de adesão desejado.</p>
        </div>
    </div>

    <div class="form-card">
        @include('matriculas._form', [
            'action' => route('matriculas.store'),
            'metodo' => null,
            'aluno' => null,
            'botao' => 'Concluir Cadastro',
        ])
    </div>
@endsection
