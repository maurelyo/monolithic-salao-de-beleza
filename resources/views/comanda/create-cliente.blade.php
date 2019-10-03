<form id="comanda-create" class="col s12" method="POST"
      action="{{ isset($comanda) ? route('comanda.update', $comanda) : route('comanda.store') }}">
    @csrf
    @if(isset($comanda))
        @method('PUT')
    @endif
    <div class="row">
        <div class="input-field col s12 m7">
            <select class="js-states browser-default" tabindex="-1"
                    id="id_cliente_cadastrado" name="id_cliente_cadastrado" style="width: 100% !important">
                <option value="">Selecione</option>
                @foreach($clientesSelect as $clienteSelect)
                    @if(isset($comanda) && isset($comanda->id_cliente) && $comanda->id_cliente == $clienteSelect->id_cliente)
                        <option selected="selected" value="{{ $clienteSelect->id_cliente }}">{{ $clienteSelect->no_cliente }}
                            - {{ $clienteSelect->nu_telefone }}</option>
                    @elseif(!isset($comanda) && Request::input('id_cliente') && Request::input('id_cliente') == $clienteSelect->id_cliente))
                        <option selected="selected" value="{{ Request::input('id_cliente') }}">{{ $clienteSelect->no_cliente }}
                            - {{ $clienteSelect->nu_telefone }}</option>
                    @else
                        <option value="{{ $clienteSelect->id_cliente }}">{{ $clienteSelect->no_cliente }}
                            - {{ $clienteSelect->nu_telefone }}</option>
                    @endif
                @endforeach
            </select>
            @if ($errors->has('no_cliente_cadastrado'))
            <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('no_cliente_cadastrado') }}</strong>
            </span>
            @endif
        </div>
        <div class="input-field col s12 m5 m-t-md">
            <a id="btn-limpar-cliente-select"
               class="waves-effect waves-grey btn-flat grey-text text-darken-1 m-l-n-md">Limpar</a>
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
    @include('cliente.create-form')
    <div class="row">
        <div class="col s12 right-align m-t-sm">
            <button type="submit" class="waves-effect waves-light btn">
                @if(isset($comanda))
                    Atualizar
                @else
                    Abrir comanda
                @endif
            </button>
        </div>
    </div>
</form>