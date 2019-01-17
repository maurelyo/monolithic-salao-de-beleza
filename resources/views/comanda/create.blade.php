@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Nova Comanda</div>
            </div>
            <div class="col s12 m12 l8">
                <div class="card">
                    <div class="card-content">
                        <div class="row">
                            <form id="comanda-cliente-create" class="col s12" method="POST"
                                  action="{{ route('comanda.store') }}">
                                @csrf
                                <div class="input-field col s12 m10">
                                    <i class="material-icons prefix">contacts</i>
                                    <label for="id_cliente">Cliente</label>
                                    <input id="id_cliente" type="text" maxlength="200"
                                           class="autocomplete validate form-control{{ $errors->has('id_cliente') ? ' is-invalid' : '' }}"
                                           data-length="200"
                                           name="id_cliente" value="{{ old('id_cliente') }}" required autofocus>
                                    @if ($errors->has('id_cliente'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('id_cliente') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="input-field col s12 m2 center-align">
                                    @if (Route::has('cliente.create'))
                                        <a href="{{ route('cliente.create') }}" class="btn waves-effect waves-light tooltipped"
                                           data-position="bottom" data-tooltip="Fechar">
                                            <i class="material-icons left">person_add</i>
                                            Novo
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Serviços<span class="secondary-title">O campo CNPJ é opcional</span></span>
                        <div class="row">
                            <form id="comanda-servico-create" class="col s12" method="POST"
                                  action="{{ route('comanda.store') }}">
                                @csrf
                                <div class="input-field col s12 m5">
                                    <i class="material-icons prefix">category</i>
                                    <label for="id_servico">Serviço</label>
                                    <input id="id_servico" type="text" maxlength="200"
                                           class="autocomplete validate form-control{{ $errors->has('id_servico') ? ' is-invalid' : '' }}"
                                           data-length="200"
                                           name="id_servico" value="{{ old('id_servico') }}" required>
                                    @if ($errors->has('id_servico'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('id_servico') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="input-field col s12 m5">
                                    <i class="material-icons prefix">group</i>
                                    <label for="id_profissional">Profissional</label>
                                    <input id="id_profissional" type="text" maxlength="200"
                                           class="autocomplete validate form-control{{ $errors->has('id_profissional') ? ' is-invalid' : '' }}"
                                           data-length="200"
                                           name="id_profissional" value="{{ old('id_profissional') }}" required>
                                    @if ($errors->has('id_profissional'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('id_profissional') }}</strong>
                                        </span>
                                    @endif
                                </div>
                                <div class="input-field col s12 m2">
                                    Quantidade
                                </div>
                                <div class="col s12 right-align m-t-sm">
                                    @if (Route::has('comanda.index'))
                                        <a class="waves-effect waves-grey btn-flat"
                                           href="{{ route('comanda.index') }}">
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
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Produtos<span class="secondary-title">O campo CNPJ é opcional</span></span>
                        <div class="row">
                            <form id="comanda-produto-create" class="col s12" method="POST"
                                  action="{{ route('comanda.store') }}">
                                @csrf
                                <div class="col s12 right-align m-t-sm">
                                    @if (Route::has('comanda.index'))
                                        <a class="waves-effect waves-grey btn-flat"
                                           href="{{ route('comanda.index') }}">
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
            <div class="col s12 m12 l4">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Pagamentos</span>
                        <div class="row">
                            <form id="comanda-create" class="col s12" method="POST"
                                  action="{{ route('comanda.store') }}">
                                @csrf
                                <div class="input-field col s12 m5">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">cake</i>
                                            <label for="dt_nascimento">Data de nascimento</label>
                                            <input id="dt_nascimento" type="text"
                                                   class="validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}"
                                                   name="dt_nascimento" value="{{ old('dt_nascimento') }}" required>
                                            @if ($errors->has('dt_nascimento'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('dt_nascimento') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">phone</i>
                                            <label for="nu_telefone">Celular</label>
                                            <input id="nu_telefone" type="text"
                                                   class="validate form-control{{ $errors->has('nu_telefone') ? ' is-invalid' : '' }}"
                                                   name="nu_telefone" value="{{ old('nu_telefone') }}" required>
                                            @if ($errors->has('nu_telefone'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('nu_telefone') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s12">
                                                <i class="material-icons prefix">credit_card</i>
                                                <label for="co_cnpj">CNPJ</label>
                                                <input id="co_cnpj" type="text"
                                                       class="validate form-control{{ $errors->has('co_cnpj') ? ' is-invalid' : '' }}"
                                                       name="co_cnpj" value="{{ old('co_cnpj') }}" required>
                                                @if ($errors->has('co_cnpj'))
                                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('co_cnpj') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col s12 right-align m-t-sm">
                                    @if (Route::has('comanda.index'))
                                        <a class="waves-effect waves-grey btn-flat"
                                           href="{{ route('comanda.index') }}">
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
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-steps/jquery.steps.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('js/custom/comanda.create.js') }}" defer></script>
    </main>
@endsection