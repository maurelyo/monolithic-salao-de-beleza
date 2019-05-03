{{--@extends('layouts.app')--}}

{{--@section('content')--}}
    <script>
        <?php
        $arrProfissionaisFormat = [];
        foreach ($profissionals as $profissinal) {
            $arrProfissionaisFormat[] = ['id' => $profissinal->id_profissional, 'title' => $profissinal->no_profissional];
        }
        echo 'profissionais = ' . json_encode($arrProfissionaisFormat) . ';';
        ?>
    </script>
        <div id='calendar'></div>
        <link href="{{ asset('css/agenda.css') }}" rel="stylesheet">
        <link href="{{ asset('css/datepicker.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/jquery-ui/jquery-ui.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/fullcalendar.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/daygrid/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/timegrid/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/list/main.min.css') }}" rel="stylesheet">
        <link href="{{ asset('css/popper-tooltip.css') }}" rel="stylesheet">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://unpkg.com/@fullcalendar/core@4.1.0/main.min.js"></script>
<script src="https://unpkg.com/@fullcalendar/daygrid@4.0.1/main.min.js"></script>
<div id='calendar'></div>
<script
        src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"
        integrity="sha256-T0Vest3yCU7pafRw9r+settMBX6JkKN06dqBnpQ8d30="
        crossorigin="anonymous"></script>

{{--        <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}" defer></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/fullcalendar.min.js') }}"></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/locales-all.min.js') }}"></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/interaction/main.min.js') }}"></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/daygrid/main.min.js') }}"></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/timegrid/main.min.js') }}"></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/list/main.min.js') }}"></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/moment.min.js') }}"></script>--}}
{{--        <script src="https://unpkg.com/popper.js@1.14.7/dist/umd/popper.min.js"></script>--}}
{{--        <script src="https://unpkg.com/tooltip.js@1.3.1/dist/umd/tooltip.min.js"></script>--}}

{{--        <script src="{{ asset('plugins/fullcalendar/resource-common/main.min.js') }}"></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/resource-daygrid/main.min.js') }}"></script>--}}
{{--        <script src="{{ asset('plugins/fullcalendar/resource-timegrid/main.min.js') }}"></script>--}}

        <script src="{{ asset('js/custom/agenda.index.js') }}" defer></script>
{{--@endsection--}}
