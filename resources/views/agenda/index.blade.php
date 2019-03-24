@extends('layouts.app')

@section('content')
    <script>
        <?php
        $arrProfissionaisFormat = [];
        foreach ($profissionals as $profissinal) {
            $arrProfissionaisFormat[] = ['id' => $profissinal->id_profissional, 'title' => $profissinal->user->name];
        }
        echo 'profissionais = ' . json_encode($arrProfissionaisFormat) . ';';
        ?>
    </script>
    <main class="mn-inner">
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l3">
                <div class="card invoices-card">
                    <div class="card-content">
                        <span class="card-title">Calendário</span>
                        <div id="dt_agenda" class="datepicker-fixed"></div>
                    </div>
                </div>
                <div class="card invoices-card">
                    <div class="card-content">
                        <span class="card-title">Fila de Encaixe</span>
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
        <div class="fixed-action-btn" style="bottom: 70px; right: 24px;">
            <a class="btn-floating btn-large pink darken-3">
                <i class="large material-icons rotate">add</i>
            </a>
            <ul>
                @if (Route::has('encaixe.create'))
                    <li>
                        <a class="btn-floating amber lighten-1 tooltipped"
                           data-position="left" data-tooltip="Criar encaixe"
                           href="{{ route('encaixe.create') }}">
                            <i class="large material-icons blue-grey-text text-darken-4">merge_type</i>
                        </a>
                    </li>
                @endif
                {{--@if (Route::has('evento.create'))--}}
                    {{--<li>--}}
                        {{--<a class="btn-floating cyan darken-1 tooltipped"--}}
                           {{--data-position="left" data-tooltip="Marcar horário"--}}
                           {{--href="{{ route('encaixe.create') }}">--}}
                            {{--<i class="large material-icons">event_available</i>--}}
                        {{--</a>--}}
                    {{--</li>--}}
                {{--@endif--}}
            </ul>
        </div>
        <div id="modal-agendamento" class="modal">
            <div class="modal-content">
                <h4>Marcar horário</h4>
                @include('agenda.create-form-evento')
            </div>
            <div class="modal-footer">
                <a class="waves-effect waves-light btn"
                   onclick="event.preventDefault(); document.getElementById('evento-create').submit();">
                    Salvar
                </a>
                <a class="modal-close waves-effect waves-grey btn-flat">
                    Cancelar
                </a>
                {{--<a href="#!" class="modal-close waves-effect waves-green btn-flat">Agree</a>--}}
            </div>
        </div>
        <link href="{{ asset('css/datepicker.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/jquery-ui/jquery-ui.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/fullcalendar.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/daygrid/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/timegrid/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/list/main.min.css') }}" rel="stylesheet">

        <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/fullcalendar.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/locales-all.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/interaction/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/daygrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/timegrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/list/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/moment.min.js') }}" defer></script>
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>

        <script src="{{ asset('plugins/fullcalendar/resource-common/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/resource-daygrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/resource-timegrid/main.min.js') }}" defer></script>

        <script src="{{ asset('js/custom/agenda.index.js') }}" defer></script>
    </main>
@endsection
