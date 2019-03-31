@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l8">
                <div class="card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li>
                                    @if (Route::has('caixa.index'))
                                        <a href="{{ route('caixa.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Cancelar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="row">
                            <span class="card-title">Abrir novo caixa <span class="secondary-title">Informe o valor disponível na gaveta agora</span></span>
                        </div>
                        <div class="row">
                            <form id="caixa-create" class="col s12" method="POST"
                                  action="{{ route('caixa.store') }}">
                                @csrf
                                <div class="input-field col s12">
                                    <div class="row">
                                        <div class="input-field col s12 m4">
                                            <i class="material-icons prefix">monetization_on</i>
                                            <label for="vl_inicial">Dinheiro na gaveta (opcional)</label>
                                            <input id="vl_inicial" type="text" maxlength="200"
                                                   class="money-mask validate form-control{{ $errors->has('vl_inicial') ? ' is-invalid' : '' }}"
                                                   data-length="200"
                                                   name="vl_inicial" value="{{ old('vl_inicial') }}" autofocus>
                                            @if ($errors->has('vl_inicial'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('vl_inicial') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">comment</i>
                                            <label for="ds_observacao">Comentário (opcional)</label>
                                            <textarea id="ds_observacao" name="ds_observacao"
                                                      class="materialize-textarea validate form-control{{ $errors->has('ds_observacao') ? ' is-invalid' : '' }}"
                                                      maxlength="500"  data-length="200"></textarea>
                                            @if ($errors->has('ds_observacao'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('ds_observacao') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col s6 left-align m-t-sm">
                                    {{--@if (Route::has('caixa.index'))--}}
                                        {{--<a class="waves-effect waves-grey btn-flat"--}}
                                           {{--href="{{ route('caixa.index') }}">--}}
                                            {{--<i class="material-icons left">arrow_back</i>--}}
                                            {{--Voltar--}}
                                        {{--</a>--}}
                                    {{--@endif--}}
                                </div>
                                <div class="col s6 right-align m-t-sm">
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
        <script src="{{ asset('js/custom/caixa.create.js') }}" defer></script>
    </main>
@endsection