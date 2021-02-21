<div class="row">
    <div class="input-field col s12 m7">
        <select class="js-states browser-default" tabindex="-1"
                id="id_cliente_cadastrado" name="id_cliente_cadastrado" style="width: 100% !important">
            <option value="">Selecione</option>
            @foreach($clientes as $clienteSelect)
                @if((isset($evento) && isset($evento->id_cliente) && $evento->id_cliente == $clienteSelect->id_cliente) ||
                        old('id_cliente_cadastrado') == $clienteSelect->id_cliente)
                    <option selected="selected" value="{{ $clienteSelect->id_cliente }}">{{ $clienteSelect->no_cliente }}
                       @hasanyrole(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN . '|' . \App\Domain\PerfilEntity::NO_PERFIL_SECRETARIA) - {{ $clienteSelect->nu_telefone }} @endhasanyrole</option>
                @else
                    <option value="{{ $clienteSelect->id_cliente }}">{{ $clienteSelect->no_cliente }}
                        @hasanyrole(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN . '|' . \App\Domain\PerfilEntity::NO_PERFIL_SECRETARIA) - {{ $clienteSelect->nu_telefone }}@endhasanyrole</option>
                @endif
            @endforeach
        </select>
        @if ($errors->has('id_cliente_cadastrado'))
            <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('id_cliente_cadastrado') }}</strong>
            </span>
        @endif
    </div>
    <div class="input-field col s6 m4 m-t-md">
        <a id="btn-limpar-cliente-select"
           class="waves-effect waves-grey btn-flat grey-text text-darken-1 m-l-n-md">
            Limpar
        </a>
    </div>
    <div class="input-field col s6 m1 right-align">
        <a id="btn-add-cliente" type="submit" class="waves-effect waves-light btn-floating green lighten-1 tooltipped"
           onclick="$(this).hide(); $('#form-cadastrar-cliente').show(); $('#btn-cancel-add-cliente').show();"
           data-position="bottom" data-tooltip="Criar cliente">
            <i class="material-icons">person_add</i>
        </a>
        <a id="btn-cancel-add-cliente" type="submit" class="waves-effect waves-light btn-floating red lighten-3 tooltipped"
           onclick="$(this).hide(); $('#form-cadastrar-cliente').hide(); $('#btn-add-cliente').show();"
           data-position="bottom" data-tooltip="Cancelar" style="display: none">
            <i class="material-icons">person_add_disabled</i>
        </a>
    </div>
</div>
<div class="row">
    <div class="col s12">
        <div class="divider"></div>
    </div>
</div>
<div class="row">
    <div class="col s12">
        <span class="secondary-title">Caso não encontre o cliente desejado, você pode cadastrá-lo agora!</span>
    </div>
</div>
<div id="form-cadastrar-cliente" style="display: none">
    @include('cliente.create-form')
</div>