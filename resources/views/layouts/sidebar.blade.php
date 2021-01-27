{{--<aside id="slide-out" class="side-nav white fixed">--}}
<aside id="slide-out" class="side-nav white">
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
        @role(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
            @if (Route::has('profissional.show') && auth()->user()->can('ProfissionalController@show'))
                <li class="no-padding{{ Request::is('profissional/*') ? ' active' : ''}}">
                    <a href="{{ route('profissional.show',  App\Traits\UsuarioLogado::getIdProfissionalLogado()) }}"><i class="material-icons">home</i>Página inicial</a>
                </li>
            @endif
        @else
            @if (Route::has('caixa.create') && auth()->user()->can('CaixaController@create'))
                <li class="no-padding{{ Request::is('home*') ? ' active' : ''}}">
                    <a href="{{ route('caixa.create') }}"><i class="material-icons">home</i>Página inicial</a>
                </li>
            @endif
        @endrole
        @if (Route::has('agenda.index') && auth()->user()->can('AgendaController@index'))
            <li class="no-padding{{ Request::is('agenda*') ? ' active' : '' }}">
                <a href="{{ route('agenda.index') }}">
                    <i class="material-icons">today</i>Agenda
                </a>
            </li>
        @endif
            <li><div class="divider"></div></li>

            @if (auth()->user()->can('ComandaController@index') || auth()->user()->can('ComandaController@create'))
            <li class="no-padding{{ Request::is('comanda*') ? ' active' : ''}}">
                <a class="collapsible-header waves-effect waves-grey tooltipped{{ Request::is('comanda*') ? ' active' : ''}}"
                   data-position="top" data-tooltip="Vendas">
                    <i class="material-icons">shopping_cart</i>Comandas<i class="nav-drop-icon material-icons">keyboard_arrow_right</i>
                </a>
                <div class="collapsible-body">
                    <ul>
                    @if (Route::has('comanda.create') && auth()->user()->can('ComandaController@create'))
                        <li><a href="{{ route('comanda.create') }}" class="{{ Request::is('comanda/cadastrar*') ? ' active-page' : ''}}">Criar comanda</a></li>
                    @endif
                    @if (Route::has('comanda.index') && auth()->user()->can('ComandaController@index'))
                        <li><a href="{{ route('comanda.index') }}" class="{{ Request::is('comanda') ? ' active-page' : ''}}">Histórico de vendas</a></li>
                    @endif
                    </ul>
                </div>
            </li>
            @endif
            
            @if (auth()->user()->can('CaixaController@index') 
                || auth()->user()->can('CaixaController@create') 
                || auth()->user()->can('CaixaController@show'))
            <li class="no-padding{{ Request::is('caixa*') ? ' active' : ''}}">
                <a class="collapsible-header waves-effect waves-grey{{ Request::is('caixa*') ? ' active' : ''}}">
                    <i class="material-icons">monetization_on</i>Caixa<i class="nav-drop-icon material-icons">keyboard_arrow_right</i>
                </a>
                <div class="collapsible-body">
                    <ul>
                        @if(App\Traits\Caixa::isCaixaAberto())
                            @if (Route::has('caixa.show') && auth()->user()->can('CaixaController@show'))
                            <li>
                                <a href="{{ route('caixa.show', App\Traits\Caixa::getIdCaixaAberto()) }}"
                                    class="{{ Request::is('caixa/*') ? ' active-page' : ''}}">
                                    Gaveta do caixa
                                </a>
                            </li>
                            @endif
                        @else
                            @if (Route::has('caixa.create') && auth()->user()->can('CaixaController@create'))
                                <li><a href="{{ route('caixa.create') }}" class="{{ Request::is('caixa/cadastrar') ? ' active-page' : ''}}">Abrir novo caixa</a></li>
                            @endif
                        @endif
                        @if (Route::has('caixa.index') && auth()->user()->can('CaixaController@index'))
                            <li><a href="{{ route('caixa.index') }}" class="{{ Request::is('caixa') ? ' active-page' : ''}}">Caixas antigos</a></li>
                        @endif
                    </ul>
                </div>
            </li>
            @endif
            
            @if (Route::has('folha-pagamento.index') && auth()->user()->can('FolhaPagamentoController@index'))
                <li class="no-padding{{ Request::is('folha-pagamento*') ? ' active' : '' }}">
                    <a href="{{ route('folha-pagamento.index') }}">
                        <i class="material-icons">account_balance_wallet</i>Faturamento
                    </a>
                </li>
            @endif

            <li><div class="divider"></div></li>

            @if (Route::has('cliente.index') && auth()->user()->can('ClienteController@index'))
                <li class="no-padding{{ Request::is('cliente*') ? ' active' : '' }}">
                    <a href="{{ route('cliente.index') }}">
                        <i class="material-icons">contacts</i>Clientes
                    </a>
                </li>
            @endif

            @if (Route::has('servico.index') && auth()->user()->can('ServicoController@index'))
                <li class="no-padding{{ Request::is('servico*') ? ' active' : '' }}">
                    <a href="{{ route('servico.index') }}">
                        <i class="material-icons">category</i>Serviços
                    </a>
                </li>
            @endif

            @if (Route::has('produto.index') && auth()->user()->can('ProdutoController@index'))
                <li class="no-padding{{ Request::is('produto*') ? ' active' : ''}}">
                    <a href="{{ route('produto.index') }}">
                        <i class="material-icons">local_mall</i>Produtos
                    </a>
                </li>
            @endif

            @if (Route::has('profissional.index') && auth()->user()->can('ProfissionalController@index'))
                <li class="no-padding{{ Request::is('profissional') ? ' active' : ''}}">
                    <a href="{{ route('profissional.index') }}">
                        <i class="material-icons">group</i>Profissionais
                    </a>
                </li>
            @endif

            @if (Route::has('relatorio') && auth()->user()->can('RelatorioController@index'))
                <!-- <li class="no-padding">
                    <a class="collapsible-header waves-effect waves-grey" href="{{ route('relatorio') }}">
                        <i class="material-icons">trending_up</i>Relatórios
                    </a>
                </li> -->
            @endif
        </ul>
    </div>
</aside>