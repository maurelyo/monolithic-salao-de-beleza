@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Profissionais</div>
            </div>
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <table id="profissional-index" class="display responsive-table datatable-example">
                            <thead>
                            <tr>
                                <th>CNPJ</th>
                                <th>Nome</th>
                                <th>Data de nascimento</th>
                                <th>E-mail</th>
                                <th>Número de celular</th>
                                <th>Data de admissão</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($profissionals as $profissional)
                                <tr>
                                    <td>{{ $profissional->co_cnpj }}</td>
                                    <td>{{ $profissional->user->name }}</td>
                                    <td>{{ date('d/m/Y', strtotime($profissional->dt_nascimento))}}</td>
                                    <td>{{ $profissional->user->email}}</td>
                                    <td>{{ $profissional->nu_telefone}}</td>
                                    <td>{{ date('d/m/Y', strtotime($profissional->created_at))}}</td>
                                    <td>
                                        <a class='dropdown-button waves-effect waves-grey btn-floating btn-flat tooltipped' href='#'
                                           data-position="bottom" data-tooltip="Ver mais"
                                           data-activates='drop-down-acoes-profissional'><i class="material-icons grey-text">more_vert</i></a>
                                        <ul id='drop-down-acoes-profissional' class='dropdown-content'>
                                            <li>
                                                <a href="{{ route('profissional.edit', $profissional) }}">
                                                    <i class="material-icons grey-text">edit</i> Editar
                                                </a>
                                            </li>
                                            <li class="divider" tabindex="-1"></li>
                                            <li>
                                                <a href="{{ route('profissional.destroy', $profissional) }}">
                                                    <i class="material-icons grey-text">delete_outline</i> Excluir
                                                </a>
                                            </li>
                                        </ul>
                                    </td>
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
                <a class="btn-floating btn-large red tooltipped"
                   data-position="left" data-tooltip="Novo profissional"
                   href="{{ route('profissional.create') }}">
                    <i class="large material-icons">add</i>
                </a>
            </div>
        </div>
        <script src="{{ asset('plugins/datatables/js/jquery.dataTables.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/profissional.index.js') }}" defer></script>
    </main>
@endsection