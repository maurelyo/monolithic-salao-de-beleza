@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <script src="{{ asset('js/custom/cliente.index.js') }}" defer></script>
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
                                <th>Data de nascimento</th>
                                <th>E-mail</th>
                                <th>Número de celular</th>
                                <th>Cliente desde</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($clientes as $cliente)
                                <tr>
                                    <td></td>
                                    <td>{{ $cliente->no_cliente }}</td>
                                    <td>{{ date('d/m/Y', strtotime($cliente->dt_nascimento))}}</td>
                                    <td>
                                        @if($cliente->no_email){{$cliente->no_email}}@else<i>Não informado</i>@endif
                                    </td>
                                    <td>{{ $cliente->nu_telefone}}</td>
                                    <td>{{ date('d/m/Y', strtotime($cliente->created_at))}}</td>
                                    <td>
                                        {{--<a href="{{ route('cliente.edit', $cliente) }}"--}}
                                           {{--class="waves-effect waves-teal btn-flat btn-floating tooltipped"--}}
                                           {{--data-position="bottom" data-tooltip="Editar">--}}
                                            {{--<i class="material-icons grey-text">edit</i>--}}
                                        {{--</a>--}}
                                        @if (Route::has('cliente.destroy'))
                                            <a data-url="{{ route("cliente.destroy", $cliente->id_cliente) }}"
                                               class="modal-confirmacao waves-effect waves-red btn-flat btn-floating tooltipped"
                                               data-position="bottom" data-tooltip="Excluir">
                                                <i class="material-icons grey-text">delete_outline</i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="fixed-action-btn" style="bottom: 45px; right: 24px;">
                @if (Route::has('cliente.create'))
                    <a class="btn-floating btn-large red tooltipped"
                       data-position="left" data-tooltip="Novo cliente"
                       href="{{ route('cliente.create') }}">
                        <i class="large material-icons rotate">add</i>
                    </a>
                @endif
            </div>
        </div>
    </main>
@endsection