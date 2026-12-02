@extends('layouts.app')

@section('titulo', 'Planos')

@section('conteudo')
    <h1>Planos de treino</h1>
    <p>Escolha a duração que combina com seus objetivos.</p>
    <p><a class="botao" href="{{ route('produtos.create') }}">Cadastrar plano</a></p>

    <div class="tabela-responsiva">
        <table>
            <thead>
                <tr>
                    <th>Plano</th>
                    <th>Tipo</th>
                    <th>Preço mensal</th>
                    <th>Valor total</th>
                    <th>Duração</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produtos as $produto)
                    <tr>
                        <td>{{ $produto->getNome() }}</td>
                        <td>{{ $produto->getTipo() }}</td>
                        <td>R$ {{ number_format($produto->getPrecoBase(), 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($produto->calcularValorTotal(), 2, ',', '.') }}</td>
                        <td>{{ $produto->getDuracaoMeses() }} meses</td>
                        <td>
                            @if ($produto->getPrecoBase() > 30)
                                <span class="etiqueta">Destaque</span>
                            @endif
                            <a href="{{ route('produtos.show', $loop->index + 1) }}">Detalhes</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Nenhum plano cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
