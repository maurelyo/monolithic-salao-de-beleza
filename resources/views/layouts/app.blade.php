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

    <!-- Theme Scripts-->
    <script src="{{ asset('js/alpha.min.js') }}" defer></script>
    <script src="{{ asset('js/custom.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">
    <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('plugins/materialize/css/materialize.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/material-preloader/css/materialPreloader.min.css') }}" rel="stylesheet">

    <!-- Theme Styles-->
    <link href="{{ asset('css/alpha.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="http://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="http://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>
{{--@yield('layouts.sidebar')--}}
{{--@show--}}
{{--@section('layouts.sidebar')--}}
@yield('content')
{{--<ul class="navbar-nav ml-auto">--}}
    {{--<!-- Authentication Links -->--}}
    {{--@guest--}}
        {{--<li class="nav-item">--}}
            {{--<a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>--}}
        {{--</li>--}}
        {{--@if (Route::has('register'))--}}
            {{--<li class="nav-item">--}}
                {{--<a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>--}}
            {{--</li>--}}
        {{--@endif--}}
    {{--@else--}}
        {{--<li class="nav-item dropdown">--}}
            {{--<a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>--}}
                {{--{{ Auth::user()->name }} <span class="caret"></span>--}}
            {{--</a>--}}

            {{--<div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">--}}
                {{--<a class="dropdown-item" href="{{ route('logout') }}"--}}
                   {{--onclick="event.preventDefault();--}}
                                                             {{--document.getElementById('logout-form').submit();">--}}
                    {{--{{ __('Logout') }}--}}
                {{--</a>--}}

                {{--<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">--}}
                    {{--@csrf--}}
                {{--</form>--}}
            {{--</div>--}}
        {{--</li>--}}
    {{--@endguest--}}
{{--</ul>--}}
{{--    @extends('layouts.footer')--}}
</body>
</html>
