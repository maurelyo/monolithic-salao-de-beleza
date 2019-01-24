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
                @foreach($clientes as $cliente)
                    @if(isset($comanda) && isset($comanda->id_cliente) && $comanda->id_cliente == $cliente->id_cliente)
                        <option selected="selected" value="{{ $cliente->id_cliente }}">{{ $cliente->no_cliente }}
                            - {{ $cliente->nu_telefone }}</option>
                    @else
                        <option value="{{ $cliente->id_cliente }}">{{ $cliente->no_cliente }}
                            - {{ $cliente->nu_telefone }}</option>
                    @endif
                @endforeach
            </select>
            @if ($errors->has('no_cliente_cadastrado'))
                <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('no_cliente_cadastrado') }}</strong>
            </span>
            @endif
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
        <div class="col s12 m6 left-align m-t-sm">
            @if (Route::has('comanda.index'))
                <a class="waves-effect waves-grey btn-flat"
                   href="{{ route('comanda.index') }}">
                    <i class="material-icons left">arrow_back</i>
                    Voltar
                </a>
            @endif
        </div>
        <div class="col s12 m6 right-align m-t-sm">
            <button type="submit" class="waves-effect waves-light btn">
                <i class="material-icons right">arrow_forward</i>
                Próximo
            </button>
        </div>
    </div>
</form>