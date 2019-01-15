@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            {{--<div class="col s12">--}}
                {{--<div class="page-title">Novo cliente</div>--}}
            {{--</div>--}}
            <div class="col s12 m12 l8">
                <div class="card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li>
                                    @if (Route::has('cliente.index'))
                                        <a href="{{ route('cliente.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Fechar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <span class="card-title">Novo cliente<span class="secondary-title">Todos os campos são de preenchimento obrigatório</span></span>
                        <div class="row">
                            <form id="cliente-create" class="col s12" method="POST" action="{{ route('cliente.store') }}">
                                @csrf
                                <div class="input-field col s12 m7">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">assignment_ind</i>
                                            <input id="no_cliente" name="no_cliente" type="text"
                                                   maxlength="200"
                                                   class="required validate form-control{{ $errors->has('no_cliente') ? ' is-invalid' : '' }}" data-length="200" required>
                                            <label for="no_cliente">Nome completo</label>
                                            @if ($errors->has('no_cliente'))
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('no_cliente') }}</strong>
                                                    </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">alternate_email</i>
                                            <input id="no_email" name="no_email" type="email"
                                                   maxlength="150"
                                                   class="required validate form-control{{ $errors->has('no_email') ? ' is-invalid' : '' }}" required>
                                            <label for="no_email">E-mail</label>
                                            @if ($errors->has('no_email'))
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('no_email') }}</strong>
                                                    </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="input-field col s12 m5">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">cake</i>
                                            <input id="dt_nascimento" name="dt_nascimento" type="text"
                                                   class="required validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}"
                                                   value="{{ old('dt_nascimento') }}" required>
                                            <label for="dt_nascimento">Data de nascimento</label>
                                            @if ($errors->has('dt_nascimento'))
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('dt_nascimento') }}</strong>
                                                    </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">phone</i>
                                            <input id="nu_telefone" name="nu_telefone" type="tel"
                                                   class="rrequired validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}" required>
                                            <label for="nu_telefone">Celular</label>
                                            @if ($errors->has('nu_telefone'))
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('nu_telefone') }}</strong>
                                                    </span>
                                            @endif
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
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-steps/jquery.steps.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('js/custom/cliente.create.js') }}" defer></script>
    </main>
@endsection