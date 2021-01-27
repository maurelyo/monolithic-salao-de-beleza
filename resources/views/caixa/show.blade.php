@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title hide-on-small-only">
                    <h5>{{ strftime('%d de %B de %Y', strtotime($caixa->created_at)) }}</h5>
                </div>
                <div class="page-title hide-on-med-and-up">
                    <h5 class="m-t-xxl">{{ strftime('%d de %B de %Y', strtotime($caixa->created_at)) }}</h5>
                </div>
            </div>
        </div>
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l3">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="stats-counter">R$<span class="counter">{{ $totalCartaoCredito }}</span><small>Cartão de crédito</small></span>
                    </div>
                    <div class="progress stats-card-progress">
                        @php 
                            echo "<div class='determinate' style='width: $porcCartaoCredito%'></div>"
                        @endphp
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l3">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="stats-counter">R$<span class="counter">{{ $totalCartaoDebito }}</span><small>Cartão de débito</small></span>
                    </div>
                    <div class="progress stats-card-progress">
                        @php 
                            echo "<div class='determinate' style='width: $porcCartaoDebito%'></div>"
                        @endphp
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l3">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="stats-counter">R$<span class="counter">{{ $totalDinheiro }}</span><small>Dinheiro</small></span>
                    </div>
                    <div class="progress stats-card-progress">
                        @php 
                            echo "<div class='determinate' style='width: $porcDinheiro%'></div>"
                        @endphp
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l3">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="stats-counter">R$<span class="counter">{{ $totalTransferencia }}</span><small>Transferência bancária</small></span>
                    </div>
                    <div class="progress stats-card-progress">
                        @php 
                            echo "<div class='determinate' style='width: $porcTransferencia%'></div>"
                        @endphp
                    </div>
                </div>
            </div>
        </div>
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l3">
                <div class="card stats-card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li class="red-text"><span class="badge cyan lighten-1">bruto</span></li>
                            </ul>
                        </div>
                        <span class="card-title">Serviços realizados</span>
                        <span class="stats-counter">R$<span class="counter">{{ $saldoServico }}</span><small>Sem taxas</small></span>
                    </div>
                    {{--<div id="sparkline-bar"></div>--}}
                </div>
            </div>
            <div class="col s12 m12 l3">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="card-title">Produtos vendidos</span>
                        <span class="stats-counter">R$<span class="counter">{{ $saldoProduto }}</span><small>Sem taxas</small></span>
                    </div>
                    {{--<div id="sparkline-line"></div>--}}
                </div>
            </div>
            <div class="col s12 m12 l3">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="card-title">Saídas</span>
                        <span class="stats-counter">R$<span class="counter">{{ $saldoSaida }}</span><small>Subtotal</small></span>
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l3">
                <div class="card stats-card">
                    <div class="card-content">

                        <span class="card-title">Saldo Total</span>
                            @if ($saldo > 0)
                                <span class="stats-counter green-text text-darken-4">
                                    R$<span class="counter">{{ $saldo }}</span>
                                </span>
                                <div class="percent-info green-text"><i class="material-icons">trending_up</i></div>
                            @elseif($saldo == 0)
                                <span class="stats-counter">R$<span class="counter">{{ $saldo }}</span></span>
                            @else
                                <span class="stats-counter red-text text-darken-4">
                                    R$<span class="counter">{{ $saldo }}</span>
                                </span>
                                <div class="percent-info red-text"><i class="material-icons">trending_down</i></div>
                            @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l6">
                <div class="card">
                    <div class="card-content">
                        @if(!empty($entradas->all()))
                            <span class="card-title">Entradas</span>
                            <table class="responsive-table bordered highlight">
                                <thead>
                                <tr>
                                    <th class="center-align">Comanda</th>
                                    <th>Forma de pagamento</th>
                                    <th>Cliente</th>
                                    <th class="center-align">Horário</th>
                                    <th class="right-align">Valor (R$)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($entradas as $entrada)
                                    <tr>
                                        <td class="center-align">#{{ strtoupper(substr($entrada->id_comanda, 1, 5)) }}</td>
                                        <td>{{ $entrada->no_tipo_pagamento }}</td>
                                        <td>{{ $entrada->no_cliente }}</td>
                                        <td class="center-align">{{ date('d M, H:i', strtotime($entrada->created_at)) }}</td>
                                        <td class="right-align blue-text text-darken-4">{{ number_format($entrada->vl_pagamento, 2, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col s12 center-align">
                                    {{ $entradas->links() }}
                                </div>
                            </div>
                        @else
                            <div class="no-content">
                                <i class="material-icons">shopping_cart</i>
                                <p>
                                    Nenhum pagamento cadastrado
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l6">
                <div class="card">
                    <div class="card-content">
                        @if(!empty($saidas->all()))
                        <span class="card-title">Saídas</span>
                        <table class="responsive-table bordered highlight">
                            <thead>
                            <tr>
                                <th>Motivo</th>
                                <th>Justificativa</th>
                                <th class="center-align">Horário</th>
                                <th class="right-align">Valor (R$)</th>
                                @if(is_null($caixa->dt_fechamento))
                                    <th></th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($saidas as $saida)
                                <tr>
                                    <td>{{ $saida->no_tipo_retirada }}</td>
                                    <td>{{ $saida->ds_observacao }}</td>
                                    <td class="center-align">{{ date('d M, H:i', strtotime($saida->created_at)) }}</td>
                                    <td class="right-align red-text text-darken-4">{{ number_format($saida->vl_total, 2, ',', '.') }}</td>
                                    @if(is_null($caixa->dt_fechamento))
                                    <td>
                                        <div class="acoes-listagem">
                                            <div class="show-on-hover">
                                                @if (Route::has('retirada.edit') && auth()->user()->can('RetiradaController@edit'))
                                                    <a href="{{ route('retirada.edit', $saida->id_retirada) }}"
                                                       class="waves-effect waves-light btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Editar retirada">
                                                        <i class="material-icons grey-text text-darken-1">edit</i>
                                                    </a>
                                                @endif
                                                @if (Route::has('retirada.destroy') && auth()->user()->can('RetiradaController@destroy'))
                                                    <a data-url="{{ route('retirada.destroy', $saida->id_retirada) }}"
                                                       class="modal-confirmacao waves-effect waves-red btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Excluir retirada">
                                                        <i class="material-icons grey-text text-darken-1">delete_outline</i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        @else
                        <div class="no-content">
                            <i class="material-icons">input</i>
                            <p>
                                Nenhuma retirada cadastrada
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="fixed-action-btn" style="bottom: 68px; right: 24px;">
            @if(is_null($caixa->dt_fechamento))
                <a class="btn-floating btn-large pink darken-3">
                    <i class="large material-icons">menu</i>
                </a>
                <ul>
                    @if (Route::has('caixa.update') && auth()->user()->can('CaixaController@update'))
                        <li>
                            <a class="btn-floating amber lighten-1 tooltipped" data-position="left" data-tooltip="Fechar o caixa"
                               id="btn-fechar-caixa">
                                <i class="large material-icons blue-grey-text text-darken-4">archive</i>
                            </a>
                        </li>
                    @endif
                    @if (Route::has('retirada.create') && auth()->user()->can('RetiradaController@create'))
                        <li>
                            <a class="btn-floating cyan darken-1 tooltipped"
                               data-position="left" data-tooltip="Fazer retirada"
                               href="{{ route('retirada.create') }}">
                                <i class="large material-icons">input</i>
                            </a>
                        </li>
                    @endif
                    @if (Route::has('comanda.create') && auth()->user()->can('ComandaController@create'))
                        <li>
                            <a class="btn-floating green darken-4 tooltipped"
                               data-position="left" data-tooltip="Criar comanda"
                               href="{{ route('comanda.create') }}">
                                <i class="large material-icons">add_shopping_cart</i>
                            </a>
                        </li>
                    @endif
                </ul>
            @endif
        </div>
        <form id="fechar-caixa-form" action="{{ route('caixa.update', $caixa) }}" method="POST" style="display: none;">
            @csrf
            @method('PUT')
            <input type="hidden" id="ds_observacao" name="ds_observacao" value="">
        </form>

        <!-- Styles -->
        <link href="{{ asset('plugins/weather-icons-master/css/weather-icons.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/metrojs/MetroJs.min.css') }}" rel="stylesheet">

        <!-- Scripts -->
        <script src="{{ asset('plugins/waypoints/jquery.waypoints.min.js') }}" defer></script>
        <script src="{{ asset('plugins/counter-up-master/jquery.counterup.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-sparkline/jquery.sparkline.min.js') }}" defer></script>
        <script src="{{ asset('plugins/chart.js/chart.min.js') }}" defer></script>
        <script src="{{ asset('plugins/peity/jquery.peity.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/caixa.show.js') }}" defer></script>
    </main>
@endsection
