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
                                    @if (Route::has('agenda.index'))
                                        <a href="{{ route('agenda.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Cancelar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <span class="card-title">Criar encaixe</span>
                        <div class="row">
                            <form id="encaixe-create" class="col s12" method="POST"
                                  action="{{ isset($encaixe) ? route('encaixe.update', $encaixe) : route('encaixe.store') }}">
                                @csrf
                                @if(isset($encaixe))
                                    @method('PUT')
                                @endif
                                <div class="row">
                                    <div class="input-field col s12 m7">
                                        <select class="js-states browser-default" tabindex="-1"
                                                id="id_cliente_cadastrado" name="id_cliente_cadastrado" style="width: 100% !important">
                                            <option value="">Selecione</option>
                                            @foreach($clientes as $clienteSelect)
                                                @if(isset($comanda) && isset($comanda->id_cliente) && $comanda->id_cliente == $clienteSelect->id_cliente)
                                                    <option selected="selected" value="{{ $clienteSelect->id_cliente }}">{{ $clienteSelect->no_cliente }}
                                                        - {{ $clienteSelect->nu_telefone }}</option>
                                                @else
                                                    <option value="{{ $clienteSelect->id_cliente }}">{{ $clienteSelect->no_cliente }}
                                                        - {{ $clienteSelect->nu_telefone }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @if ($errors->has('no_cliente_cadastrado'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('no_cliente_cadastrado') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="input-field col s6 m4 m-t-md">
                                        <a id="btn-limpar-cliente-select"
                                           class="waves-effect waves-grey btn-flat grey-text text-darken-1 m-l-n-md">
                                            Limpar
                                        </a>
                                    </div>
                                    <div class="input-field col s6 m1 right-align">
                                        <a type="submit" class="waves-effect waves-light btn-floating green lighten-1 tooltipped"
                                           onclick="$('#form-cadastrar-cliente').show();"
                                           data-position="bottom" data-tooltip="Criar cliente">
                                            <i class="material-icons">person_add</i>
                                        </a>
                                    </div>
                                </div>
                                <div id="form-cadastrar-cliente" style="display: none">
                                    <div class="row">
                                        <div class="col s12">
                                            <span class="secondary-title">Caso não encontre a cliente desejada, você pode cadastrá-la agora!</span>
                                        </div>
                                    </div>
                                    @include('cliente.create-form')
                                </div>
                                <div class="row">
                                    <div class="col s12">
                                        <div class="divider"></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="input-field col s12 m7">
                                        <select class="js-states browser-default" tabindex="-1"
                                                id="id_servico" name="id_servico" style="width: 100% !important" required>
                                            <option value="">Selecione</option>
                                            @foreach($servicos as $servicoSelect)
                                                <option value="{{ $servicoSelect->id_servico }}">{{ $servicoSelect->no_servico }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('id_servico'))
                                            <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('id_servico') }}</strong>
                                                    </span>
                                        @endif
                                    </div>
                                    <div class="input-field col s12 m5">
                                        <label for="dt_encaixe">Data (opcional)</label>
                                        <input id="dt_encaixe" name="dt_encaixe" type="text" class="datepicker"
                                               value="{{ isset($encaixe->dt_encaixe) ? $encaixe->dt_encaixe->format('d/m/Y') : old('dt_encaixe') }}">
                                        @if ($errors->has('dt_encaixe'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('dt_encaixe') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="input-field col s12 m7">
                                        <select class="js-states browser-default" tabindex="-1"
                                                id="id_profissional" name="id_profissional" style="width: 100% !important">
                                            <option value="">Selecione</option>
                                            @foreach($profissionals as $profissionalSelect)
                                                <option value="{{ $profissionalSelect->id_profissional }}">{{ $profissionalSelect->user->name }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('id_profissional'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('id_profissional') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="input-field col s12 m5">
                                        <div class="switch m-b-md">
                                            <label>
                                                <input id="in_profissional_flexivel" name="in_profissional_flexivel"
                                                       type="checkbox"
                                                        {{ isset($encaixe->in_profissional_flexivel) ? $encaixe->in_profissional_flexivel ? 'checked' : '' : 'checked' }}>
                                                <span class="lever"></span>
                                                Aceito outra profissional
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col s6 left-align m-t-sm">
                                        @if (Route::has('agenda.index'))
                                            <a class="waves-effect waves-grey btn-flat"
                                               href="{{ route('agenda.index') }}">
                                                <i class="material-icons left">arrow_back</i>
                                                Voltar
                                            </a>
                                        @endif
                                    </div>
                                    <div class="col s6 right-align m-t-sm">
                                        <button type="submit" class="waves-effect waves-light btn">
                                            Cadastrar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>
        <script src="{{ asset('plugins/counter-up-master/jquery.counterup.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/encaixe.create.js') }}" defer></script>
    </main>
@endsection