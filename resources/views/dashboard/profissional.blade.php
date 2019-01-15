@extends('layouts.app')

@section('content')
    <main class="mn-inner inner-active-sidebar">
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l4">
                <div class="card stats-card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li class="red-text"><span class="badge cyan lighten-1">bruto</span></li>
                            </ul>
                        </div>
                        <span class="card-title">Serviços</span>
                        <span class="stats-counter">R$<span class="counter">9390</span><small>Esta semana</small></span>
                    </div>
                    <div id="sparkline-bar"></div>
                </div>
            </div>
            <div class="col s12 m12 l4">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="card-title">Produtos vendidos</span>
                        <span class="stats-counter"><span class="counter">3710</span><small>Este mês</small></span>
                    </div>
                    <div id="sparkline-line"></div>
                </div>
            </div>
            <div class="col s12 m12 l4">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="card-title">Novos clientes</span>
                        <span class="stats-counter"><span class="counter">2230</span><small>Este mês</small></span>
                        <div class="percent-info green-text">8% <i class="material-icons">trending_up</i></div>
                    </div>
                    <div class="progress stats-card-progress">
                        <div class="determinate" style="width: 70%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l8">
                <div class="card visitors-card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li><a href="javascript:void(0)" class="card-refresh"><i class="material-icons">refresh</i></a>
                                </li>
                            </ul>
                        </div>
                        <span class="card-title">Agenda<span class="secondary-title">Mostrando estatísticas da última semana</span></span>
                        <div id="flotchart1"></div>
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l4">
                <div class="card server-card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li class="red-text"><span class="badge blue-grey lighten-3">produtividade</span></li>
                            </ul>
                        </div>
                        <span class="card-title">Profissionais</span>
                        <div class="stats-info">
                            <ul>
                                <li>Tayane Borchardt
                                    <div class="percent-info green-text right">32% <i class="material-icons">trending_up</i>
                                    </div>
                                </li>
                                <li>Ludmila Matos
                                    <div class="percent-info red-text right">20% <i class="material-icons">trending_down</i>
                                    </div>
                                </li>
                                <li>Fernanda Lima
                                    <div class="percent-info green-text right">18% <i class="material-icons">trending_up</i>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l12">
                <div class="card invoices-card">
                    <div class="card-content">
                        <div class="card-options">
                            <input id="pesquisar-comandas" name="pesquisar-comandas" type="text" class="expand-search" autocomplete="off">
                            <label for="pesquisar-comandas"><i class="material-icons">search</i></label>
                        </div>
                        <span class="card-title">Comandas</span>
                        <table class="responsive-table bordered">
                            <thead>
                            <tr>
                                <th data-field="id">ID</th>
                                <th data-field="number">Forma da pagamento</th>
                                <th data-field="company">Cliente</th>
                                <th data-field="date">Data</th>
                                <th data-field="progress">Progresso</th>
                                <th data-field="total">Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>#203</td>
                                <td>PayPal</td>
                                <td>Curabitur Libero Corp</td>
                                <td>Dec 16, 18:12</td>
                                <td><span class="pie">3/8</span></td>
                                <td>R$5430</td>
                            </tr>
                            <tr>
                                <td>#202</td>
                                <td>American Express</td>
                                <td>Integer Mattis Ltd</td>
                                <td>Nov 29, 13:56</td>
                                <td><span class="pie">5/8</span></td>
                                <td>R$1400</td>
                            </tr>
                            <tr>
                                <td>#200</td>
                                <td>Discover</td>
                                <td>Pellentesque Inc</td>
                                <td>Nov 17, 19:14</td>
                                <td><span class="pie">3/8</span></td>
                                <td>R$1250</td>
                            </tr>
                            <tr>
                                <td>#199</td>
                                <td>MasterCard</td>
                                <td>Curabitur Libero Corp</td>
                                <td>Oct 21, 12:16</td>
                                <td><span class="pie">5/8</span></td>
                                <td>R$1349</td>
                            </tr>
                            <tr>
                                <td>#198</td>
                                <td>Amex</td>
                                <td>Integer Mattis Ltd</td>
                                <td>Oct 14, 22:43</td>
                                <td><span class="pie">3/8</span></td>
                                <td>R$980</td>
                            </tr>
                            <tr>
                                <td>#197</td>
                                <td>PayPal</td>
                                <td>Pellentesque Inc</td>
                                <td>Sept 29, 10:33</td>
                                <td><span class="pie">5/8</span></td>
                                <td>R$679</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
        <script src="{{ asset('js/pages/dashboard.js') }}" defer></script>
    </main>
@endsection
