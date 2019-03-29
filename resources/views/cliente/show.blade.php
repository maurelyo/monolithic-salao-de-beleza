@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Cliente</div>
            </div>
            <div class="col s12 m4 l3">
                <div class="card">
                    <div class="card-options">
                        <ul>
                            <li>
                                @if (Route::has('cliente.edit'))
                                    <a href="{{ route('cliente.edit', $cliente) }}" class="tooltipped"
                                       data-position="bottom" data-tooltip="Editar">
                                        <i class="material-icons">edit</i>
                                    </a>
                                @endif
                            </li>
                        </ul>
                    </div>
                    <div class="card-content center-align">
                        <img src="{{ asset('images/profile-image-1.png') }}" class="responsive-img circle" width="128px" alt="">
                        <p class="m-t-lg flow-text">{{ $cliente->no_cliente }}</p>
                        <div class="stats-info left-align">
                            <ul>
                                <li><div class="percent-info left m-r-md"><i class="material-icons grey-text">phone</i></div>{{ $cliente->nu_telefone }}</li>
                                <li>
                                    <div class="percent-info left m-r-md"><i class="material-icons grey-text">email</i></div>
                                    @if($cliente->dt_nascimento){{ $cliente->no_email }}@else<i>Não informado</i>@endif
                                </li>
                                <li>
                                    <div class="percent-info left m-r-md"><i class="material-icons grey-text">cake</i></div>
                                    @if($cliente->dt_nascimento){{ date('d/m/Y', strtotime($cliente->dt_nascimento)) }}@else<i>Não informado</i>@endif
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col s12 m4 l3">
                @forelse($eventos as $evento)
                    <div class="card">
                        <div class="card-options">
                            <ul>
                                <li>
                                    @if (Route::has('evento.edit'))
                                        <a href="{{ route('evento.edit', $evento->id_evento) }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Editar">
                                            <i class="material-icons">edit</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="card-content">
                            <div class="row">
                                <div class="col s12">
                                    <span class="card-title">Próximo atendimento</span>
                                    <h4>{{ date('d M, H:i', strtotime($evento->dt_inicial)) }}</h4>
                                    <p>{{ $evento->no_servico }}
                                        <b>{{ isset($evento->no_profissional) ? '(' . $evento->no_profissional . ')' : '' }}</b>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card">
                        <div class="card-options">
                            <ul>
                                <li>
                                    @if (Route::has('agenda.index'))
                                        <a href="{{ route('agenda.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Criar evento">
                                            <i class="material-icons">add</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="card-content">
                            <div class="row">
                                <div class="col s12 center-align">
                                    <span class="card-title red-text text-lighten-3">Nenhum agendamento futuro</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse

                @forelse($encaixes as $encaixe)
                    <div class="card">
                        {{--<div class="card-options">--}}
                            {{--<ul>--}}
                                {{--<li>--}}
                                    {{--@if (Route::has('encaixe.edit'))--}}
                                        {{--<a href="{{ route('encaixe.edit', $encaixe->id_encaixe) }}" class="tooltipped"--}}
                                           {{--data-position="bottom" data-tooltip="Editar">--}}
                                            {{--<i class="material-icons">edit</i>--}}
                                        {{--</a>--}}
                                    {{--@endif--}}
                                {{--</li>--}}
                            {{--</ul>--}}
                        {{--</div>--}}
                        <div class="card-content">
                            <div class="row">
                                <div class="col s12">
                                    <span class="card-title">Solicitação de encaixe</span>
                                    <h4>{{ isset($evento->dt_encaixe) ? date('d M', strtotime($evento->dt_encaixe)) : 'O mais breve' }}</h4>
                                    <p>{{ $encaixe->no_servico }} <b>
                                            {{ isset($encaixe->no_profissional) ? '(' . $encaixe->no_profissional . ')' : '(qualquer profissional)' }}</b></p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card">
                        <div class="card-options">
                            <ul>
                                <li>
                                    @if (Route::has('encaixe.index'))
                                        <a href="{{ route('encaixe.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Adicionar cliente na fila de encaixe">
                                            <i class="material-icons">add</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="card-content">
                            <div class="row">
                                <div class="col s12 center-align">
                                    <span class="card-title red-text text-lighten-3">Nenhuma solicitação de encaixe</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="col s12 m4 l4">
                <div class="card">
                    <div class="card-content ">
                        <span class="card-title">Histórico de Atendimentos</span>
                        <div class="stats-info">
                            <ul>
                                <li>ALongamento <small>pagou em dinheiro</small><div class="percent-info green-text right">32% <i class="material-icons">trending_up</i></div></li>
                                <li>Cuticula <small>pagou em dinheiro</small><div class="percent-info red-text right">20% <i class="material-icons">trending_down</i></div></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection