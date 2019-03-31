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
                                    @if (Route::has('produto.index'))
                                        <a href="{{ route('produto.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Cancelar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="row">
                            <span class="card-title">{{ isset($produto) ? 'Editar' : 'Criar' }} produto</span>
                        </div>
                        <div class="row">
                            <form id="produto-create" class="col s12" method="POST"
                                  action="{{ isset($produto) ? route('produto.update', $produto) : route('produto.store') }}">
                                @csrf
                                @if(isset($produto))
                                    @method('PUT')
                                @endif
                                <div class="input-field col s12 m7">
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">notes</i>
                                            <label for="no_produto">Descrição</label>
                                            <input id="no_produto" type="text" maxlength="200"
                                                   class="required validate form-control{{ $errors->has('no_produto') ? ' is-invalid' : '' }}"
                                                   data-length="200"
                                                   name="no_produto" value="{{ isset($produto->no_produto) ? $produto->no_produto : old('no_produto') }}" required autofocus>
                                            @if ($errors->has('no_produto'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('no_produto') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12 m6">
                                            <i class="material-icons prefix">attach_money</i>
                                            <label for="vl_venda">Valor em dinheiro</label>
                                            <input id="vl_venda" type="text"
                                                   class="money-mask validate form-control{{ $errors->has('vl_venda') ? ' is-invalid' : '' }}"
                                                   name="vl_venda"  value="{{ isset($produto->vl_venda) ? $produto->getVlVenda() : old('vl_venda') }}" required>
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
                                                   name="vl_venda_cartao"  value="{{ isset($produto->vl_venda_cartao) ? $produto->getVlVendaCartao() : old('vl_venda_cartao') }}" required>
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
                                                      maxlength="500" data-length="500">{{ isset($produto->ds_observacao) ? $produto->ds_observacao : old('ds_observacao') }}</textarea>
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
                                            <i class="material-icons prefix" style="transform: rotate(90deg); margin-top: 10px;">line_weight</i>
                                            <label for="co_produto">Código de barras (opcional)</label>
                                            <input id="co_produto" type="number" data-length="20" maxlength="20"
                                                   class="validate form-control{{ $errors->has('co_produto') ? ' is-invalid' : '' }}"
                                                   name="co_produto" value="{{ isset($produto->co_produto) ? $produto->co_produto : old('co_produto') }}">
                                            @if ($errors->has('co_produto'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('co_produto') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">style</i>
                                            <label for="nu_desconto_promocional">Desconto promocional % (opcional)</label>
                                            <input id="nu_desconto_promocional" type="number"
                                                   class="validate form-control{{ $errors->has('nu_desconto_promocional') ? ' is-invalid' : '' }}"
                                                   name="nu_desconto_promocional"
                                                   value="{{ isset($produto->nu_desconto_promocional) ? $produto->nu_desconto_promocional : old('nu_desconto_promocional') }}">
                                            @if ($errors->has('nu_desconto_promocional'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('nu_desconto_promocional') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="input-field col s12">
                                            <i class="material-icons prefix">attach_money</i>
                                            <label for="vl_custo">Custo (opcional)</label>
                                            <input id="vl_custo" type="text"
                                                   class="money-mask validate form-control{{ $errors->has('vl_custo') ? ' is-invalid' : '' }}"
                                                   name="vl_custo" value="{{ isset($produto->vl_custo) ? $produto->getVlCusto() : old('vl_custo') }}">
                                            @if ($errors->has('vl_custo'))
                                                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('vl_custo') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col s6 left-align m-t-sm">
                                    {{--@if (Route::has('produto.index'))--}}
                                        {{--<a class="waves-effect waves-grey btn-flat"--}}
                                           {{--href="{{ route('produto.index') }}">--}}
                                            {{--<i class="material-icons left">arrow_back</i>--}}
                                            {{--Voltar--}}
                                        {{--</a>--}}
                                    {{--@endif--}}
                                </div>
                                <div class="col s6 right-align m-t-sm">
                                    @if (Route::has('produto.store'))
                                        <button type="submit" class="waves-effect waves-light btn">
                                            {{ isset($produto) ? 'Atualizar' : 'Cadastrar' }}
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