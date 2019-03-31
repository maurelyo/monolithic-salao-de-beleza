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
                                    @if (Route::has('servico.index'))
                                        <a href="{{ route('servico.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Cancelar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="row">
                            <span class="card-title">{{ isset($servico) ? 'Editar' : 'Criar' }} serviço</span>
                        </div>
                        <div class="row">
                            <form id="servico-create" class="col s12" method="POST"
                                  action="{{ isset($servico) ? route('servico.update', $servico) : route('servico.store') }}">
                                @csrf
                                @if(isset($servico))
                                    @method('PUT')
                                @endif
                                <div class="input-field col s12 m7">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">notes</i>
                                            <label for="no_servico">Descrição</label>
                                            <input id="no_servico" type="text" maxlength="200"
                                                   class="required validate form-control{{ $errors->has('no_servico') ? ' is-invalid' : '' }}"
                                                   data-length="200"
                                                   name="no_servico" value="{{ isset($servico->no_servico) ? $servico->no_servico : old('no_servico') }}" required autofocus>
                                            @if ($errors->has('no_servico'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('no_servico') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12 m6">
                                            <i class="material-icons prefix">attach_money</i>
                                            <label for="vl_venda">Valor em dinheiro</label>
                                            <input id="vl_venda" type="text"
                                                   class="money-mask validate form-control{{ $errors->has('vl_venda') ? ' is-invalid' : '' }}"
                                                   name="vl_venda"  value="{{ isset($servico->vl_venda) ? $servico->getVlVenda() : old('vl_venda') }}" required>
                                            @if ($errors->has('vl_venda'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('vl_venda') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12 m6">
                                            <label for="vl_venda_cartao">Valor em cartão</label>
                                            <input id="vl_venda_cartao" type="text"
                                                   class="money-mask validate form-control{{ $errors->has('vl_venda_cartao') ? ' is-invalid' : '' }}"
                                                   name="vl_venda_cartao"  value="{{ isset($servico->vl_venda_cartao) ? $servico->getVlVendaCartao() : old('vl_venda_cartao') }}" required>
                                            @if ($errors->has('vl_venda_cartao'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('vl_venda_cartao') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">comment</i>
                                            <label for="ds_observacao">Comentário (opcional)</label>
                                            <textarea id="ds_observacao" name="ds_observacao"
                                                      class="materialize-textarea validate form-control{{ $errors->has('ds_observacao') ? ' is-invalid' : '' }}"
                                                      maxlength="500" data-length="500">{{ isset($servico->ds_observacao) ? $servico->ds_observacao : old('ds_observacao') }}</textarea>
                                            @if ($errors->has('ds_observacao'))
                                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('ds_observacao') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="input-field col s12 m5">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">supervised_user_circle</i>
                                            <label for="nu_comissao_percentual">Comissão Bibi %</label>
                                            <input id="nu_comissao_percentual" type="number" data-length="3" maxlength="3"
                                                   class="required validate form-control{{ $errors->has('nu_comissao_percentual') ? ' is-invalid' : '' }}"
                                                   name="nu_comissao_percentual"
                                                   value="{{ isset($servico->nu_comissao_percentual) ? $servico->nu_comissao_percentual : old('nu_comissao_percentual') }}" required>
                                            @if ($errors->has('nu_comissao_percentual'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('nu_comissao_percentual') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">style</i>
                                            <label for="nu_desconto_promocional">Desconto promocional % (opcional)</label>
                                            <input id="nu_desconto_promocional" type="number"
                                                   class="validate form-control{{ $errors->has('nu_desconto_promocional') ? ' is-invalid' : '' }}"
                                                   name="nu_desconto_promocional"
                                                   value="{{ isset($servico->nu_desconto_promocional) ? $servico->nu_desconto_promocional : old('nu_desconto_promocional') }}">
                                            @if ($errors->has('nu_desconto_promocional'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('nu_desconto_promocional') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">timer</i>
                                            <label for="nu_duracao_aproximada">Duração aprox. minutos (opcional)</label>
                                            <input id="nu_duracao_aproximada" type="number"
                                                   class="validate form-control{{ $errors->has('nu_duracao_aproximada') ? ' is-invalid' : '' }}"
                                                   name="nu_duracao_aproximada"
                                                   value="{{ isset($servico->nu_duracao_aproximada) ? $servico->nu_duracao_aproximada : old('nu_duracao_aproximada') }}">
                                            @if ($errors->has('nu_desconto_promocional'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('nu_duracao_aproximada') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col s6 left-align m-t-sm">
                                    {{--@if (Route::has('servico.index'))--}}
                                        {{--<a class="waves-effect waves-grey btn-flat"--}}
                                           {{--href="{{ route('servico.index') }}">--}}
                                            {{--<i class="material-icons left">arrow_back</i>--}}
                                            {{--Voltar--}}
                                        {{--</a>--}}
                                    {{--@endif--}}
                                </div>
                                <div class="col s6 right-align m-t-sm">
                                    @if (Route::has('servico.store'))
                                        <button type="submit" class="waves-effect waves-light btn">
                                            {{ isset($servico) ? 'Atualizar' : 'Cadastrar' }}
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
    </main>
@endsection