@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l2">
                <div class="card invoices-card">
                    <div class="card-content">
                        <span class="card-title">Calendário</span>
                        Mes
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l7">
                <div class="card invoices-card">
                    <div class="card-content">
                        <span class="card-title">Entradas</span>
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
            <div class="col s12 m12 l3">
                <div class="card invoices-card">
                    <div class="card-content">
                        <span class="card-title">Encaixes</span>

                        @forelse ($eventos as $evento)
                            <tr>
                                <td>{{ $evento->id_cliente }}</td>
                                <td>{{ $evento->id_cliente }}</td>
                                <td>{{ $evento->id_cliente }}</td>
                                <td>{{ $evento->id_cliente }}</td>
                                <td>{{ $evento->id_cliente }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
                        @endforelse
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

        <script src="{{ asset('plugins/fullcalendar/fullcalendar.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/daygrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/interaction/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/timegrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/moment.min.js') }}" defer></script>

        <script src="{{ asset('plugins/fullcalendar/resource-common/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/resource-daygrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/resource-timegrid/main.min.js') }}" defer></script>

        <script src="{{ asset('js/custom/agenda.index.js') }}" defer></script>
    </main>
@endsection
