@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div id='calendar'></div>

        <link href="{{ asset('plugins/jquery-ui/jquery-ui.min.css') }}" rel="stylesheet">
        <link href="{{ asset('plugins/fullcalendar/fullcalendar.min.css') }}" rel="stylesheet">

        <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/fullcalendar.min.js') }}" defer></script>
        <script src="{{ asset('plugins/fullcalendar/daygrid/main.min.js') }}" defer></script>

        <script src="{{ asset('js/custom/agenda.index.js') }}" defer></script>
    </main>
@endsection
