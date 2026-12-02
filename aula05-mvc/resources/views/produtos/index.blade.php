@extends('layouts.app')

@section('titulo', 'Planos')

@section('conteudo')
    <div class="page-header">
        <div>
            <h2>Tabela Comparativa de Planos</h2>
            <p class="page-subtitle">Demonstração de polimorfismo: cada modalidade calcula seu valor e desconto.</p>
        </div>
        <a href="{{ route('produtos.create') }}" class="btn btn-primary">Cadastrar Plano</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Modalidade</th>
                    <th>Denominação</th>
                    <th>Vigência</th>
                    <th>Benefício</th>
                    <th>Valor Total</th>
                    <th>Custo Efetivo / Mês</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produtos as $produto)
                    <tr>
                        <td>
                            <span class="badge badge-{{ strtolower($produto->getTipo()) }}">
                                {{ $produto->getTipo() }}
                            </span>
                        </td>
                        <td><strong>{{ $produto->getNome() }}</strong></td>
                        <td>{{ $produto->getDuracaoMeses() }} {{ $produto->getDuracaoMeses() === 1 ? 'mês' : 'meses' }}</td>
                        <td>
                            @if ($produto->getTipo() === 'Trimestral')
                                <span class="badge badge-discount">10% de desconto</span>
                            @elseif ($produto->getTipo() === 'Anual')
                                <span class="badge badge-discount">20% de desconto</span>
                            @else
                                <span class="text-muted">Taxa padrão</span>
                            @endif
                            @if ($produto->getPrecoBase() > 30)
                                <span class="badge badge-discount">Destaque</span>
                            @endif
                        </td>
                        <td><strong>R$ {{ number_format($produto->calcularValorTotal(), 2, ',', '.') }}</strong></td>
                        <td class="valor-mensal">R$ {{ number_format($produto->calcularValorTotal() / $produto->getDuracaoMeses(), 2, ',', '.') }}</td>
                        <td><a href="{{ route('produtos.show', $loop->index + 1) }}" class="btn btn-primary">Detalhes</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <h3>Nenhum Plano Cadastrado</h3>
                                <p>A lista de planos está vazia no momento. Cadastre o primeiro plano para começar.</p>
                                <a href="{{ route('produtos.create') }}" class="btn btn-primary">Cadastrar Plano</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
