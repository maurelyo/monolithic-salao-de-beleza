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
                                <span class="card-title">Redefinição de senha</span>
                                <div class="row">
                                    <form class="col s12" method="POST" action="{{ route('password.update') }}">
                                        @csrf

                                        <input type="hidden" name="token" value="{{ $token }}">

                                        <div class="input-field col s12">
                                            <label for="email">E-mail</label>

                                            <input id="email" type="email"
                                                   class="validate form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                   name="email" value="{{ $email ?? old('email') }}" required autofocus>

                                            @if ($errors->has('email'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="input-field col s12">
                                            <label for="password">Nova senha</label>

                                            <input id="password" type="password"
                                                   class="validate form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                                   name="password" required>

                                            @if ($errors->has('password'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('password') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="input-field col s12">
                                            <label for="password-confirm">Confirme sua nova senha</label>

                                            <input id="password-confirm" type="password" class="validate form-control"
                                                   name="password_confirmation" required>
                                        </div>

                                        <div class="col s12 right-align m-t-sm">
                                            @if (Route::has('login'))
                                                <a class="waves-effect waves-grey btn-flat hide-on-small-only"
                                                   href="{{ route('login') }}">
                                                    Cancelar
                                                </a>
                                            @endif
                                            <button type="submit" class="btn btn-primary">
                                                Prosseguir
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
    </div>
    </body>
@endsection
