@extends('layouts.app')

@section('titulo', 'Detalhes da matrícula')

@section('conteudo')
    @php($tipoPlano = strtolower($aluno->getPlano()->getTipo()))
    <div class="page-header">
        <div>
            <h2>Prontuário do Aluno</h2>
            <p class="page-subtitle">Detalhes do contrato e da rotina semanal.</p>
        </div>
        <a href="{{ route('matriculas.index') }}" class="btn btn-primary">Voltar aos Alunos</a>
    </div>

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

        @if (count($aluno->getTreinos()) > 0)
            <div class="treinos-section-title">Rotina Semanal de Exercícios</div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Sessão / Grupamento</th>
                            <th>Dia da Semana</th>
                            <th>Duração Estimada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aluno->getTreinos() as $treino)
                            <tr>
                                <td><strong>{{ $treino->getNome() }}</strong></td>
                                <td><span class="badge badge-day">{{ ucfirst($treino->getDiaSemana()) }}</span></td>
                                <td>{{ $treino->getDuracaoMinutos() }} min</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="empty-note">Nenhum treino vinculado a este aluno ainda.</p>
        @endif
    </div>
@endsection
