@extends('layouts.app')

@section('content')

<body class="signin-page">
    <div class="mn-content valign-wrapper">
        <main class="mn-inner container ">
            <div class="valign">
                <div class="row">
                    <div class="col s12 m8 l6 offset-l3 offset-m2">
                        <div class="card white darken-1">
                            <div class="card-content ">
                                <span class="card-title">Redefina sua senha</span>
                                @if (session('status'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                @endif
                                <div class="row">
                                    <form class="col s12" method="POST" action="{{ route('password.email') }}">
                                        @csrf
                                        <div class="input-field col s12">
                                            <input id="email" type="email" class="validate form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required>
                                            <label for="email">E-mail</label>
                                            @if ($errors->has('email'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col s12 right-align m-t-sm">
                                            @if (Route::has('login'))
                                                <a class="waves-effect waves-grey btn-flat hide-on-small-only"
                                                   href="{{ route('login') }}">
                                                    Cancelar
                                                </a>
                                            @endif
                                            <button type="submit" class="waves-effect waves-light btn teal">
                                                Enviar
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
