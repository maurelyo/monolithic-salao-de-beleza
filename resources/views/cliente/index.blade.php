@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <div class="row">
                            <span class="card-title">Clientes</span>
                        </div>
                        <table id="cliente-index" class="display responsive-table highlight">
                            <thead>
                            <tr>
                                <th class="hide-on-small-only"></th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th class="center-align">Número de telefone</th>
                                <th class="center-align">Aniversário</th>
                                <th class="center-align">Última atualização</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($clientes as $cliente)
                                <tr class="pointer" data-id="{{ $cliente->id_cliente }}">
                                    <td class="hide-on-small-only"><span class="avatar-center z-depth-1 circle search-circle">{{ substr($cliente->no_cliente, 0, 1) }}</span></td>
                                    <td>{{ $cliente->no_cliente }}</td>
                                    <td>
                                        @if($cliente->no_email){{$cliente->no_email}}@else<i>Não informado</i>@endif
                                    </td>
                                    <td class="center-align">{{ $cliente->nu_telefone}}</td>
                                    <td class="center-align">
                                        @if($cliente->dt_nascimento){{ date('d/m/Y', strtotime($cliente->dt_nascimento)) }}@else<i>Não informado</i>@endif
                                    </td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($cliente->updated_at))}}</td>
                                    <td>
                                        <div class="acoes-listagem">
                                            <div class="show-on-hover">
                                                @if (Route::has('cliente.edit') && auth()->user()->can('ClienteController@edit'))
                                                    <a href="{{ route('cliente.edit', $cliente) }}"
                                                       class="waves-effect waves-light btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Editar cliente">
                                                        <i class="material-icons grey-text text-darken-1">edit</i>
                                                    </a>
                                                @endif
                                                @if (Route::has('cliente.destroy') && auth()->user()->can('ClienteController@destroy'))
                                                    <a data-url="{{ route('cliente.destroy', $cliente) }}"
                                                       class="modal-confirmacao waves-effect waves-red btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Excluir cliente">
                                                        <i class="material-icons grey-text text-darken-1">delete_outline</i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="center-align red-text text-lighten-3">Nenhum cliente cadastrado</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col s12 center-align">
                                {{ $clientes->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if (Route::has('cliente.create') && auth()->user()->can('ClienteController@create'))
            <div class="fixed-action-btn" style="bottom: 68px; right: 24px;">
                <a class="btn-floating btn-large pink darken-3 tooltipped"
                    data-position="left" data-tooltip="Criar cliente"
                    href="{{ route('cliente.create') }}">
                    <i class="large material-icons rotate">add</i>
                </a>
            </div>
            @endif
        </div>
        <script src="{{ asset('js/custom/cliente.index.js') }}" defer></script>
    </main>
@endsection