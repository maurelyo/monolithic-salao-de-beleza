@extends('layouts.app')

@section('content')
    <div class="loader-bg"></div>
    <div class="loader">
        <div class="preloader-wrapper big active">
            <div class="spinner-layer spinner-blue">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                    <div class="circle"></div>
                </div><div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
            <div class="spinner-layer spinner-teal lighten-1">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                    <div class="circle"></div>
                </div><div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
            <div class="spinner-layer spinner-yellow">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                    <div class="circle"></div>
                </div><div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
            <div class="spinner-layer spinner-green">
                <div class="circle-clipper left">
                    <div class="circle"></div>
                </div><div class="gap-patch">
                    <div class="circle"></div>
                </div><div class="circle-clipper right">
                    <div class="circle"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="mn-content fixed-sidebar">
        @extends('layouts.navbar')
        <div class="search-results">
            <div class="container search-container">
                <div class="row">
                    <div class="col s12 search-head">
                        <div class="row">
                            <div class="col s12">
                                <div class="left">
                                    <p class="search-results-title">Quick search results</p>
                                    <p class="search-filter left">
                                        <input type="checkbox" class="filled-in" id="filled-in-box" checked/>
                                        <label for="filled-in-box">Google search</label>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="res-not-found">No results found</div>
                    </div>
                    <div class="col s12 m4 search-result-container">
                        <div class="card card-transparent">
                            <div class="row valign-wrapper">
                                <div class="col s3">
                                    <img src="images/profile-image-1.png" alt="" class="circle responsive-img z-depth-1">
                                </div>
                                <div class="col s9">
                                        <span class="search-result-text">
                                            Search <span class="search-text search-result-highlight"></span><br><span class="secondary-search-text">Last active 2 days ago</span>
                                        </span>
                                </div>
                            </div>
                        </div>
                        <div class="card card-transparent">
                            <div class="row valign-wrapper">
                                <div class="col s3">
                                    <img src="images/profile-image-3.jpg" alt="" class="circle responsive-img z-depth-1">
                                </div>
                                <div class="col s9">
                                        <span class="search-result-text">
                                            News about <span class="search-text search-result-highlight"></span><br><span class="secondary-search-text">23 Blogs</span>
                                        </span>
                                </div>
                            </div>
                        </div>
                        <div class="card card-transparent">
                            <div class="row valign-wrapper">
                                <div class="col s3">
                                    <img src="images/profile-image.png" alt="" class="circle responsive-img z-depth-1">
                                </div>
                                <div class="col s9">
                                        <span class="search-result-text">
                                            Tom King (Works at <span class="search-text search-result-highlight"></span>)<br><span class="secondary-search-text">Avaible for freelance work</span>
                                        </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col s12 m4 search-result-container">
                        <div class="card card-transparent ">
                            <div class="row valign-wrapper">
                                <div class="col s3">
                                    <span class="z-depth-1 circle search-circle indigo lighten-1">F</span>
                                </div>
                                <div class="col s9">
                                        <span class="search-result-text">
                                            <span class="search-text search-result-highlight"></span> on Facebook<br><span class="secondary-search-text"><a href="#">View website</a></span>
                                        </span>
                                </div>
                            </div>
                        </div>
                        <div class="card card-transparent">
                            <div class="row valign-wrapper">
                                <div class="col s3">
                                    <span class="z-depth-1 circle search-circle light-blue lighten-1">T</span>
                                </div>
                                <div class="col s9">
                                        <span class="search-result-text">
                                            <span class="search-text search-result-highlight"></span> on Twitter<br><span class="secondary-search-text"><a href="#">View website</a></span>
                                        </span>
                                </div>
                            </div>
                        </div>
                        <div class="card card-transparent">
                            <div class="row valign-wrapper">
                                <div class="col s3">
                                    <span class="z-depth-1 circle search-circle red darken-1">G</span>
                                </div>
                                <div class="col s9">
                                        <span class="search-result-text">
                                            Google+ <span class="search-text search-result-highlight"></span><br><span class="secondary-search-text"><a href="#">View website</a></span>
                                        </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col s12 m4 search-result-container">
                        <div class="card card-transparent">
                            <div class="card-content first">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sunt in culpa qui<span class="search-text search-result-highlight"></span> quis.</p>
                            </div>
                            <div class="card-action">
                                <span class="grey-text">Yesterday, 4:56 PM</span>
                            </div>
                        </div>
                        <div class="card card-transparent">
                            <div class="card-content">
                                <p>Sunt in culpa qui <span class="search-text search-result-highlight"></span> officia deserunt mollit anim id est laborum. officia deserunt mollit anim id est laborum officia deserunt mollit anim</p>
                            </div>
                            <div class="card-action">
                                <span class="grey-text">27 January 2016</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <aside id="chat-sidebar" class="side-nav white">
            <div class="side-nav-wrapper">
                <div class="col s12">
                    <ul class="tabs tab-demo" style="width: 100%;">
                        <li class="tab col s3"><a href="#sidebar-chat-tab" class="active">chat</a></li>
                        <li class="tab col s3"><a href="#sidebar-more-tab">settings</a></li>
                    </ul>
                </div>
                <div id="sidebar-chat-tab" class="col s12 sidebar-messages right-sidebar-panel">
                    <p class="right-sidebar-heading">CHAT LIST</p>
                    <div class="chat-list">
                        <a href="javascript:void(0)" class="chat-message">
                            <div class="chat-item">
                                <div class="chat-item-image">
                                    <img src="images/profile-image.png" class="circle" alt="">
                                </div>
                                <div class="chat-item-info">
                                    <p class="chat-name">John Doe</p>
                                    <span class="chat-message">Hello</span>
                                </div>
                            </div>
                        </a>
                        <a href="javascript:void(0)" class="chat-message">
                            <div class="chat-item">
                                <div class="chat-item-image">
                                    <img src="images/profile-image-1.png" class="circle" alt="">
                                </div>
                                <div class="chat-item-info">
                                    <p class="chat-name">Tom Simpson</p>
                                    <span class="chat-message">How are you?</span>
                                </div>
                            </div>
                        </a>
                        <a href="javascript:void(0)" class="chat-message">
                            <div class="chat-item">
                                <div class="chat-item-image">
                                    <img src="images/profile-image-3.jpg" class="circle" alt="">
                                </div>
                                <div class="chat-item-info">
                                    <p class="chat-name">Alan Grey</p>
                                    <span class="chat-message">Call me later</span></div>
                            </div>
                        </a>
                        <a href="javascript:void(0)" class="chat-message">
                            <div class="chat-item">
                                <div class="chat-item-image">
                                    <img src="images/profile-image.png" class="circle" alt="">
                                </div>
                                <div class="chat-item-info">
                                    <p class="chat-name">Michael Fisher</p>
                                    <span class="chat-message">How's it going?</span>
                                </div>
                            </div>
                        </a>
                        <a href="javascript:void(0)" class="chat-message">
                            <div class="chat-item">
                                <div class="chat-item-image">
                                    <img src="images/profile-image-1.png" class="circle" alt="">
                                </div>
                                <div class="chat-item-info">
                                    <p class="chat-name">Amily Lee</p>
                                    <span class="chat-message">We're good</span>
                                </div>
                            </div>
                        </a>
                        <a href="javascript:void(0)" class="chat-message">
                            <div class="chat-item">
                                <div class="chat-item-image">
                                    <img src="images/profile-image.png" class="circle" alt="">
                                </div>
                                <div class="chat-item-info">
                                    <p class="chat-name">Sandra Smith</p>
                                    <span class="chat-message">See you later!</span>
                                </div>
                            </div>
                        </a>
                        <a href="javascript:void(0)" class="chat-message">
                            <div class="chat-item">
                                <div class="chat-item-image">
                                    <img src="images/profile-image-3.jpg" class="circle" alt="">
                                </div>
                                <div class="chat-item-info">
                                    <p class="chat-name">Sandra Smith</p>
                                    <span class="chat-message">Can we meet?</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="chat-sidebar-options">
                        <a href="#" class="left"><i class="material-icons">edit</i></a>
                        <a href="#" class="right"><i class="material-icons">settings</i></a>
                    </div>
                </div>
                <div id="sidebar-more-tab" class="col s12 sidebar-more right-sidebar-panel">
                    <p class="right-sidebar-heading">SYSTEM</p>
                    <div class="settings-list">
                        <div class="setting-item">
                            <div class="setting-text">Notifications</div>
                            <div class="setting-set">
                                <div class="switch">
                                    <label>
                                        <input type="checkbox" checked>
                                        <span class="lever"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-text">Quick Results</div>
                            <div class="setting-set">
                                <div class="switch">
                                    <label>
                                        <input type="checkbox" checked>
                                        <span class="lever"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-text">Auto Updates</div>
                            <div class="setting-set">
                                <div class="switch">
                                    <label>
                                        <input type="checkbox">
                                        <span class="lever"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="right-sidebar-heading">ACCOUNT</p>
                    <div class="settings-list">
                        <div class="setting-item">
                            <div class="setting-text">Offline Mode</div>
                            <div class="setting-set">
                                <div class="switch">
                                    <label>
                                        <input type="checkbox">
                                        <span class="lever"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-text">Location</div>
                            <div class="setting-set">
                                <div class="switch">
                                    <label>
                                        <input type="checkbox">
                                        <span class="lever"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-text">Show Offline Users</div>
                            <div class="setting-set">
                                <div class="switch">
                                    <label>
                                        <input type="checkbox">
                                        <span class="lever"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-text">Save History</div>
                            <div class="setting-set">
                                <div class="switch">
                                    <label>
                                        <input type="checkbox">
                                        <span class="lever"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
        <aside id="chat-messages" class="side-nav white">
            <p class="sidebar-chat-name">Tom Simpson<a href="#" data-activates="chat-messages" class="chat-message-link"><i class="material-icons">keyboard_arrow_right</i></a></p>
            <div class="messages-container">
                <div class="message-wrapper them">
                    <div class="circle-wrapper"><img src="images/profile-image-1.png" class="circle" alt=""></div>
                    <div class="text-wrapper">Lorem Ipsum</div>
                </div>
                <div class="message-wrapper me">
                    <div class="circle-wrapper"><img src="images/profile-image-3.jpg" class="circle" alt=""></div>
                    <div class="text-wrapper">Integer in faucibus diam?</div>
                </div>
                <div class="message-wrapper them">
                    <div class="circle-wrapper"><img src="images/profile-image-1.png" class="circle" alt=""></div>
                    <div class="text-wrapper">Vivamus quis neque volutpat, hendrerit justo vitae, suscipit dui</div>
                </div>
                <div class="message-wrapper me">
                    <div class="circle-wrapper"><img src="images/profile-image-3.jpg" class="circle" alt=""></div>
                    <div class="text-wrapper">Suspendisse condimentum tortor et lorem pretium</div>
                </div>
                <div class="message-wrapper them">
                    <div class="circle-wrapper"><img src="images/profile-image-1.png" class="circle" alt=""></div>
                    <div class="text-wrapper">dolore eu fugiat nulla pariatur</div>
                </div>
                <div class="message-wrapper me">
                    <div class="circle-wrapper"><img src="images/profile-image-3.jpg" class="circle" alt=""></div>
                    <div class="text-wrapper">Duis maximus leo eget massa porta</div>
                </div>
            </div>
            <div class="message-compose-box">
                <div class="input-field">
                    <input placeholder="Write message" id="message_compose" type="text">
                </div>
            </div>
        </aside>
        @extends('layouts.sidebar')
        <main class="mn-inner inner-active-sidebar">
            <div class="middle-content">
                <div class="row no-m-t no-m-b">
                    <div class="col s12 m12 l4">
                        <div class="card stats-card">
                            <div class="card-content">
                                <div class="card-options">
                                    <ul>
                                        <li class="red-text"><span class="badge cyan lighten-1">gross</span></li>
                                    </ul>
                                </div>
                                <span class="card-title">Sales</span>
                                <span class="stats-counter">$<span class="counter">48190</span><small>This week</small></span>
                            </div>
                            <div id="sparkline-bar"></div>
                        </div>
                    </div>
                    <div class="col s12 m12 l4">
                        <div class="card stats-card">
                            <div class="card-content">
                                <div class="card-options">
                                    <ul>
                                        <li><a href="javascript:void(0)"><i class="material-icons">more_vert</i></a></li>
                                    </ul>
                                </div>
                                <span class="card-title">Page views</span>
                                <span class="stats-counter"><span class="counter">83710</span><small>This month</small></span>
                            </div>
                            <div id="sparkline-line"></div>
                        </div>
                    </div>
                    <div class="col s12 m12 l4">
                        <div class="card stats-card">
                            <div class="card-content">
                                <span class="card-title">Reports</span>
                                <span class="stats-counter"><span class="counter">23230</span><small>Last week</small></span>
                                <div class="percent-info green-text">8% <i class="material-icons">trending_up</i></div>
                            </div>
                            <div class="progress stats-card-progress">
                                <div class="determinate" style="width: 70%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row no-m-t no-m-b">
                    <div class="col s12 m12 l8">
                        <div class="card visitors-card">
                            <div class="card-content">
                                <div class="card-options">
                                    <ul>
                                        <li><a href="javascript:void(0)" class="card-refresh"><i class="material-icons">refresh</i></a></li>
                                    </ul>
                                </div>
                                <span class="card-title">Visitors<span class="secondary-title">Showing stats from the last week</span></span>
                                <div id="flotchart1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col s12 m12 l4">
                        <div class="card server-card">
                            <div class="card-content">
                                <div class="card-options">
                                    <ul>
                                        <li class="red-text"><span class="badge blue-grey lighten-3">optimal</span></li>
                                    </ul>
                                </div>
                                <span class="card-title">Server Load</span>
                                <div class="server-load row">
                                    <div class="server-stat col s4">
                                        <p>167GB</p>
                                        <span>Usage</span>
                                    </div>
                                    <div class="server-stat col s4">
                                        <p>320GB</p>
                                        <span>Space</span>
                                    </div>
                                    <div class="server-stat col s4">
                                        <p>57.4%</p>
                                        <span>CPU</span>
                                    </div>
                                </div>
                                <div class="stats-info">
                                    <ul>
                                        <li>Google Chrome<div class="percent-info green-text right">32% <i class="material-icons">trending_up</i></div></li>
                                        <li>Safari<div class="percent-info red-text right">20% <i class="material-icons">trending_down</i></div></li>
                                        <li>Mozilla Firefox<div class="percent-info green-text right">18% <i class="material-icons">trending_up</i></div></li>
                                    </ul>
                                </div>
                                <div id="flotchart2"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="inner-sidebar">
                <span class="inner-sidebar-title">New Messages</span>
                <div class="message-list">
                    <div class="info-item message-item"><img class="circle" src="images/profile-image-2.png" alt=""><div class="message-info"><div class="message-author">Ned Flanders</div><small>3 hours ago</small></div></div>
                    <div class="info-item message-item"><img class="circle" src="images/profile-image.png" alt=""><div class="message-info"><div class="message-author">Peter Griffin</div><small>4 hours ago</small></div></div>
                    <div class="info-item message-item"><img class="circle" src="images/profile-image-1.png" alt=""><div class="message-info"><div class="message-author">Lisa Simpson</div><small>2 days ago</small></div></div>
                </div>
                <span class="inner-sidebar-title">Events</span>
                <span class="info-item">Envato meeting<span class="new badge">12</span></span>
                <div class="inner-sidebar-divider"></div>
                <span class="info-item">Google I/O</span>
                <div class="inner-sidebar-divider"></div>
                <span class="info-item disabled">No more events scheduled</span>
                <div class="inner-sidebar-divider"></div>

                <span class="inner-sidebar-title">Stats <i class="material-icons">trending_up</i></span>
                <div class="sidebar-radar-chart"><canvas id="radar-chart" width="170" height="140"></canvas></div>
            </div>
        </main>
    </div>
    <div class="left-sidebar-hover"></div>

    <!-- Styles -->
    <link href="{{ asset('plugins/weather-icons-master/css/weather-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/metrojs/MetroJs.min.css') }}" rel="stylesheet">

    <!-- Scripts -->
    {{--<script src="{{ asset('plugins/jquery/jquery-2.2.0.min.js') }}" defer></script>--}}
    <script src="{{ asset('plugins/waypoints/jquery.waypoints.min.js') }}" defer></script>
    <script src="{{ asset('plugins/counter-up-master/jquery.counterup.min.js') }}" defer></script>
    <script src="{{ asset('plugins/jquery-sparkline/jquery.sparkline.min.js') }}" defer></script>
    <script src="{{ asset('plugins/chart.js/chart.min.js') }}" defer></script>
    <script src="{{ asset('plugins/flot/jquery.flot.min.js') }}" defer></script>
    <script src="{{ asset('plugins/flot/jquery.flot.time.min.js') }}" defer></script>
    <script src="{{ asset('plugins/flot/jquery.flot.symbol.min.js') }}" defer></script>
    <script src="{{ asset('plugins/flot/jquery.flot.resize.min.js') }}" defer></script>
    <script src="{{ asset('plugins/flot/jquery.flot.tooltip.min.js') }}" defer></script>
    <script src="{{ asset('plugins/curvedlines/curvedLines.js') }}" defer></script>
    <script src="{{ asset('plugins/peity/jquery.peity.min.js') }}" defer></script>
    <script src="{{ asset('js/pages/dashboard.js') }}" defer></script>

@endsection
