@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l8">
                <div class="card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li>
                                    @if (Route::has('evento.destroy') && isset($evento))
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
                                    @endif
                                </li>
                                <li>
                                    @if (Route::has('agenda.index'))
                                        <a href="{{ route('agenda.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Cancelar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="row">
                            <div class="col s12">
                                <span class="card-title">{{ isset($evento) ? 'Editar' : 'Criar' }} evento</span>
                            </div>
                        </div>
                        <div class="row">
                            @include('evento.create-form')
                        </div>
                        <div class="row">
                            <div class="col s6 left-align m-t-sm">
                                {{--@if (Route::has('agenda.index'))--}}
                                    {{--<a class="waves-effect waves-grey btn-flat"--}}
                                       {{--href="{{ route('agenda.index') }}">--}}
                                        {{--<i class="material-icons left">arrow_back</i>--}}
                                        {{--Voltar--}}
                                    {{--</a>--}}
                                {{--@endif--}}
                            </div>
                            <div class="col s6 right-align m-t-sm">
                                <a class="waves-effect waves-light btn"
                                   onclick="event.preventDefault(); document.getElementById('evento-create').submit();">
                                    {{ isset($evento) ? 'Atualizar' : 'Cadastrar' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection