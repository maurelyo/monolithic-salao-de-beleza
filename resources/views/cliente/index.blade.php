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
                        <table id="example" class="display responsive-table datatable-example">
                            <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Data de nascimento</th>
                                <th>E-mail</th>
                                <th>Telefone</th>
                                <th>Cliente desde</th>
                                <th>Ações</th>
                            </tr>
                            </thead>
                            <tbody>

                            @forelse ($clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->no_cliente }}</td>
                                    <td>{{ $cliente->dt_nascimento}}</td>
                                    <td>{{ $cliente->no_email}}</td>
                                    <td>{{ $cliente->nu_telefone}}</td>
                                    <td>{{ $cliente->created_at}}</td>
                                    <td><i class="material-icons">edit</i></td>
                                </tr>
                            @empty
                                <tr><td colspan="5">Nenhum registro encontrado.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="fixed-action-btn" style="bottom: 45px; right: 24px;">
                <a class="btn-floating btn-large red"
                   href="{{ route('cliente.create') }}">
                    <i class="large material-icons">add</i>
                </a>
            </div>
        </div>
        <script src="{{ asset('datatables/js/jquery.dataTables.min.js') }}" defer></script>
        <script src="{{ asset('js/pages/table-data.js') }}" defer></script>
    </main>
@endsection