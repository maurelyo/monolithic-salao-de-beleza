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
                                           data-position="bottom" data-tooltip="Fechar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        {{ $caixa->id_caixa }}
                        <span class="card-title">Abrir novo caixa <span class="secondary-title">Informe o valor disponível na gaveta agora</span></span>
                        <div class="row">
                            <form id="caixa-create" class="col s12" method="POST"
                                  action="{{ route('caixa.store') }}">
                                @csrf
                                <div class="input-field col s12">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">monetization_on</i>
                                            <label for="vl_inicial">Dinheiro na gaveta</label>
                                            <input id="vl_inicial" type="text" maxlength="200"
                                                   class="required validate form-control{{ $errors->has('vl_inicial') ? ' is-invalid' : '' }}"
                                                   data-length="200"
                                                   name="vl_inicial" value="{{ old('vl_inicial') }}" required autofocus>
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
                                            {{--<input id="ds_observacao" type="text"--}}
                                            {{--class="validate form-control{{ $errors->has('ds_observacao') ? ' is-invalid' : '' }}"--}}
                                            {{--name="ds_observacao" value="{{ old('ds_observacao') }}" required>--}}
                                            @if ($errors->has('ds_observacao'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('ds_observacao') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col s12 right-align m-t-sm">
                                    @if (Route::has('caixa.index'))
                                        <a class="waves-effect waves-grey btn-flat"
                                           href="{{ route('caixa.index') }}">
                                            <i class="material-icons left">arrow_back</i>
                                            Voltar
                                        </a>
                                    @endif
                                    <button type="submit" class="waves-effect waves-light btn">
                                        Abrir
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
        <script src="{{ asset('js/custom/caixa.create.js') }}" defer></script>
    </main>
@endsection