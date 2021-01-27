<div class="row">
    <form id="comanda-produto-create" class="col s12" method="POST"
          action="{{ route('comanda_produto.store', $comanda) }}">
        @csrf
        <div class="input-field col s12 m10">
            <select class="js-states browser-default" tabindex="-1"
                    id="id_produto" name="id_produto" style="width: 100% !important">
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
        <div class="input-field col s6 m1">
            <label for="nu_quantidade">Qtde.</label>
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
        <div class="input-field col s6 m1 right-align">
            @if (Route::has('comanda_produto.store') && auth()->user()->can('ComandaProdutoController@store'))
                <button type="submit" class="waves-effect waves-light btn-floating green lighten-1 tooltipped"
                        data-position="bottom" data-tooltip="Adicionar">
                    <i class="material-icons">add</i>
                </button>
            @endif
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
                <th>Descrição</th>
                <th class="right-align">Quantidade</th>
                <th class="fixed-width-action"></th>
            </tr>
            </thead>
            <tbody>
            @forelse($comandaProdutos as $comandaProduto)
                <tr>
                    <td>{{ $comandaProduto->no_produto }}</td>
                    <td class="right-align">{{ $comandaProduto->nu_quantidade }}</td>
                    <td class="right-align">
                        @if (Route::has('comanda_produto.destroy') 
                            && isset($comanda) 
                            && isset($comandaProduto) 
                            && auth()->user()->can('ComandaProdutoController@destroy')
                        )
                            <a class="waves-effect waves-light btn-flat btn-floating tooltipped btn-small"
                               data-position="bottom" data-tooltip="Remover"
                               href="{{ route('comanda_produto.destroy', [$comanda, $comandaProduto]) }}">
                                <i class="material-icons grey-text">close</i>
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="center-align red-text text-lighten-3">Nenhum produto adicionado</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>