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
                        <table id="profissional-index" class="display responsive-table striped highligh">
                            <thead>
                            <tr>
                                <th></th>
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
                                    <td></td>
                                    <td>@if($profissional->co_cnpj) {{$profissional->co_cnpj}} @else <i>Não informado</i> @endif</td>
                                    <td>{{ $profissional->user->name }}</td>
                                    <td>{{ date('d/m/Y', strtotime($profissional->dt_nascimento))}}</td>
                                    <td>{{ $profissional->user->email}}</td>
                                    <td>{{ $profissional->nu_telefone}}</td>
                                    <td>{{ date('d/m/Y', strtotime($profissional->created_at))}}</td>
                                    <td>
                                        <a href="{{ route('profissional.edit', $profissional) }}"
                                           class="waves-effect waves-teal btn-flat btn-floating tooltipped"
                                           data-position="bottom" data-tooltip="Editar">
                                            <i class="material-icons grey-text">edit</i>
                                        </a>
                                        <a href="{{ route('profissional.destroy', $profissional) }}"
                                           class="waves-effect waves-red btn-flat btn-floating tooltipped"
                                           data-position="bottom" data-tooltip="Excluir">
                                            <i class="material-icons grey-text">delete_outline</i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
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
{{--        <script src="{{ asset('plugins/datatables/js/jquery.dataTables.min.js') }}" defer></script>--}}
{{--        <script src="{{ asset('js/custom/profissional.index.js') }}" defer></script>--}}
    </main>
@endsection