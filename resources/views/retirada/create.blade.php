@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l8">
                <div class="card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                @if (Route::has('caixa.show') && auth()->user()->can('CaixaController@show'))
                                <li>
                                    <a href="{{ route('caixa.show', App\Traits\Caixa::getIdCaixaAberto()) }}" class="tooltipped"
                                        data-position="bottom" data-tooltip="Cancelar">
                                        <i class="material-icons">close</i>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                        <div class="row">
                            <span class="card-title">{{ isset($retirada) ? 'Editar' : 'Criar' }} retirada</span>
                        </div>
                        <div class="row">
                            <form id="retirada-create" method="POST"
                                  action="{{ isset($retirada) ? route('retirada.update', $retirada) : route('retirada.store') }}">
                                @csrf
                                @if(isset($retirada))
                                    @method('PUT')
                                @endif
                                <div class="row">
                                    <div class="input-field col s12">
                                        <i class="material-icons prefix">description</i>
                                        <select id="id_tipo_retirada" name="id_tipo_retirada"
                                                class="form-control{{ $errors->has('id_tipo_retirada') ? ' is-invalid' : '' }}">
                                            <option value="" disabled selected>Escolha o motivo</option>
                                            @foreach($tipoRetiradas as $tipoRetirada)
                                                @if(((isset($retirada) && isset($retirada->id_tipo_retirada) &&
                                                     $retirada->id_tipo_retirada == $tipoRetirada->id_tipo_retirada)) ||
                                                     $tipoRetirada->id_tipo_retirada === old('id_tipo_retirada'))
                                                    <option value="{{ $tipoRetirada->id_tipo_retirada }}" selected="selected">{{ $tipoRetirada->no_tipo_retirada }}</option>
                                                @else
                                                    <option value="{{ $tipoRetirada->id_tipo_retirada }}">{{ $tipoRetirada->no_tipo_retirada }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @if ($errors->has('id_tipo_retirada'))
                                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('id_tipo_retirada') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="input-field col s12">
                                        <i class="material-icons prefix">comment</i>
                                        <label for="ds_observacao">Justificativa</label>
                                        <textarea id="ds_observacao" name="ds_observacao"
                                                  class="materialize-textarea validate form-control{{ $errors->has('ds_observacao') ? ' is-invalid' : '' }}"
                                                  maxlength="500" data-length="500">{{ isset($retirada->ds_observacao) ? $retirada->ds_observacao : old('ds_observacao') }}</textarea>
                                        @if ($errors->has('ds_observacao'))
                                            <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('ds_observacao') }}</strong>
                                                </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="input-field col s12 m4">
                                        <i class="material-icons prefix">attach_money</i>
                                        <label for="vl_total">Valor</label>
                                        <input id="vl_total" type="text"
                                               class="money-mask validate form-control{{ $errors->has('vl_total') ? ' is-invalid' : '' }}"
                                               name="vl_total"  value="{{ isset($retirada->vl_total) ? $retirada->getVlTotal() : old('vl_total') }}" required>
                                        @if ($errors->has('vl_total'))
                                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('vl_total') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <select class="js-states browser-default" tabindex="-1"
                                                id="id_profissional" name="id_profissional" style="width: 100% !important;">
                                            <option value="">Selecione</option>
                                            @foreach($profissionals as $profissional)
                                                @if(((isset($retirada) && isset($retirada->id_profissional) &&
                                                     $retirada->id_profissional == $profissional->id_profissional)) ||
                                                     $profissional->id_profissional === old('id_profissional'))
                                                    <option value="{{ $profissional->id_profissional }}" selected="selected">{{ $profissional->no_profissional }}</option>
                                                @else
                                                    <option value="{{ $profissional->id_profissional }}">{{ $profissional->no_profissional }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @if ($errors->has('id_profissional'))
                                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('id_profissional') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="input-field col s12 m4">
                                        <select class="js-states browser-default" tabindex="-1"
                                                id="id_produto" name="id_produto" style="width: 100% !important;">
                                            <option value="">Selecione</option>
                                            @foreach($produtos as $produto)
                                                @if(((isset($retirada) && isset($retirada->id_produto) &&
                                                     $retirada->id_produto == $produto->id_produto)) ||
                                                     $produto->id_produto === old('id_produto'))
                                                    <option value="{{ $produto->id_produto }}" selected="selected">{{ $produto->co_produto . ' - ' . $produto->no_produto }}</option>
                                                @else
                                                    <option value="{{ $produto->id_produto }}">{{ $produto->co_produto . ' - ' . $produto->no_produto }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @if ($errors->has('id_produto'))
                                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('id_produto') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col s12 right-align m-t-sm">
                                        @if (Route::has('retirada.store'))
                                            <button type="submit" class="waves-effect waves-light btn">
                                                {{ isset($retirada) ? 'Atualizar' : 'Cadastrar' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/retirada.create.js') }}" defer></script>
    </main>
@endsection