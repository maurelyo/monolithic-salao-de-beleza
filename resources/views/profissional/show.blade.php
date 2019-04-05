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
                    {{--<div id="sparkline-bar"></div>--}}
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
                    <div class="card-options">
                        <ul>
                            @if (Route::has('folha-pagamento.show'))
                                <li>
                                    <a href="{{ route("folha-pagamento.show",[
                                                        $profissional,
                                                        $dtInicial->format('Y-m-d'),
                                                        $dtFinal->format('Y-m-d')
                                                    ]) }}"
                                       class="tooltipped"
                                       data-position="bottom" data-tooltip="Detalhar">
                                        <i class="material-icons grey-text text-darken-1">find_in_page</i>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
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
                </div>
            </div>
        </div>
        <div class="row">
                @forelse($eventos as $evento)
                <div class="col s12 m4">
                    <div class="card hoverable">
                        <div class="card-image">
                            <img src="{{ asset('images/profile_bg.png') }}" width="75px" alt="">
                            <p>
                                <h4>
                                    {{ str_replace('00', '', strftime('%Hh%M', strtotime($evento->dt_inicial))) }}
                                    <small>-</small>
                                    {{ str_replace('00', '', strftime('%Hh%M', strtotime($evento->dt_final))) }}
                                </h4>
                                <h6>{{ str_replace('00', '', strftime('%d de %B', strtotime($evento->dt_final))) }}</h6>
                            </p>
                        </div>
                        <div class="card-content">
                            <img src="{{ asset('images/profile-image-1.png') }}"
                                 class="circle left image-profile-card-image" alt="{{ $evento->no_cliente }}">
                            <div class="row m-t-n-md">
                                <div class="col 12">
                                    <h5>{{ $evento->no_cliente }}</h5>
                                    <h6>{{ $evento->no_servico }}</h6>
                                </div>
                            </div>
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
                                            WhatsApp
                                        </div>
                                    </a>
                                </div>
                            </div>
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