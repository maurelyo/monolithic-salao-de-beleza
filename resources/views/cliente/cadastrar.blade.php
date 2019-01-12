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
                        <form id="cliente-cadastrar-form" action="#">
                            <section>
                                <div class="wizard-content">
                                    <div class="row">
                                        <div class="col m6">
                                            <div class="row">
                                                <div class="input-field col s12">
                                                    <label for="no_cliente">Nome completo</label>
                                                    <input id="no_cliente" name="no_cliente" type="text"
                                                           class="required validate">
                                                </div>
                                                <div class="input-field col s12">
                                                    <label for="email">E-mail</label>
                                                    <input id="email" name="email" type="email"
                                                           class="required validate">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col m6">
                                            <div class="row">
                                                <div class="input-field col s12">
                                                    <label for="dt_nascimento">Aniversário</label>
                                                    <input id="dt_nascimento" name="dt_nascimento" type="text"
                                                           class="required">
                                                </div>
                                                <div class="input-field col s12">
                                                    <label for="nu_telefone">Celular</label>
                                                    <input id="nu_telefone" name="nu_telefone" type="tel" class="required validate">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-steps/jquery.steps.min.js') }}" defer></script>
        <script src="{{ asset('assets/js/pages/form-wizard.js') }}" defer></script>
    </main>
@endsection