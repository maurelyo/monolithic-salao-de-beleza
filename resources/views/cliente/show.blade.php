@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m4 l3">
                <div class="card">
                    @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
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
                    @endunlessrole
                    <div class="card-content center-align">
                        <img src="{{ asset('images/profile-image-1.png') }}" class="responsive-img circle" width="128px" alt="">
                        <p class="m-t-lg flow-text">{{ $cliente->no_cliente }}</p>
                        <div class="stats-info left-align">
                            <ul>
                                @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
                                <li>
                                    <div class="percent-info left m-r-md">
                                        <i class="material-icons grey-text">phone</i>
                                    </div>
                                    {{ $cliente->nu_telefone }}
                                    <span class="badge lighten-1">
                                        @if($cliente->in_aceita_sms)
                                            <i class="material-icons grey-text tooltipped"
                                               data-position="bottom" data-tooltip="Aceito receber SMS">sms</i>
                                        @else
                                            <i class="material-icons grey-text tooltipped"
                                               data-position="bottom" data-tooltip="Não desejo receber SMS, obrigado">sms_failed</i>
                                        @endif
                                    </span>
                                </li>
                                @endunlessrole
                                <li>
                                    <div class="percent-info left m-r-md"><i class="material-icons grey-text">email</i></div>
                                    @if($cliente->no_email){{ $cliente->no_email }}@else<i>Não informado</i>@endif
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
                                    @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
                                        <a href="{{ route('evento.edit', $evento->id_evento) }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Editar">
                                            <i class="material-icons">edit</i>
                                        </a>
                                    @endunlessrole
                                </li>
                            </ul>
                        </div>
                        <div class="card-content">
                            <div class="row">
                                <div class="col s12">
                                    <span class="card-title">
                                        <i class="material-icons m-t-xs prefix grey-text">event</i>
                                        Próximo atendimento
                                    </span>
                                    <div class="message-list">
                                        <div class="info-item message-item">
                                            <div class="message-info">
                                                <div class="message-author">
                                                    <h4>{{ strftime('%d %b, %Hh%M', strtotime($evento->dt_inicial)) }}</h4>
                                                </div>
                                                <small>
                                                    {{ $evento->no_servico }}
                                                    <b>{{ isset($evento->no_profissional) ? '(' . $evento->no_profissional . ')' : '' }}</b>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card">
                        <div class="card-content">
                            <div class="no-content">
                                <i class="material-icons">event</i>
                                <p>
                                    Nenhum agendamento futuro
                                </p>
                            </div>
                            @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
                            <div class="row no-m-b m-t-n-xxl">
                                <div class="col s12">
                                    @if (Route::has('agenda.index'))
                                        <a class="btn-floating btn-flat pink darken-3 tooltipped right"
                                           data-position="left" data-tooltip="Criar agendamento"
                                           href="{{ route('agenda.index') }}">
                                            <i class="material-icons rotate">add</i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                            @endunlessrole
                        </div>
                    </div>
                @endforelse

                @forelse($encaixes as $encaixe)
                    <div class="card">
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
                        <div class="card-content">
                            <div class="no-content">
                                <i class="material-icons">low_priority</i>
                                <p>
                                    Nenhuma solicitação de encaixe
                                </p>
                            </div>
                            @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
                            <div class="row no-m-b m-t-n-xxl">
                                <div class="col s12">
                                    @if (Route::has('encaixe.create'))
                                        <a class="btn-floating btn-flat pink darken-3 tooltipped right"
                                           data-position="left" data-tooltip="Criar encaixe"
                                           href="{{ route('encaixe.create') }}">
                                            <i class="material-icons rotate">add</i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                            @endunlessrole
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="col s12 m4 l6">
                <div class="card">
                    <div class="card-content">
                        @if(!empty($comandas->all()))
                        <div class="row">
                            <div class="col s12">
                                <span class="card-title">Histórico de atendimentos</span>
                                <div class="stats-info">
                                    <ul>
                                        @foreach($comandas as $comanda)
                                            <li>
                                                @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
                                                <div class="right">
                                                    <span class="badge-off">
                                                        {{$comanda->in_pago_cartao ? 'cartão' : 'dinheiro'}}
                                                    </span>
                                                </div>
                                                @endunlessrole
                                                <p>
                                                    {{$comanda->no_servico}} com <b>{{ $comanda->no_profissional }}</b>
                                                </p>
                                                <small>{{ date('d/m/y \à\s H:i', strtotime($comanda->updated_at))}} ({{ $comanda->dt_atendimento }})</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="no-content">
                            <i class="material-icons">history</i>
                            <p>
                                Nenhum atendimento realizado
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection