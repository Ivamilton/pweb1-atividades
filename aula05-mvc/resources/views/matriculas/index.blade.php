@extends('layouts.app')

@section('titulo', 'Alunos')

@section('conteudo')
    <div class="page-header">
        <div>
            <h2>Prontuário de Alunos Matriculados</h2>
            <p class="page-subtitle">Consulta de contratos, carga horária e rotinas de treino.</p>
        </div>
        <a href="{{ route('matriculas.create') }}" class="btn btn-primary">Novo Cadastro</a>
    </div>

    @forelse ($matriculas as $indice => $aluno)
        @php($tipoPlano = strtolower($aluno->getPlano()->getTipo()))
        <div class="aluno-card">
            <div class="aluno-card-header">
                <div class="aluno-profile">
                    <div class="avatar-circle">{{ strtoupper(substr($aluno->getNome(), 0, 1)) }}</div>
                    <div class="aluno-info">
                        <h3>{{ $aluno->getNome() }}</h3>
                        <span>CPF: {{ $aluno->getCpfFormatado() }}</span>
                    </div>
                </div>
                <span class="badge badge-{{ $tipoPlano }}">Plano {{ $aluno->getPlano()->getTipo() }}</span>
            </div>

            <div class="aluno-meta-grid">
                <div class="meta-item">
                    <span>Valor do Contrato</span>
                    <strong>R$ {{ number_format($aluno->getPlano()->calcularValorTotal(), 2, ',', '.') }}</strong>
                </div>
                <div class="meta-item">
                    <span>Duração Contratual</span>
                    <strong>{{ $aluno->getPlano()->getDuracaoMeses() }} {{ $aluno->getPlano()->getDuracaoMeses() === 1 ? 'mês' : 'meses' }}</strong>
                </div>
                <div class="meta-item">
                    <span>Carga Horária Semanal</span>
                    <strong class="valor-mensal">{{ $aluno->calcularCargaHorariaSemanal() }} minutos</strong>
                </div>
                <div class="meta-item">
                    <span>Total de Sessões</span>
                    <strong>{{ count($aluno->getTreinos()) }} / 6 treinos</strong>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('matriculas.show', $indice) }}" class="btn btn-primary">Detalhes</a>
                <a href="{{ route('matriculas.edit', $indice) }}" class="btn btn-edit">Editar</a>
                <form method="POST" action="{{ route('matriculas.destroy', $indice) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Excluir</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                </svg>
            </div>
            <h3>Nenhum Aluno na Base</h3>
            <p>A carteira de alunos está vazia no momento. Cadastre o primeiro aluno para começar.</p>
            <a href="{{ route('matriculas.create') }}" class="btn btn-primary">Cadastrar Aluno</a>
        </div>
    @endforelse
@endsection
