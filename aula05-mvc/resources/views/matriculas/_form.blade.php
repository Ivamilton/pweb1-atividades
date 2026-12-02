<form method="POST" action="{{ $action }}">
    @csrf
    @if ($metodo)
        @method($metodo)
    @endif

    <div class="form-group">
        <label for="nome">Nome completo:</label>
        <input type="text" id="nome" name="nome" value="{{ old('nome', $aluno?->getNome()) }}" placeholder="Exemplo: João da Silva">
    </div>
    @error('nome')
        <p class="field-error">{{ $message }}</p>
    @enderror

    <div class="form-group">
        <label for="cpf">
            CPF (Cadastro de Pessoa Física):
            <span class="label-hint">(11 dígitos numéricos)</span>
        </label>
        <input type="text" id="cpf" name="cpf" value="{{ old('cpf', $aluno?->getCpf()) }}" placeholder="000.000.000-00">
    </div>
    @error('cpf')
        <p class="field-error">{{ $message }}</p>
    @enderror

    <div class="form-group">
        <label for="tipo_plano">Modalidade de Plano Contratado:</label>
        <select id="tipo_plano" name="tipo_plano">
            <option value="mensal" @selected(old('tipo_plano', $tipoPlano) === 'mensal')>Plano Mensal — R$ 89,90 / mês</option>
            <option value="trimestral" @selected(old('tipo_plano', $tipoPlano) === 'trimestral')>Plano Trimestral — R$ 269,73 (10% de desconto)</option>
            <option value="anual" @selected(old('tipo_plano', $tipoPlano) === 'anual')>Plano Anual — R$ 1.151,04 (20% de desconto)</option>
        </select>
    </div>
    @error('tipo_plano')
        <p class="field-error">{{ $message }}</p>
    @enderror

    <div class="form-actions">
        <a href="{{ route('matriculas.index') }}" class="btn btn-cancel">Cancelar</a>
        <button type="submit" class="btn btn-primary">{{ $botao }}</button>
    </div>
</form>
