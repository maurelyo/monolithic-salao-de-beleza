@extends('layouts.app')

@section('content')
    <main class="mn-inner inner-active-sidebar">
        <div class="middle-content">
            <div class="row no-m-t no-m-b">
                <div class="col s12 m12 l4">
                    <div class="card stats-card">
                        <div class="card-content">
                            <div class="card-options">
                                <ul>
                                    <li class="red-text"><span class="badge cyan lighten-1">bruto</span></li>
                                </ul>
                            </div>
                            <span class="card-title">Serviços realizados</span>
                            <span class="stats-counter">$<span class="counter">48190</span><small>Neste caixa</small></span>
                        </div>
                        <div id="sparkline-bar"></div>
                    </div>
                </div>
                <div class="col s12 m12 l4">
                    <div class="card stats-card">
                        <div class="card-content">
                            <span class="card-title">Produtos vendidos</span>
                            <span class="stats-counter"><span class="counter">83710</span><small>Neste caixa</small></span>
                        </div>
                        <div id="sparkline-line"></div>
                    </div>
                </div>
                <div class="col s12 m12 l4">
                    <div class="card stats-card">
                        <div class="card-content">
                            <span class="card-title">Saldo</span>
                            <span class="stats-counter"><span class="counter">23230</span><small>Parcial</small></span>
                            <div class="percent-info green-text">8% <i class="material-icons">trending_up</i></div>
                        </div>
                        <div class="progress stats-card-progress">
                            <div class="determinate" style="width: 70%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row no-m-t no-m-b">
                <div class="col s12 m12 l6">
                    <div class="card invoices-card">
                        <div class="card-content">
                            <div class="card-options">
                                <input type="text" class="expand-search" placeholder="Pesquisar" autocomplete="off">
                            </div>
                            <span class="card-title">Entradas</span>
                            <table class="responsive-table bordered highlight">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Forma de pagamento</th>
                                    <th>Cliente</th>
                                    <th>Horário</th>
                                    <th class="right-align">Valor (R$)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($entradas as $entrada)
                                    <tr>
                                        <td>#{{ strtoupper(substr($entrada->id_comanda_pagamento, 1, 5)) }}</td>
                                        <td>{{ $entrada->no_tipo_pagamento }}</td>
                                        <td>{{ $entrada->no_cliente }}</td>
                                        <td>{{ date('d M, H:i', strtotime($entrada->created_at)) }}</td>
                                        <td class="right-align blue-text text-darken-4">{{ number_format($entrada->vl_pagamento, 2, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col s12 m12 l6">
                    <div class="card invoices-card">
                        <div class="card-content">
                            <div class="card-options">
                                <input type="text" class="expand-search" placeholder="Pesquisar" autocomplete="off">
                            </div>
                            <span class="card-title">Saídas</span>
                            <table class="responsive-table bordered highlight">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Categoria</th>
                                    <th>Justificativa</th>
                                    <th>Horário</th>
                                    <th class="right-align">Valor (R$)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($saidas as $saida)
                                    <tr>
                                        <td>#{{ strtoupper(substr($saida->id_retirada, 1, 5)) }}</td>
                                        <td>{{ $saida->no_tipo_retirada }}</td>
                                        <td>{{ $saida->name }}</td>
                                        <td>{{ date('d M, H:i', strtotime($saida->created_at)) }}</td>
                                        <td class="right-align red-text text-darken-4">{{ number_format($saida->vl_total, 2, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="inner-sidebar">
            <span class="inner-sidebar-title">Próximos clientes</span>
            <div class="message-list">
                <div class="info-item message-item">{{--<img class="circle" src="assets/images/profile-image-2.png" alt="">--}}<div class="message-info"><div class="message-author">Ned Flanders</div><small>Daqui 3 horas</small></div></div>
                <div class="info-item message-item">{{--<img class="circle" src="assets/images/profile-image.png" alt="">--}}<div class="message-info"><div class="message-author">Peter Griffin</div><small>Daqui 4 horas</small></div></div>
                <div class="info-item message-item">{{--<img class="circle" src="assets/images/profile-image-1.png" alt="">--}}<div class="message-info"><div class="message-author">Lisa Simpson</div><small>Amanhã</small></div></div>
            </div>
            <div class="inner-sidebar-divider"></div>
        </div>
        <div class="fixed-action-btn" style="bottom: 45px; right: 24px;">
            <a class="btn-floating btn-large red">
                <i class="large material-icons">menu</i>
            </a>
            <ul>
                <li><a class="btn-floating red tooltipped" data-position="left" data-tooltip="Fechar o caixa"><i class="material-icons">archive</i></a></li>
                <li><a class="btn-floating yellow darken-1 tooltipped" data-position="left" data-tooltip="Nova retirada"><i class="material-icons">input</i></a></li>
                <li><a class="btn-floating green tooltipped" data-position="left" data-tooltip="Nova comanda (venda)"><i class="material-icons">add_shopping_cart</i></a></li>
            </ul>
        </div>

        <!-- Styles -->
        <link href="{{ asset('plugins/weather-icons-master/css/weather-icons.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/metrojs/MetroJs.min.css') }}" rel="stylesheet">

        <!-- Scripts -->
        {{--<script src="{{ asset('plugins/jquery/jquery-2.2.0.min.js') }}" defer></script>--}}
        <script src="{{ asset('plugins/waypoints/jquery.waypoints.min.js') }}" defer></script>
        <script src="{{ asset('plugins/counter-up-master/jquery.counterup.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-sparkline/jquery.sparkline.min.js') }}" defer></script>
        <script src="{{ asset('plugins/chart.js/chart.min.js') }}" defer></script>
        <script src="{{ asset('plugins/flot/jquery.flot.min.js') }}" defer></script>
        <script src="{{ asset('plugins/flot/jquery.flot.time.min.js') }}" defer></script>
        <script src="{{ asset('plugins/flot/jquery.flot.symbol.min.js') }}" defer></script>
        <script src="{{ asset('plugins/flot/jquery.flot.resize.min.js') }}" defer></script>
        <script src="{{ asset('plugins/flot/jquery.flot.tooltip.min.js') }}" defer></script>
        <script src="{{ asset('plugins/curvedlines/curvedLines.js') }}" defer></script>
        <script src="{{ asset('plugins/peity/jquery.peity.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/caixa.show.js') }}" defer></script>
    </main>
@endsection
