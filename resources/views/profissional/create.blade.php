@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Novo profissional</div>
            </div>
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <div class="wizard-content">
                            <div class="row">
                                <form id="profissional-create" class="col s12" method="POST" action="{{ route('profissional.store') }}">
                                    @csrf
                                    <div class="input-field col m6">
                                        <div class="row">
                                            <div class="input-field col s12">
                                                <i class="material-icons prefix">assignment_ind</i>
                                                <input id="name" name="name" type="text"
                                                       maxlength="200"
                                                       class="required validate form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" data-length="200" required>
                                                <label for="name">Nome completo</label>
                                                @if ($errors->has('name'))
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('name') }}</strong>
                                                        </span>
                                                @endif
                                            </div>
                                            </div>
                                            <div class="input-field col s12">
                                                <i class="material-icons prefix">alternate_email</i>
                                                <input id="email" name="email" type="email"
                                                       maxlength="150"
                                                       class="required validate form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" required>
                                                <label for="email">E-mail</label>
                                                @if ($errors->has('email'))
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('email') }}</strong>
                                                        </span>
                                                @endif
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input-field col m6">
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
                                                       class="required validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}" required>
                                                <label for="nu_telefone">Celular</label>
                                                @if ($errors->has('nu_telefone'))
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('nu_telefone') }}</strong>
                                                        </span>
                                                @endif
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col s12 right-align m-t-sm">
                                        @if (Route::has('profissional.index'))
                                            <a class="waves-effect waves-grey btn-flat"
                                               href="{{ route('profissional.index') }}">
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
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('js/custom/profissional.create.js') }}" defer></script>
    </main>
@endsection