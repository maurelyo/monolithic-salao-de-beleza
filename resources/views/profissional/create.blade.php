@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l10">
                <div class="card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li>
                                    @if (Route::has('profissional.index'))
                                        <a href="{{ route('profissional.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Cancelar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="row">
                            <span class="card-title">Criar profissional</span>
                        </div>
                        <div class="row">
                            <form id="profissional-create" class="col s12" method="POST"
                                  action="{{ route('profissional.store') }}">
                                @csrf
                                <div class="input-field col s12 m7">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">supervised_user_circle</i>
                                            <select id="role" name="role">
                                                <option value="" disabled selected>Selecione o Perfil no sistema</option>
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('role'))
                                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('role') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="input-field col s12 m7">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">assignment_ind</i>
                                            <label for="name">Nome completo</label>
                                            <input id="name" type="text" maxlength="200"
                                                   class="validate form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                   data-length="200"
                                                   name="name" value="{{ old('name') }}" required autofocus>
                                            @if ($errors->has('name'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">alternate_email</i>
                                            <label for="email">E-mail</label>
                                            <input id="email" type="email"
                                                   maxlength="150"
                                                   class="validate form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                                   data-length="150"
                                                   name="email" value="{{ old('email') }}" required>
                                            @if ($errors->has('email'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12 m6">
                                            <i class="material-icons prefix">lock</i>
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
                                        <div class="input-field col s12 m6">
                                            <label for="password-confirm" class="validate">Confirme a senha</label>
                                            <input id="password-confirm" type="password" class="form-control"
                                                   name="password_confirmation" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-field col s12 m5">
                                    <div class="row">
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
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">cake</i>
                                            <label for="dt_nascimento">Aniversário</label>
                                            <input id="dt_nascimento" type="text"
                                                   class="validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}"
                                                   name="dt_nascimento" value="{{ old('dt_nascimento') }}" required>
                                            @if ($errors->has('dt_nascimento'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('dt_nascimento') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="row">
                                            <div class="input-field col s12">
                                                <i class="material-icons prefix">credit_card</i>
                                                <label for="co_cnpj">CNPJ (opcional)</label>
                                                <input id="co_cnpj" type="text"
                                                       class="validate form-control{{ $errors->has('co_cnpj') ? ' is-invalid' : '' }}"
                                                       name="co_cnpj" value="{{ old('co_cnpj') }}">
                                                @if ($errors->has('co_cnpj'))
                                                    <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('co_cnpj') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col s6 left-align m-t-sm">
                                    {{--@if (Route::has('profissional.index'))--}}
                                        {{--<a class="waves-effect waves-grey btn-flat"--}}
                                           {{--href="{{ route('profissional.index') }}">--}}
                                            {{--<i class="material-icons left">arrow_back</i>--}}
                                            {{--Voltar--}}
                                        {{--</a>--}}
                                    {{--@endif--}}
                                </div>
                                <div class="col s6 right-align m-t-sm">
                                    @if (Route::has('profissional.store'))
                                    <button type="submit" class="waves-effect waves-light btn">
                                        Cadastrar
                                    </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/profissional.create.js') }}" defer></script>
    </main>
@endsection