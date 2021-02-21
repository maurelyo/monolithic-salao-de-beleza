@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m4">
                <div class="card stats-card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li class="red-text"><span class="badge cyan lighten-1">bruto</span></li>
                            </ul>
                        </div>
                        <span class="card-title">Total de serviços</span>
                        <span class="stats-counter">R$<span class="counter"> {{ \App\Utils\Utils::money($totalServico) }}</span><small>Este mês</small></span>
                    </div>
                </div>
            </div>
            <div class="col s12 m4">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="card-title">Total de descontos</span>
                        <span class="stats-counter">R$<span class="counter">{{ \App\Utils\Utils::money($totalRetirada) }}</span><small>Este mês</small></span>
                    </div>
                </div>
            </div>
            <div class="col s12 m4">
                <div class="card stats-card">
                    <div class="card-content">
                        <span class="card-title">Líquido a receber</span>
                        @if (($totalServico - $totalRetirada) > 0)
                            <span class="stats-counter green-text text-darken-4">
                                    R$<span class="counter">{{ \App\Utils\Utils::money($totalServico - $totalRetirada) }}</span>
                                </span>
                            <div class="percent-info green-text"><i class="material-icons">trending_up</i></div>
                        @elseif(($totalServico - $totalRetirada) == 0)
                            <span class="stats-counter">R$<span class="counter">{{ \App\Utils\Utils::money($totalServico - $totalRetirada) }}</span></span>
                        @else
                            <span class="stats-counter red-text text-darken-4">
                                    R$<span class="counter">{{ \App\Utils\Utils::money($totalServico - $totalRetirada) }}</span>
                                </span>
                            <div class="percent-info red-text"><i class="material-icons">trending_down</i></div>
                        @endif
                    </div>
                    <div class="card-action center-align">
                        @if (Route::has('folha-pagamento.show') && auth()->user()->can('FolhaPagamentoController@show'))
                            <a class="waves-effect waves-light btn-flat tooltipped"
                               href="{{ route("folha-pagamento.show",[
                                    $profissional,
                                    $dtInicial->format('Y-m-d'),
                                    $dtFinal->format('Y-m-d')
                            ]) }}"
                               data-position="bottom" data-tooltip="Consultar">
                                <i class="material-icons left">find_in_page</i>Lançamentos mensais
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @if ($eventos->all())
        <div class="row">
            <div class="col s12">
                <div class="page-title">Próximos atendimentos</div>
            </div>
        </div>
        @endif
        <div class="row">
                @forelse($eventos as $evento)
                <div class="col s12 m4">
                    <div class="card hoverable card-profissional-prox-cliente">
                        <div class="card-image">
{{--                            <img src="{{ asset('images/profile_bg.png') }}" width="75px" alt="">--}}
                            <h4>
                                {{ str_replace('00', '', strftime('%Hh%M', strtotime($evento->dt_inicial))) }}
                                <small>até</small>
                                {{ str_replace('00', '', strftime('%Hh%M', strtotime($evento->dt_final))) }}
                            </h4>
                            <h6>{{ str_replace('00', '', strftime('%d de %B', strtotime($evento->dt_final))) }}</h6>
                        </div>
                        <div class="card-content">
                            <img src="{{ asset('images/profile-image-1.png') }}"
                                 class="circle image-profile-card-image" alt="{{ $evento->no_cliente }}">
                            <div class="row status">
                                <div class="col s12 center">
                                    @if($evento->in_confirmado === true)
                                        <i class="material-icons green-text text-lighten-1">check_circle</i><h6 class="m-l-xxs grey-text">Presença confirmada</h6>
                                    @elseif($evento->in_confirmado === false)
                                        <i class="material-icons red-text red-lighten-1">cancel</i><h6 class="m-l-xxs grey-text">Atendimento cancelado por cliente</h6>
                                    @else
                                        <i class="material-icons grey-text">warning</i><h6 class="m-l-xxs grey-text">Sem confirmação de presença</h6>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="col s2 offset-s5">
                                    <div class="divider"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col s12 center">
                                    <h5>{{ $evento->no_cliente }}</h5>
                                    <h6>{{ $evento->no_servico }}</h6>
                                </div>
                            </div>
                            @hasanyrole(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN . '|' . \App\Domain\PerfilEntity::NO_PERFIL_SECRETARIA)
                            <div class="row">
                                <div class="col s6 center no-p-h">
                                    <a href="tel:{{ $evento->nu_telefone }}">
                                        <div class="chip">
                                            <img src="{{ asset('images/logo_phone.png') }}" alt="Contact Person">
                                            Ligar
                                        </div>
                                    </a>
                                </div>
                                <div class="col s6 center no-p-h">
                                    <a href="https://api.whatsapp.com/send?phone=55{{preg_replace("/[^0-9.]/", "", $evento->nu_telefone)}}">
                                        <div class="chip">
                                            <img src="{{ asset('images/logo_whatsapp.png') }}" alt="Contact Person">
                                            Conversar
                                        </div>
                                    </a>
                                </div>
                            </div>
                            @endhasanyrole
                        </div>
                    </div>
                </div>
                @empty
                    <div class="no-content">
                        <i class="material-icons">event</i>
                        <p>
                            Nenhum agendamento futuro
                        </p>
                    </div>
                @endforelse
        </div>
    </main>
@endsection