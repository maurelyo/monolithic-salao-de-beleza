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
                                    @if (Route::has('cliente.index'))
                                        <a href="{{ route('cliente.index') }}" class="tooltipped"
                                           data-position="bottom" data-tooltip="Fechar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <span class="card-title">{{ isset($cliente) ? 'Editar' : 'Novo' }} cliente</span>
                        <div class="row">
                            <form id="cliente-create" class="col s12" method="POST"
                                  action=" {{ isset($cliente) ? route('cliente.update', $cliente) : route('cliente.store') }}">
                                @if(isset($cliente))
                                    @method('PUT')
                                @endif
                                @include('cliente.create-form')
                                <div class="col s12 m6 left-align m-t-sm">
                                    @if (Route::has('cliente.index'))
                                        <a class="waves-effect waves-grey btn-flat"
                                           href="{{ route('cliente.index') }}">
                                            <i class="material-icons left">arrow_back</i>
                                            Voltar
                                        </a>
                                    @endif
                                </div>
                                <div class="col s12 m6 right-align m-t-sm">
                                    @if (Route::has('cliente.store'))
                                        <button type="submit" class="waves-effect waves-light btn">
                                            {{ isset($cliente) ? 'Atualizar' : 'Cadastrar' }}
                                        </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/cliente.create.js') }}" defer></script>
    </main>
@endsection