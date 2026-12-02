@extends('layouts.app')

@section('titulo', 'Planos')

@section('conteudo')
    <h1>Planos de treino</h1>
    <p>Escolha a duração que combina com seus objetivos.</p>

    <div class="tabela-responsiva">
        <table>
            <thead>
                <tr>
                    <th>Plano</th>
                    <th>Valor mensal</th>
                    <th>Oferta</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produtos as $produto)
                    <tr>
                        <td>{{ $produto['nome'] }}</td>
                        <td>R$ {{ number_format($produto['preco'], 2, ',', '.') }}</td>
                        <td>
                            @if ($produto['preco'] > 30)
                                <span class="etiqueta">Destaque</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Nenhum plano cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
