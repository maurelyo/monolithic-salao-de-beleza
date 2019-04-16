@extends('layouts.app')

@section('content')
    <body class="signin-page">
        <div class="mn-content valign-wrapper">
            <main class="container">
                <div class="row">
                    <div class="col s12 m8 offset-m2 l6 offset-l3">
                        <div class="card white darken-1">
                            <div class="card-content">
                                <div class="row">
                                    <div class="col s12 center-align">
                                        <img src="{{ asset('images/bibinails.png') }}" alt="" width="220px">
                                    </div>
                                </div>
                                <div class="row">
                                    <form class="col s12" method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="input-field col s12">
                                            <input id="email" type="email"
                                                   class="validate form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                   name="email" value="{{ old('email') }}" required autofocus>
                                            <label for="email">{{ __('E-mail') }}</label>
                                            @if ($errors->has('email'))
                                                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('email') }}</strong>
                                                    </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <input id="password" type="password"
                                                   class="validate form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                                   name="password" required>
                                            <label for="password">{{ __('Senha') }}</label>
                                            @if ($errors->has('password'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('password') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            @if (Route::has('password.request'))
                                                <span class="badge m-t-n-xs">
                                                    <small>
                                                        <a href="{{ route('password.request') }}">
                                                            Esqueceu a senha?
                                                        </a>
                                                    </small>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col s12 right-align">
                                            @if (Route::has('register'))
                                                {{--<a class="waves-effect waves-grey btn-flat m-t-xxl"--}}
                                                   {{--href="{{ route('register') }}">--}}
                                                    {{--Cadastre-se--}}
                                                {{--</a>--}}
                                            @endif
                                            <button type="submit" class="waves-effect waves-light btn m-t-xxl">
                                                Prosseguir
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </body>
    {{--<div class="form-group row">--}}
    {{--<div class="col-md-6 offset-md-4">--}}
    {{--<div class="form-check">--}}
    {{--<input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>--}}

    {{--<label class="form-check-label" for="remember">--}}
    {{--{{ __('Remember Me') }}--}}
    {{--</label>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
@endsection
