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
            <div class="col s12 m4 l5">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title">Agendamentos Futuros</span>
                        <div class="stats-info">
                            <ul>
                                <li>Google Chrome<div class="percent-info green-text right">32% <i class="material-icons">trending_up</i></div></li>
                                <li>Safari<div class="percent-info red-text right">20% <i class="material-icons">trending_down</i></div></li>
                                <li>Mozilla Firefox<div class="percent-info green-text right">18% <i class="material-icons">trending_up</i></div></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col s12 m4 l4">
                <div class="card">
                    <div class="card-content ">
                        <span class="card-title">Histórico de Atendimentos</span>
                        <div class="stats-info">
                            <ul>
                                <li>Google Chrome<div class="percent-info green-text right">32% <i class="material-icons">trending_up</i></div></li>
                                <li>Safari<div class="percent-info red-text right">20% <i class="material-icons">trending_down</i></div></li>
                                <li>Mozilla Firefox<div class="percent-info green-text right">18% <i class="material-icons">trending_up</i></div></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection