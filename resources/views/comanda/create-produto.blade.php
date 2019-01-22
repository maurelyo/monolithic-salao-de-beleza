<div class="row">
    <form id="comanda-produto-create" class="col s12" method="POST"
          action="{{ route('comanda_produto.store', $comanda) }}">
        @csrf
        <div class="input-field col s2 m1 m-t-lg center-align">
            <i class="material-icons prefix">local_mall</i>
        </div>
        <div class="input-field col s10 m8">
            <select class="js-states browser-default" tabindex="-1"
                    id="id_produto" name="id_produto">
                <option value="">Selecione</option>
                @foreach($produtos as $produto)
                    <option value="{{ $produto->id_produto }}">{{ $produto->no_produto }}</option>
                @endforeach
            </select>
            @if ($errors->has('id_produto'))
                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('id_produto') }}</strong>
                                                    </span>
            @endif
        </div>
        <div class="input-field col s12 m1">
            <label for="nu_quantidade">Quantidade</label>
            <input id="nu_quantidade" type="number" data-length="20" maxlength="20"
                   class="validate form-control{{ $errors->has('nu_quantidade') ? ' is-invalid' : '' }}"
                   name="nu_quantidade"
                   value="{{ old('nu_quantidade') ? old('nu_quantidade') : 1 }}">
            @if ($errors->has('nu_quantidade'))
                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('nu_quantidade') }}</strong>
                                                    </span>
            @endif
        </div>
        <div class="input-field col s12 m2">
            <button type="submit"
                    class="waves-effect waves-light btn green lighten-1">
                Adicionar
            </button>
        </div>
    </form>
</div>
<div class="row">
    <div class="divider"></div>
</div>
<div class="row">
    <div class="col s12">
        <table id="comanda-produto-index" class="display responsive-table highlight table-border-bottom">
            <thead>
            <tr>
                <th>Serviço</th>
                <th class="center-align">Quantidade</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($comandaProdutos as $comandaProduto)
                <tr>
                    <td>{{ $comandaProduto->no_produto }}</td>
                    <td class="center-align">{{ $comandaProduto->nu_quantidade }}</td>
                    <td class="right-align">
                        @if (Route::has('comanda_produto.destroy') && isset($comanda) && isset($comandaProduto))
                            <a class="waves-effect waves-red btn-flat btn-floating tooltipped btn-small"
                               data-position="bottom" data-tooltip="Remover"
                               href="{{ route('comanda_produto.destroy', [$comanda, $comandaProduto]) }}">
                                <i class="material-icons grey-text">close</i>
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="col s12 m6 left-align m-t-sm">
    @if (Route::has('comanda.edit') && isset($comanda))
        <a class="waves-effect waves-grey btn-flat"
           href="{{ route('comanda.edit', [$comanda, 'tab_active' => 'tab-servico']) }}">
            <i class="material-icons left">arrow_back</i>
            Serviços
        </a>
    @endif
</div>
<div class="col s12 m6 right-align m-t-sm">
    @if (Route::has('comanda.edit') && isset($comanda))
        <a class="waves-effect waves-light btn"
           href="{{ route('comanda.edit', [$comanda, 'tab_active' => 'tab-pagamento']) }}">
            <i class="material-icons right">arrow_forward</i>
            Pagamento
        </a>
    @endif
</div>