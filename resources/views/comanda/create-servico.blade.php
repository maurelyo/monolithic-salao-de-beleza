<div class="row">
    <form id="comanda-servico-create" class="col s12" method="POST"
          action="{{ route('comanda_servico.store', $comanda) }}">
        @csrf
        <div class="input-field col s12 m5">
            <select class="js-states browser-default" tabindex="-1"
                    id="id_servico" name="id_servico" style="width: 100% !important">
                <option value="">Selecione</option>
                @foreach($servicos as $servico)
                    <option value="{{ $servico->id_servico }}">{{ $servico->no_servico }}</option>
                @endforeach
            </select>
            @if ($errors->has('id_servico'))
                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('id_servico') }}</strong>
                                                    </span>
            @endif
        </div>
        <div class="input-field col s12 m5">
            <select class="js-states browser-default" tabindex="-1"
                    id="id_profissional" name="id_profissional" style="width: 100% !important">
                <option value="">Selecione</option>
                @forelse($profissionals as $profissional)
                    <option value="{{ $profissional->id_profissional }}">{{ $profissional->usuario->name }}</option>
                @empty
                    <option value="">Nenhum profissional cadastrado</option>
                @endforelse
            </select>
            @if ($errors->has('id_profissional'))
                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('id_profissional') }}</strong>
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
            @if (Route::has('comanda_servico.store') && auth()->user()->can('ComandaServicoController@store'))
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
        <table id="comanda-servico-index" class="display responsive-table highlight">
            <thead>
                <tr>
                    <th>Descrição</th>
                    <th>Profissional que realizou o atendimento</th>
                    <th class="right-align">Quantidade</th>
                    <th class="fixed-width-action"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($comandaServicos as $comandaServico)
                    <tr>
                        <td>{{ $comandaServico->no_produto }}</td>
                        <td>{{ $comandaServico->no_profissional }}</td>
                        <td class="right-align">{{ $comandaServico->nu_quantidade }}</td>
                        <td class="right-align">
                            @if (Route::has('comanda_servico.destroy') 
                                && isset($comanda) 
                                && isset($comandaServico)
                                && auth()->user()->can('ComandaServicoController@destroy')
                            )
                                <a class="waves-effect waves-light btn-flat btn-floating tooltipped btn-small"
                                   data-position="bottom" data-tooltip="Remover"
                                   href="{{ route('comanda_servico.destroy', [$comanda, $comandaServico]) }}">
                                    <i class="material-icons grey-text">close</i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="center-align red-text text-lighten-3">Nenhum serviço adicionado</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>