@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l3">
                <div class="card invoices-card">
                    <div class="card-content">
                        <span class="card-title">Calendário</span>
                        Mes
                    </div>
                </div>
                <div class="card invoices-card">
                    <div class="card-content">
                        <span class="card-title">Encaixes</span>
                        <div class="stats-info">
                            <ul id="external-encaixes">
                                @forelse ($encaixes as $encaixe)
                                    <li class="item-encaixe">
                                        <div class="info-item message-item">
                                            <div class="message-info">
                                                <div class="message-author">
                                                    {{ $encaixe->no_cliente }}
                                                    @if ($encaixe->in_profissional_flexivel)
                                                        <div class="percent-info green-text right tooltipped"
                                                             data-position="bottom"
                                                             data-tooltip="Aceito ser atendida por outra profissional">
                                                            <i class="material-icons">group</i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <small>
                                                    {{ $encaixe->no_servico }}
                                                    @if ($encaixe->no_profissional)
                                                        ({{ $encaixe->no_profissional }})
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li><div class="center-align red-text text-lighten-3">Nenhum registro encontrado.</div></li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l9">
                <div class="card invoices-card">
                    <div class="card-content">
                        <span class="card-title">Agenda</span>
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="fixed-action-btn" style="bottom: 120px; right: 24px;">
            {{--@if(is_null($caixa->dt_fechamento))--}}
                {{--<a class="btn-floating btn-large red">--}}
                    {{--<i class="large material-icons">menu</i>--}}
                {{--</a>--}}
                {{--<ul>--}}
                    {{--@if (Route::has('caixa.update'))--}}
                        {{--<li>--}}
                            {{--<a class="btn-floating yellow darken-1 tooltipped" data-position="left" data-tooltip="Fechar o caixa"--}}
                               {{--id="btn-fechar-caixa">--}}
                                {{--<i class="large material-icons blue-grey-text text-darken-4">archive</i>--}}
                            {{--</a>--}}
                        {{--</li>--}}
                    {{--@endif--}}
                    {{--@if (Route::has('retirada.create'))--}}
                        {{--<li>--}}
                            {{--<a class="btn-floating red tooltipped"--}}
                               {{--data-position="left" data-tooltip="Nova retirada"--}}
                               {{--href="{{ route('retirada.create') }}">--}}
                                {{--<i class="large material-icons">input</i>--}}
                            {{--</a>--}}
                        {{--</li>--}}
                    {{--@endif--}}
                    {{--@if (Route::has('comanda.create'))--}}
                        {{--<li>--}}
                            {{--<a class="btn-floating green tooltipped"--}}
                               {{--data-position="left" data-tooltip="Nova comanda"--}}
                               {{--href="{{ route('comanda.create') }}">--}}
                                {{--<i class="large material-icons">add_shopping_cart</i>--}}
                            {{--</a>--}}
                        {{--</li>--}}
                    {{--@endif--}}
                {{--</ul>--}}
            {{--@endif--}}
        </div>
        <link href="{{ asset('plugins/fullcalendar/fullcalendar.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/daygrid/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/timegrid/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/list/main.min.css') }}" rel="stylesheet">

        <script src="{{ asset('plugins/fullcalendar/fullcalendar.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/daygrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/interaction/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/timegrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/list/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/moment.min.js') }}" defer></script>

        <script src="{{ asset('plugins/fullcalendar/resource-common/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/resource-daygrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/resource-timegrid/main.min.js') }}" defer></script>

        <script src="{{ asset('js/custom/agenda.index.js') }}" defer></script>
    </main>
@endsection
