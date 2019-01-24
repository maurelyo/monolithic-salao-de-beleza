<aside id="slide-out" class="side-nav white fixed">
    <div class="side-nav-wrapper">
        <div class="sidebar-profile">
            <div class="sidebar-profile-image">
                <img src="{{ asset('images/profile-image.png') }}" class="circle" alt="">
            </div>
            <div class="sidebar-profile-info">
                @auth
                    <a href="javascript:void(0);" class="account-settings-link">
                        <p>{{ Auth::user()->name }}</p>
                        <span>{{ Auth::user()->email }}</span>
                    </a>
                @endauth
            </div>
        </div>
        <ul class="sidebar-menu collapsible collapsible-accordion" data-collapsible="accordion">
            <li class="no-padding active">
                <a class="waves-effect waves-grey active"
                   href="{{ route('home') }}">
                    <i class="material-icons">home</i>Página inicial
                </a>
            </li>
            <li><div class="divider"></div></li>
            {{--<li class="no-padding">--}}
                {{--<a class="collapsible-header waves-effect waves-grey"--}}
                   {{--href="{{ route('home') }}">--}}
                    {{--<i class="material-icons">today</i>Agenda--}}
                {{--</a>--}}
            {{--</li>--}}
            <li class="no-padding">
                <a class="collapsible-header waves-effect waves-grey"
                   href="{{ route('cliente.index') }}">
                    <i class="material-icons">contacts</i>Clientes
                </a>
            </li>
            <li class="no-padding">
                <a class="collapsible-header waves-effect waves-grey"
                   href="{{ route('profissional.index') }}">
                    <i class="material-icons">group</i>Profissionais
                </a>
            </li>
            <li class="no-padding">
                <a class="collapsible-header waves-effect waves-grey"
                   href="{{ route('servico.index') }}">
                    <i class="material-icons">category</i>Serviços
                </a>
            </li>
            <li class="no-padding">
                <a class="collapsible-header waves-effect waves-grey"
                   href="{{ route('produto.index') }}">
                    <i class="material-icons">local_mall</i>Produtos
                </a>
            </li>
            <li><div class="divider"></div></li>
            <li class="no-padding">
                <a class="collapsible-header waves-effect waves-grey tooltipped"
                   data-position="top" data-tooltip="Vendas">
                    <i class="material-icons">add_shopping_cart</i>Comandas<i class="nav-drop-icon material-icons">keyboard_arrow_right</i>
                </a>
                <div class="collapsible-body">
                    <ul>
                        <li><a href="{{ route('comanda.create') }}">Nova comanda</a></li>
                        <li><a href="{{ route('comanda.index') }}">Histórico de vendas</a></li>
                    </ul>
                </div>
            </li>
            <li class="no-padding">
                <a class="collapsible-header waves-effect waves-grey">
                    <i class="material-icons">monetization_on</i>Caixa<i class="nav-drop-icon material-icons">keyboard_arrow_right</i>
                </a>
                <div class="collapsible-body">
                    <ul>
                        @if(App\Traits\Caixa::isCaixaAberto())
                            <li>
                                @if (Route::has('caixa.show'))
                                    <a href="{{ route('caixa.show', App\Traits\Caixa::getIdCaixaAberto()) }}">
                                        Gaveta do caixa
                                    </a>
                                @endif
                            </li>
                        @else
                            <li><a href="{{ route('caixa.create') }}">Abrir novo caixa</a></li>
                        @endif
                        <li><a href="{{ route('caixa.index') }}">Caixas antigos</a></li>
                    </ul>
                </div>
            </li>
            {{--<li class="no-padding">--}}
                {{--<a class="collapsible-header waves-effect waves-grey" href="{{ route('relatorio') }}">--}}
                    {{--<i class="material-icons">trending_up</i>Relatórios--}}
                {{--</a>--}}
            {{--</li>--}}
        </ul>
    </div>
</aside>