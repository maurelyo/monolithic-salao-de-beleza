@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Nova comanda</div>
            </div>
            <div class="col s12 m12 l8">
                <div class="card">
                    <ul class="tabs">
                        <li class="tab col s3"><a href="#tab-cliente">1. Cliente</a></li>
                        <li class="tab col s3 disabled"><a href="#tab-servicos">2. Serviços</a></li>
                        <li class="tab col s3 disabled"><a href="#tab-produtos">3. Produtos</a></li>
                        <li class="tab col s3 disabled"><a href="#tab-pagamento">4. Pagamento</a></li>
                    </ul>
                    <div class="card-content">
                        <div class="row">
                            <div id="tab-cliente" class="col s12">
                                <form id="comanda-create" class="col s12" method="POST" action="{{ route('comanda.store') }}">
                                    <div class="input-field col s12 m7">
                                        <div class="row">
                                            <div class="input-field col s12">
                                                {{--<i class="material-icons prefix">contacts</i>--}}
                                                <select class="js-states browser-default" tabindex="-1"
                                                        id="id_cliente_cadastrado" name="id_cliente_cadastrado">
                                                    <option value="">Selecione</option>
                                                    @forelse($clientes as $cliente)
                                                        <option value="{{ $cliente->id_cliente }}">{{ $cliente->no_cliente }}</option>
                                                    @empty
                                                        <option value="">Nenhum cliente cadastrado</option>
                                                    @endforelse
                                                </select>
                                                @if ($errors->has('no_cliente_cadastrado'))
                                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('no_cliente_cadastrado') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col s12">
                                        <div class="divider"></div>
                                    </div>
                                    <div class="col s12">
                                        <span class="secondary-title">Caso não encontre o cliente desejado, você pode cadastrá-lo agora!</span>
                                    </div>
                                    @include('cliente.create-form')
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
                                            Serviços
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div id="tab-servicos" class="col s12">Test 2</div>
                            <div id="tab-produtos" class="col s12">Test 3</div>
                            <div id="tab-pagamento" class="col s12">Test 4</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/comanda.create.js') }}" defer></script>
    </main>
@endsection