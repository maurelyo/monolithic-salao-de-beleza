<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('plugins/jquery/jquery-2.2.0.min.js') }}" defer></script>
    <script src="{{ asset('plugins/materialize/js/materialize.min.js') }}" defer></script>
    <script src="{{ asset('plugins/material-preloader/js/materialPreloader.min.js') }}" defer></script>
    <script src="{{ asset('plugins/jquery-blockui/jquery.blockui.js') }}" defer></script>
    <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
    <script src="{{ asset('plugins/google-code-prettify/prettify.js') }}" defer></script>
    <script src="{{ asset('plugins/sweetalert/sweetalert.min.js') }}" defer></script>

    <!-- Theme Scripts-->
    <script src="{{ asset('js/alpha.js') }}" defer></script>

    <!-- Fonts -->
    <link href="//fonts.gstatic.com" rel="dns-prefetch">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icons8-nails-480.png') }}"/>
    <link href="{{ asset('plugins/materialize/css/materialize.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/material-preloader/css/materialPreloader.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/select2/css/select2.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/google-code-prettify/prettify.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/sweetalert/sweetalert.css') }}" rel="stylesheet">

    <!-- Theme Styles-->
    <link href="{{ asset('css/alpha.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="http://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="http://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>
@auth()
@extends('layouts.loader')
<div class="mn-content fixed-sidebar">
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
                                <i class="material-icons">exit_to_app</i>Sair com segurança
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </aside>
    @include('layouts.sidebar')
    @yield('content')
    {{--@include('layouts.footer')--}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    <script type="text/javascript" defer>
        var message = null;
        @if(session()->has('message'))
            message = @json(session()->get('message'));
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
