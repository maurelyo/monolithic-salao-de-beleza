@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Novo cliente</div>
            </div>
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <div class="wizard-content">
                            <div class="row">
                                <form class="col s12" method="POST" action="{{ route('cliente.store') }}">
                                    @csrf
                                    <div class="input-field col m6">
                                        <div class="row">
                                            <div class="input-field col s12">
                                                <label for="no_cliente">Nome completo</label>
                                                <input id="no_cliente" name="no_cliente" type="text"
                                                       class="required validate" required>
                                            </div>
                                            <div class="input-field col s12">
                                                <label for="no_email">E-mail</label>
                                                <input id="no_email" name="no_email" type="email"
                                                       class="required validate" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input-field col m6">
                                        <div class="row">
                                            <div class="input-field col s12">
                                                <label for="dt_nascimento">Aniversário</label>
                                                <input id="dt_nascimento" name="dt_nascimento" type="text"
                                                       class="required" required>
                                            </div>
                                            <div class="input-field col s12">
                                                <label for="nu_telefone">Celular</label>
                                                <input id="nu_telefone" name="nu_telefone" type="tel"
                                                       class="required validate" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col s12 right-align m-t-sm">
                                        @if (Route::has('cliente.index'))
                                            <a class="waves-effect waves-grey btn-flat"
                                               href="{{ route('cliente.index') }}">
                                                <i class="material-icons left">arrow_back</i>
                                                Voltar
                                            </a>
                                        @endif
                                        <button type="submit" class="waves-effect waves-light btn">
                                            Cadastrar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-steps/jquery.steps.min.js') }}" defer></script>
        <script src="{{ asset('assets/js/pages/form-wizard.js') }}" defer></script>
    </main>
@endsection