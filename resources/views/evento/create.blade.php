@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l8">
                <div class="card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                @if (Route::has('evento.destroy') && isset($evento) && auth()->user()->can('EventoController@destroy'))
                                <li>
                                    <a class="dropdown-button tooltipped" href="#"
                                        data-position="bottom" data-tooltip="Opções" data-activates="dropdown">
                                        <i class="material-icons grey-text">more_vert</i>
                                    </a>
                                    <ul id="dropdown" class="dropdown-content">
                                        <li>
                                            <a data-url="{{ route('evento.destroy', $evento) }}"
                                                class="modal-confirmacao red-text text-lighten-1" href="#">
                                                <i class="material-icons">delete_outline</i>
                                                Excluir
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                @endif
                                @if (Route::has('agenda.index') && auth()->user()->can('AgendaController@index'))
                                <li>
                                        <a href="{{ route('agenda.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Cancelar">
                                            <i class="material-icons">close</i>
                                        </a>
                                </li>
                                @endif
                            </ul>
                        </div>
                        <div class="row">
                            <div class="col s12">
                                <span class="card-title">{{ isset($evento) ? 'Editar' : 'Criar' }} agendamento</span>
                            </div>
                        </div>
                        <div class="row">
                            @include('evento.create-form')
                        </div>
                        <div class="row">
                            <div class="col s12 right-align m-t-sm">
                                @can('EventoController@create')
                                @can('EventoController@update')
                                <a class="waves-effect waves-light btn"
                                   onclick="event.preventDefault(); document.getElementById('evento-create').submit();">
                                    {{ isset($evento) ? 'Atualizar' : 'Cadastrar' }}
                                </a>
                                @endcan
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if(isset($cliente))
            <div class="col s12 m12 l4">
                <div class="row">
                    <div class="col s12">
                        <div class="card">
                            <div class="card-content">
                                <div class="row">
                                    <div class="col s12">
                                        <span class="card-title">Contato rápido</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col s6 center no-p-h">
                                        <a href="tel:{{ $cliente->nu_telefone }}">
                                            <div class="chip">
                                                <img src="{{ asset('images/logo_phone.png') }}" alt="Contact Person">
                                                Ligar
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col s6 center no-p-h">
                                        <a href="https://api.whatsapp.com/send?phone=55{{preg_replace("/[^0-9.]/", "", $cliente->nu_telefone)}}"
                                           target="_blank">
                                            <div class="chip">
                                                <img src="{{ asset('images/logo_whatsapp.png') }}" alt="Conversar no WhatsApp">
                                                Conversar
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col s12">
                        <div class="card">
                            @if(isset($comanda) && auth()->user()->can('ComandaController@edit'))
                                <div class="card-action center-align">
                                    <a class="waves-effect waves-light btn-flat tooltipped"
                                       href="{{ route('comanda.edit', [$comanda->id_comanda, 'tab_active' => 'tab-pagamento']) }}"
                                       data-position="bottom" data-tooltip="Existe uma comanda aberta">
                                        <i class="material-icons left">add_shopping_cart</i>Ver e editar comanda
                                    </a>
                                </div>
                            @elseif(auth()->user()->can('ComandaController@create'))
                                <div class="card-action center-align">
                                    <a class="waves-effect waves-light btn-flat tooltipped"
                                       href="{{ route('comanda.create', ['id_cliente' => $cliente->id_cliente]) }}"
                                       data-position="bottom" data-tooltip="Nenhuma comanda encontrada">
                                        <i class="material-icons left">open_in_new</i>Criar comanda
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </main>
@endsection