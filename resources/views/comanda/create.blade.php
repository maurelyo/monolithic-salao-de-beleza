@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Nova comanda</div>
            </div>
            <div class="col s12 m12 l8">
                <div class="card">
                    <div class="card-content">
                        <div class="row">
                            <div class="col s12">
                                <ul class="tabs">
                                    <li class="tab col s3"><a href="#tab-cliente">Cliente</a></li>
                                    <li class="tab col s3 disabled"><a href="#tab-servicos">Serviços</a></li>
                                    <li class="tab col s3 disabled"><a href="#tab-produtos">Produtos</a></li>
                                    <li class="tab col s3 disabled"><a href="#tab-pagamento">Pagamento</a></li>
                                </ul>
                            </div>
                            <div id="tab-cliente" class="col s12">
                                <form id="cliente-create" class="col s12" method="POST" action="{{ route('cliente.store') }}">
                                    <div class="input-field col s12 m7">
                                        <div class="row">
                                            <div class="input-field col s12">
                                                <i class="material-icons prefix">contacts</i>
                                                <input type="text" id="autocomplete-input" class="autocomplete" autofocus>
                                                <label for="autocomplete-input">Selecione...</label>

                                                <div class="col s12">
                                                    <span class="secondary-title">Ou caso não encontre um cliente você pode cadastrá-lo agora!</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col s12">
                                        <div class="divider"></div>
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
        <script>
            let teste = @json($clientes);
        </script>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('js/custom/comanda.create.js') }}" defer></script>

    </main>
@endsection