<div class="row">
    <form id="comanda-pagamento-create" class="col s12" method="POST"
          action="{{ route('comanda_pagamento.store', $comanda) }}">
        @csrf
        <div class="input-field col s12 m5">
            <select class="js-states browser-default" tabindex="-1"
                    id="id_tipo_pagamento" name="id_tipo_pagamento">
                <option value="">Selecione</option>
                @foreach($tipoPagamentos as $tipoPagamento)
                    <option value="{{ $tipoPagamento->id_tipo_pagamento }}">{{ $tipoPagamento->no_tipo_pagamento }}</option>
                @endforeach
            </select>
            @if ($errors->has('id_tipo_pagamento'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('id_tipo_pagamento') }}</strong>
                </span>
            @endif
        </div>
        <div class="input-field col s12 m4">
            <label for="vl_pagamento">Valor</label>
            <input id="vl_pagamento" type="text" data-length="20" maxlength="20"
                   class="validate form-control{{ $errors->has('vl_pagamento') ? ' is-invalid' : '' }}"
                   name="vl_pagamento"
                   value="{{ old('vl_pagamento') }}">
            @if ($errors->has('vl_pagamento'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('vl_pagamento') }}</strong>
                </span>
            @endif
        </div>
        <div class="input-field col s12 m1">
            <button type="submit"
                    class="waves-effect waves-light btn btn-floating tooltipped"
                    data-position="bottom" data-tooltip="Adicionar">
                <i class="material-icons right">add</i>
            </button>
        </div>
    </form>
</div>
<div class="row">
    <div class="divider"></div>
</div>
<div class="row">
    <div class="col s12">
        <table id="comanda-pagamento-index" class="display responsive-table highlight">
            <thead>
            <tr>
                <th>Serviço</th>
                <th>Quantidade</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($comandaPagamentos as $comandaPagamento)
                <tr>
                    <td>{{ $comandaPagamento->no_tipo_pagamento }}</td>
                    <td>{{ $comandaPagamento->vl_pagamento }}</td>
                    <td>
                        @if (Route::has('comanda_pagamento.destroy') && isset($comanda) && isset($comandaPagamento))
                            <a class="waves-effect waves-red btn-flat btn-floating tooltipped btn-small"
                               data-position="bottom" data-tooltip="Remover"
                               href="{{ route('comanda_pagamento.destroy', [$comanda, $comandaPagamento]) }}">
                                <i class="material-icons grey-text">remove_circle</i>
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
           href="{{ route('comanda.edit', [$comanda, 'tab_active' => 'tab-produto']) }}">
            <i class="material-icons left">arrow_back</i>
            Anterior
        </a>
    @endif
</div>
<div class="col s12 m6 right-align m-t-sm">
    @if (Route::has('comanda.edit') && isset($comanda))
        <a class="waves-effect waves-light btn"
           href="{{ route('comanda.index') }}">
            <i class="material-icons right">arrow_forward</i>
            Finalizar comanda
        </a>
    @endif
</div>