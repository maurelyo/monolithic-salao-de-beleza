@extends('layouts.app')

@section('content')
    <script>
        <?php
        $arrProfissionaisFormat = [];
        foreach ($profissionals as $profissinal) {
            $arrProfissionaisFormat[] = ['id' => $profissinal->id_profissional, 'title' => $profissinal->no_profissional];
        }
        echo 'profissionais = ' . json_encode($arrProfissionaisFormat) . ';';
        $booAdmin = auth()->user()->hasRole(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN) ? 'true' : 'false';
        echo 'let isAdmin = ' . $booAdmin  . ';';
        ?>
    </script>
    <main class="mn-inner">
        <div class="row no-m-t no-m-b">
            <div class="col s12 m12 l9">
                <div class="card">
                    <div class="card-content">
                        @role(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN)
                        <div class="row hide-on-med-and-up">
                            <div class="col s12">
                                <p>
                                    <span class="light-blue-text">Profissional</span>
                                    <select class="js-states browser-default" tabindex="-1"
                                            id="id_profissional_agenda" name="id_profissional_agenda" style="width: 100% !important">
                                        <option value="">Selecione</option>
                                        @foreach($profissionals as $profissionalSelect)
                                            <option value="{{ $profissionalSelect->id_profissional }}">{{ $profissionalSelect->no_profissional }}</option>
                                        @endforeach
                                    </select>
                                </p>
                            </div>
                        </div>
                        @endrole
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
            @role(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN)
            <div class="col s12 m12 l3">
                <div class="card">
                    <div class="card-content">
                        <div id="datepicker_agenda" class="datepicker-fixed"></div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-content">
                        @if(!empty($encaixes->all()))
                            <span class="card-title">Fila de Encaixe</span>
                            <div class="stats-info">
                                <ul id="external-encaixes">
                                    @foreach ($encaixes as $encaixe)
                                        <li class="item-encaixe" data-event="{{ json_encode($encaixe) }}">
                                            <div class="info-item message-item">
                                                <div class="message-info">
                                                    <div class="message-author">
                                                        {{ $encaixe->no_cliente }}
                                                        @if ($encaixe->in_profissional_flexivel || empty($encaixe->no_profissional))
                                                            <div class="percent-info grey-text right tooltipped"
                                                                 data-position="bottom"
                                                                 data-tooltip="Aceito ser atendida por outro profissional">
                                                                <i class="material-icons">favorite_border</i>
                                                            </div>
                                                        @else
                                                            <div class="percent-info grey-text right tooltipped"
                                                                 data-position="bottom"
                                                                 data-tooltip="Quero ser atendida pela {{ $encaixe->no_profissional }}">
                                                                <i class="material-icons">favorite</i>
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
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <div class="no-content">
                                <i class="material-icons">low_priority</i>
                                <p>
                                    Ninguém aguardando encaixe
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endrole
        </div>
        <div class="fixed-action-btn" style="bottom: 68px; right: 24px;">
            @role(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN)
            <a class="btn-floating btn-large pink darken-3">
                <i class="large material-icons rotate">add</i>
            </a>
            <ul>
                @if (Route::has('evento.create'))
                    <li>
                        <a class="btn-floating amber lighten-1 tooltipped" data-position="left"
                           data-tooltip="Criar agendamento"
                           href="{{ route('evento.create', $dt_agenda->format('Y-m-d')) }}">
                            <i class="large material-icons blue-grey-text text-darken-4">today</i>
                        </a>
                    </li>
                @endif
                @if (Route::has('encaixe.create'))
                    <li>
                        <a class="btn-floating cyan darken-1 tooltipped"
                           data-position="left" data-tooltip="Criar encaixe"
                           href="{{ route('encaixe.create') }}">
                            <i class="large material-icons">low_priority</i>
                        </a>
                    </li>
                @endif
            </ul>
{{--            @else--}}
{{--                @if (Route::has('evento.create'))--}}
{{--                    <a class="btn-floating btn-large pink darken-3 tooltipped"--}}
{{--                       data-position="left" data-tooltip="Criar agendamento"--}}
{{--                       href="{{ route('evento.create', $dt_agenda->format('Y-m-d')) }}">--}}
{{--                        <i class="large material-icons rotate">add</i>--}}
{{--                    </a>--}}
{{--                @endif--}}
            @endrole

        </div>
        @include('evento.create-modal')
        @include('evento.drop-form')
        <link href="{{ asset('css/agenda.css') }}" rel="stylesheet">
        <link href="{{ asset('css/datepicker.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/jquery-ui/jquery-ui.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/core/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/daygrid/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/timegrid/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/list/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('css/popper-tooltip.css') }}" rel="stylesheet">

        <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/core/main.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/core/locales-all.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/interaction/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/daygrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/timegrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/list/main.min.js') }}" defer></script>
{{--        <script src="{{ asset('plugins/fullcalendar/moment/main.min.js') }}" defer></script>--}}
        <script src="https://unpkg.com/popper.js@1.14.7/dist/umd/popper.min.js" defer></script>
        <script src="https://unpkg.com/tooltip.js@1.3.1/dist/umd/tooltip.min.js" defer></script>

        <script src="{{ asset('plugins/fullcalendar/resources/resource-common/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/resources/resource-daygrid/main.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/resources/resource-timegrid/main.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/agenda.index.js') }}" defer></script>
    </main>
@endsection
