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
                    <div class="card-content">
                        <span class="card-title">Líquido a receber</span>
                        @if ($totalRetirada > 0)
                            <span class="stats-counter green-text text-darken-4">
                                    R$<span class="counter">{{ \App\Utils\Utils::money($totalRetirada) }}</span>
                                </span>
                            <div class="percent-info green-text"><i class="material-icons">trending_up</i></div>
                        @elseif($totalRetirada == 0)
                            <span class="stats-counter">R$<span class="counter">{{ \App\Utils\Utils::money($totalRetirada) }}</span></span>
                        @else
                            <span class="stats-counter red-text text-darken-4">
                                    R$<span class="counter">{{ \App\Utils\Utils::money($totalRetirada) }}</span>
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
                    <div class="card hoverable small">
                        <div class="card-image">
                            <img src="{{ asset('images/profile_bg.png') }}" alt="">
                            <h4>
                                {{ str_replace('00', '', strftime('%Hh%M', strtotime($evento->dt_inicial))) }}
                                <small>até</small>
                                {{ str_replace('00', '', strftime('%Hh%M', strtotime($evento->dt_final))) }}
                                <br>
{{--                                <small>{{ str_replace('00', '', strftime('%d de %B', strtotime($evento->dt_final))) }}</small>--}}
                            </h4>
                            {{--<span class="card-title">{{ $evento->no_cliente }}</span>--}}
                        </div>
                        <div class="card-content">
                            <img src="{{ asset('images/profile-image-1.png') }}"
                                 class="circle left image-profile-card-image" alt="{{ $evento->no_cliente }}">
                            <p class="right">{{ $evento->no_cliente }} {{ $evento->no_servico }}</p>
                        </div>
                        <div class="card-action">
                            <a href="tel:{{ $evento->nu_telefone }}" class="tooltipped"
                               data-position="bottom" data-tooltip="Ligar">
                                <i class="material-icons">call</i>
                            </a>
                            <a href="https://api.whatsapp.com/send?phone=5561984940134" class="tooltipped"
                               data-position="bottom" data-tooltip="WhatsApp">
                                <i class="material-icons">edit</i>
                            </a>
                        </div>
                    </div>
                </div>
                {{--<div class="col s12 m4">--}}
                    {{--<div class="card">--}}
                        {{--<div class="card-content">--}}
                            {{--<div class="row">--}}
                                {{--<div class="col s12">--}}
                                    {{--<span class="card-title">--}}
                                        {{--<i class="material-icons m-t-xs prefix grey-text">event</i>--}}
                                        {{--Próximo atendimento--}}
                                    {{--</span>--}}
                                    {{--<div class="message-list">--}}
                                        {{--<div class="info-item message-item">--}}
                                            {{--<div class="message-info">--}}
                                                {{--<div class="message-author">--}}
                                                    {{--<h4>{{ strftime('%d %b, %Hh%M', strtotime($evento->dt_inicial)) }}</h4>--}}
                                                {{--</div>--}}
                                                {{--<small>--}}
                                                    {{--{{ $evento->no_servico }}--}}
                                                    {{--<b>{{ isset($evento->no_profissional) ? '(' . $evento->no_profissional . ')' : '' }}</b>--}}
                                                {{--</small>--}}
                                            {{--</div>--}}
                                        {{--</div>--}}
                                    {{--</div>--}}
                                {{--</div>--}}
                            {{--</div>--}}
                        {{--</div>--}}
                    {{--</div>--}}
                {{--</div>--}}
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