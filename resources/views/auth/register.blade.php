@extends('layouts.app')

@section('content')
<body class="signup-page">
    <div class="mn-content valign-wrapper">
        <main class="mn-inner container ">
            <div class="valign">
                <div class="row">
                    <div class="col s12 m6 l6 offset-l3 offset-m3">
                        <div class="card white darken-1">
                            <div class="card-content ">
                                <span class="card-title">Abra sua conta</span>
                                <div class="row">
                                    <form class="col s12" method="POST" action="{{ route('register') }}">
                                        @csrf
                                        <div class="input-field col s12">
                                            <label for="co_cnpj">CNPJ</label>
                                            <input id="co_cnpj" type="text" class="validate form-control{{ $errors->has('co_cnpj') ? ' is-invalid' : '' }}" name="co_cnpj" value="{{ old('co_cnpj') }}" required autofocus>
                                            @if ($errors->has('co_cnpj'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('co_cnpj') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <label for="name">Nome completo</label>
                                            <input id="name" type="text" class="validate form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name') }}" required>
                                            @if ($errors->has('name'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <label for="email">E-mail</label>
                                            <input id="email" type="email" class="validate form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required>
                                            @if ($errors->has('email'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12 m6">
                                            <label for="dt_nascimento">Data de nascimento</label>
                                            <input id="dt_nascimento" type="text" class="validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}" name="dt_nascimento" value="{{ old('dt_nascimento') }}" required>
                                            @if ($errors->has('dt_nascimento'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('dt_nascimento') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12 m6">
                                            <label for="nu_telefone">Celular</label>
                                            <input id="nu_telefone" type="text" class="validate form-control{{ $errors->has('nu_telefone') ? ' is-invalid' : '' }}" name="nu_telefone" value="{{ old('nu_telefone') }}" required>
                                            @if ($errors->has('nu_telefone'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('nu_telefone') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12 m6">
                                            <label for="password">Senha</label>
                                            <input id="password" type="password" class="validate form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>
                                            @if ($errors->has('password'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('password') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12 m6">
                                            <label for="password-confirm" class="validate">Confirme sua senha</label>
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                                        </div>
                                        <div class="col s6 left-align m-t-sm">
                                            @if (Route::has('login'))
                                                <a class="waves-effect waves-grey btn-flat"
                                                   href="{{ route('login') }}">
                                                    Cancelar
                                                </a>
                                            @endif
                                        </div>
                                        <div class="col s6 right-align m-t-sm">
                                            <button type="submit" class="waves-effect waves-light btn teal">
                                                Entrar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('js/custom/auth.register.js') }}" defer></script>
    </div>
</body>
@endsection
