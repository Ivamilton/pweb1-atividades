@extends('layouts.app')

@section('titulo', 'Matrículas')

@section('conteudo')
    <h1>Matrículas</h1>
    <p><a class="botao" href="{{ route('matriculas.create') }}">Nova matrícula</a></p>

    <div class="tabela-responsiva">
        <table>
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>CPF</th>
                    <th>Plano</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($matriculas as $indice => $aluno)
                    <tr>
                        <td>{{ $aluno->getNome() }}</td>
                        <td>{{ $aluno->getCpfFormatado() }}</td>
                        <td>{{ $aluno->getPlano()->getTipo() }}</td>
                        <td>
                            <a href="{{ route('matriculas.show', $indice) }}">Detalhes</a>
                            <a href="{{ route('matriculas.edit', $indice) }}">Editar</a>
                            <form method="POST" action="{{ route('matriculas.destroy', $indice) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Nenhuma matrícula cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
