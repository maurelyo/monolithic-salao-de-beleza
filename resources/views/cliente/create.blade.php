@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l8">
                <div class="card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                @if (Route::has('cliente.destroy') && isset($cliente) && auth()->user()->can('ClienteController@destroy'))
                                <li>
                                    @if (Route::has('cliente.destroy') && isset($cliente))
                                        <a class="dropdown-button tooltipped" href="#"
                                           data-position="bottom" data-tooltip="Opções" data-activates="dropdown">
                                            <i class="material-icons grey-text">more_vert</i>
                                        </a>
                                        <ul id="dropdown" class="dropdown-content">
                                            <li>
                                                <a data-url="{{ route('cliente.destroy', $cliente) }}"
                                                   class="modal-confirmacao red-text text-lighten-1" href="#">
                                                    <i class="material-icons">delete_outline</i>
                                                    Excluir
                                                </a>
                                            </li>
                                        </ul>
                                </li>
                                @endif
                                <li>
                                    @if (Route::has('cliente.index'))
                                        <a href="{{ route('cliente.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Cancelar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="row">
                            <span class="card-title">{{ isset($cliente) ? 'Editar' : 'Criar' }} cliente</span>
                        </div>
                        <div class="row">
                            <form id="cliente-create" class="col s12" method="POST"
                                  action="{{ isset($cliente) ? route('cliente.update', $cliente) : route('cliente.store') }}">
                                @if(isset($cliente))
                                    @method('PUT')
                                @endif
                                @include('cliente.create-form')
                                <div class="row">
                                    <div class="col s12 right-align m-t-sm">
                                        @if (Route::has('cliente.store'))
                                            <button type="submit" class="waves-effect waves-light btn">
                                                {{ isset($cliente) ? 'Atualizar' : 'Cadastrar' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection