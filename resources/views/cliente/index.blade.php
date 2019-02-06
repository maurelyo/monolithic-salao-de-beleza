@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Clientes</div>
            </div>
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <table id="cliente-index" class="display responsive-table striped highlight">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th class="center-align">Número de telefone</th>
                                <th class="center-align">Data de nascimento</th>
                                <th class="center-align">Última atualização</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($clientes as $cliente)
                                <tr>
                                    <td><span class="avatar-center z-depth-1 circle search-circle">{{ substr($cliente->no_cliente, 0, 1) }}</span></td>
                                    <td>{{ $cliente->no_cliente }}</td>
                                    <td>
                                        @if($cliente->no_email){{$cliente->no_email}}@else<i>Não informado</i>@endif
                                    </td>
                                    <td class="center-align">{{ $cliente->nu_telefone}}</td>
                                    <td class="center-align">{{ date('d/m/Y', strtotime($cliente->dt_nascimento))}}</td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($cliente->updated_at))}}</td>
                                    <td>
                                        <div class="acoes-listagem">
                                            <div class="show-on-hover">
                                                @role('Administrador')
                                                @if (Route::has('cliente.edit'))
                                                    <a href="{{ route("cliente.edit", $cliente) }}"
                                                       class="waves-effect waves-red btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Editar">
                                                        <i class="material-icons grey-text text-darken-1">edit</i>
                                                    </a>
                                                @endif
                                                @if (Route::has('cliente.destroy'))
                                                    <a data-url="{{ route("cliente.destroy", $cliente) }}"
                                                       class="modal-confirmacao waves-effect waves-red btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Excluir">
                                                        <i class="material-icons grey-text text-darken-1">delete_outline</i>
                                                    </a>
                                                @endif
                                                @endrole
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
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
            <div class="fixed-action-btn" style="bottom: 120px; right: 24px;">
                @role('Administrador')
                @if (Route::has('cliente.create'))
                    <a class="btn-floating btn-large red tooltipped"
                       data-position="left" data-tooltip="Novo cliente"
                       href="{{ route('cliente.create') }}">
                        <i class="large material-icons rotate">add</i>
                    </a>
                @endif
                @endrole
            </div>
        </div>
        <script src="{{ asset('js/custom/confirmacao.js') }}" defer></script>
    </main>
@endsection