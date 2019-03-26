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
                                        <a data-url="{{ route('evento.destroy', $evento) }}"
                                           class="modal-confirmacao waves-effect waves-red btn-flat btn-floating tooltipped"
                                           data-position="bottom" data-tooltip="Excluir">
                                            <i class="material-icons grey-text">delete</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <span class="card-title">{{ isset($evento) ? 'Editar' : 'Criar' }} evento</span>
                        <div class="row">
                            @include('evento.create-form')
                        </div>
                        <div class="row">
                            <div class="col s6 left-align m-t-sm">
                                @if (Route::has('agenda.index'))
                                    <a class="waves-effect waves-grey btn-flat"
                                       href="{{ route('agenda.index') }}">
                                        <i class="material-icons left">arrow_back</i>
                                        Voltar
                                    </a>
                                @endif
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