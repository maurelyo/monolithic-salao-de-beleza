<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
</head>
<body>

<main class="mn-inner">
    <div id='calendar'></div>

    <link href="{{ asset('plugins/jquery-ui/jquery-ui.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/fullcalendar/fullcalendar.min.css') }}" rel="stylesheet">

    <script src="{{ asset('plugins/jquery/jquery-3.3.1.min.js') }}" defer></script>
    <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}" defer></script>
    <script src="{{ asset('plugins/fullcalendar/fullcalendar.min.js') }}" defer></script>
    <script src="{{ asset('plugins/fullcalendar/daygrid/main.min.js') }}" defer></script>

    <script src="{{ asset('js/custom/agenda.index.js') }}" defer></script>
</main>
</body>
</html>
{{--@endsection--}}
