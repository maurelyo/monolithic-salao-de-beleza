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
                                @forelse ($pagamentos as $pagamento)
                                    <tr>
                                        <td>#{{ strtoupper(substr($pagamento->id_comanda_pagamento, 1, 5)) }}</td>
                                        <td>{{ $pagamento->no_tipo_pagamento }}</td>
                                        <td>{{ $pagamento->no_cliente }}</td>
                                        <td>{{ date('d M, H:i', strtotime($pagamento->created_at)) }}</td>
                                        <td class="right-align blue-text text-darken-4">{{ number_format($pagamento->vl_pagamento, 2, ',', '.') }}</td>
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
                                    <th>Comentário</th>
                                    <th>Horário</th>
                                    <th class="right-align">Valor (R$)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($pagamentos as $pagamento)
                                    <tr>
                                        <td>#{{ strtoupper(substr($pagamento->id_comanda_pagamento, 1, 5)) }}</td>
                                        <td>{{ $pagamento->no_tipo_pagamento }}</td>
                                        <td>{{ $pagamento->no_cliente }}</td>
                                        <td>{{ date('d M, H:i', strtotime($pagamento->created_at)) }}</td>
                                        <td class="right-align red-text text-darken-4">{{ number_format($pagamento->vl_pagamento, 2, ',', '.') }}</td>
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
            {{--<span class="inner-sidebar-title">Events</span>--}}
            {{--<span class="info-item">Envato meeting<span class="new badge">12</span></span>--}}
            {{--<div class="inner-sidebar-divider"></div>--}}
            {{--<span class="info-item">Google I/O</span>--}}
            {{--<div class="inner-sidebar-divider"></div>--}}
            {{--<span class="info-item disabled">No more events scheduled</span>--}}
            <div class="inner-sidebar-divider"></div>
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
