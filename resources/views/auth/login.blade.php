@extends('layouts.app')

@section('content')
    <body class="signin-page">
        <div class="loader-bg"></div>
        <div class="loader">
            <div class="preloader-wrapper big active">
                <div class="spinner-layer spinner-blue">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
                <div class="spinner-layer spinner-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
                <div class="spinner-layer spinner-yellow">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
                <div class="spinner-layer spinner-green">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="gap-patch">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mn-content valign-wrapper">
            <main class="mn-inner container">
                <div class="valign">
                    <div class="row">
                        <div class="col s12 m8 l5 offset-l4 offset-m2">
                            <div class="card white darken-1">
                                <div class="card-content">
                                    <div class="row">
                                        <div class="col s12 center-align"><img
                                                    src="{{ asset('images/bibi_grafite_small.png') }}" alt=""></div>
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
                                                @if (Route::has('password.request'))
                                                    {{--<span class="badge m-t-n-xs">--}}
                                                        {{--<small>--}}
                                                            {{--<a href="{{ route('password.request') }}">--}}
                                                                {{--Esqueceu a senha?--}}
                                                            {{--</a>--}}
                                                        {{--</small>--}}
                                                    {{--</span>--}}
                                                @endif
                                            </div>
                                            <div class="col s6 m-t-sm left-align cd-has-margins">
                                                @if (Route::has('register'))
                                                    <a class="waves-effect waves-grey btn-flat m-t-xxl"
                                                       href="{{ route('register') }}">
                                                        Cadastre-se
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="col s6 m-t-sm right-align cd-has-margins">
                                                <button type="submit" class="waves-effect waves-light btn teal m-t-xxl">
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
