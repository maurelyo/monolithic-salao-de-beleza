<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Admin') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('plugins/jquery/jquery-3.3.1.min.js') }}" defer></script>
    <script src="{{ asset('plugins/materialize/js/materialize.min.js') }}" defer></script>
    <script src="{{ asset('plugins/jquery-blockui/jquery.blockui.js') }}" defer></script>
    <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
    <script src="{{ asset('plugins/google-code-prettify/prettify.js') }}" defer></script>
    <script src="{{ asset('plugins/sweetalert/sweetalert.min.js') }}" defer></script>
    <script src="{{ asset('js/custom/confirmacao.js') }}" defer></script>

    <!-- Theme Scripts-->
    <script src="{{ asset('js/alpha.js') }}" defer></script>

    <!-- Fonts -->
    <link href="//fonts.gstatic.com" rel="dns-prefetch">
    <link href="{{ asset('css/_fonts.css') }}" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('images/icons8-nails-480.png') }}" rel="shortcut icon" type="image/png"/>
    <link href="{{ asset('plugins/materialize/css/materialize.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/select2/css/select2.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/google-code-prettify/prettify.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/sweetalert/sweetalert.css') }}" rel="stylesheet">

    <!-- Theme Styles-->
    <link href="{{ asset('css/alpha.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body>
@include('layouts.loader')
@auth()
{{--<div class="mn-content fixed-sidebar">--}}
<div class="mn-content">
    @include('layouts.navbar')
    @include('pesquisa.rapida')
    <aside id="chat-sidebar" class="side-nav white">
        <div class="side-nav-wrapper">
            <div id="sidebar-chat-tab" class="col s12 sidebar-messages right-sidebar-panel">
                <div class="sidebar-account-settings show" style="display: block;">
                    <ul>
                        <li class="no-padding">
                            <a class="waves-effect waves-grey" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="material-icons">power_settings_new</i>Sair com segurança
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </aside>
    @include('layouts.sidebar')
    @yield('content')
    @include('layouts.footer')
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    <script type="text/javascript" defer>
        var message = null;
        <?php
            $arrErrorMessage = [];
            foreach ($errors->all() as $message) {
                $arrErrorMessage[] = ['text' => $message, 'class' => 'red'];
            }
            echo 'message = ' . json_encode($arrErrorMessage) . ';';
        ?>
        @if(session()->has('message') && empty($arrErrorMessage))
            message = @json([session()->get('message')]);
        @endif
    </script>
    <script src="{{ asset('js/custom.js') }}" defer></script>
</div>
@endauth
@guest
    @yield('content')
@endguest
</body>
</html>
