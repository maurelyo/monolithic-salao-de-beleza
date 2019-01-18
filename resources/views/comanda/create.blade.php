@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="middle-content">
            <div class="row">
                <div class="col s12 m12 l10">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-options">
                                <ul>
                                    <li>
                                        @if (Route::has('comanda.index'))
                                            <a href="{{ route('comanda.index') }}" class="tooltipped"
                                               data-position="bottom" data-tooltip="Fechar">
                                                <i class="material-icons">close</i>
                                            </a>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                            <span class="card-title">Nova comanda
                            <span class="secondary-title">
                                Siga os passos a seguir para realizar uma venda.<br>
                            </span>
                        </span>
                            <div class="row">
                                <div class="col s12">
                                    <ul class="stepper">
                                        <li class="step active">
                                            <div id="step-um" class="step-title waves-effect"
                                                 data-step-label="OMG, they're so small and cute!">Cliente
                                            </div>
                                            <div class="step-content">
                                                {{--<form id="comanda-cliente-create" method="POST"--}}
                                                      {{--action="{{ route('comanda.store') }}">--}}
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col s12">
                                                            {{--<i class="material-icons prefix">contacts</i>--}}
                                                            <label for="id_cliente">Cliente</label>
                                                            <input id="id_cliente" type="text" maxlength="200"
                                                                   class="autocomplete form-control{{ $errors->has('id_cliente') ? ' is-invalid' : '' }}"
                                                                   data-length="200" name="id_cliente" value="{{ old('id_cliente') }}"
                                                                   required>
                                                            @if ($errors->has('id_cliente'))
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $errors->first('id_cliente') }}</strong>
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    {{--@if (Route::has('cliente.create'))--}}
                                                        {{--<a href="{{ route('cliente.create') }}"--}}
                                                           {{--class="btn waves-effect waves-light tooltipped"--}}
                                                           {{--data-position="bottom" data-tooltip="Fechar">--}}
                                                            {{--<i class="material-icons left">person_add</i>--}}
                                                            {{--Novo--}}
                                                        {{--</a>--}}
                                                    {{--@endif--}}
                                                {{--</form>--}}
                                                <div class="step-actions">
                                                    <!-- Here goes your actions buttons -->
                                                    <button class="waves-effect waves-dark btn next-step">CONTINUAR</button>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="step">
                                            <div class="step-title waves-effect"
                                                 data-step-label="OMG, they're so small and cute!">Serviços & Produtos
                                            </div>
                                            <div class="step-content">
                                                <!-- Your step content goes here (like inputs or so) -->
                                                <div class="step-actions">
                                                    <!-- Here goes your actions buttons -->
                                                    <button class="waves-effect waves-dark btn next-step">CONTINUAR
                                                    </button>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="step">
                                            <div class="step-title waves-effect"
                                                 data-step-label="OMG, they're so small and cute!">Pagamento
                                            </div>
                                            <div class="step-content">
                                                <!-- Your step content goes here (like inputs or so) -->
                                                <div class="step-actions">
                                                    <!-- Here goes your actions buttons -->
                                                    <button class="waves-effect waves-dark btn next-step">SALVAR
                                                    </button>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="inner-sidebar">
            <span class="inner-sidebar-title">Dica importante:</span>
            <div class="message-author text-justify">
                Houve alteração dos serviços ou produtos? Fique tranquila!<br>
                Você poderá voltar aqui a qualquer momento através do menu "Comandas" -> "Hitórico de vendas".
            </div>
            <div class="inner-sidebar-divider"></div>
        </div>
        <link href="{{ asset('plugins/mstepper/mstepper.min.css') }}" rel="stylesheet">
        <script src="{{ asset('plugins/mstepper/mstepper.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('js/custom/comanda.create.js') }}" defer></script>
    </main>
@endsection