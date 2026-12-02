<form method="POST" action="{{ $action }}" class="formulario">
    @csrf
    @if ($metodo)
        @method($metodo)
    @endif

    <label for="nome">Nome do aluno</label>
    <input id="nome" name="nome" value="{{ old('nome', $aluno?->getNome()) }}">
    @error('nome')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="cpf">CPF (11 dígitos, com ou sem pontuação)</label>
    <input id="cpf" name="cpf" value="{{ old('cpf', $aluno?->getCpf()) }}">
    @error('cpf')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="tipo_plano">Plano</label>
    <select id="tipo_plano" name="tipo_plano">
        <option value="mensal" @selected(old('tipo_plano', $tipoPlano) === 'mensal')>Mensal</option>
        <option value="trimestral" @selected(old('tipo_plano', $tipoPlano) === 'trimestral')>Trimestral</option>
        <option value="anual" @selected(old('tipo_plano', $tipoPlano) === 'anual')>Anual</option>
    </select>
    @error('tipo_plano')
        <p class="erro">{{ $message }}</p>
    @enderror

    <button class="botao" type="submit">{{ $botao }}</button>
</form>
