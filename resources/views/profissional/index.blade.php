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
                        <table id="profissional-index" class="display responsive-table striped highlight">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Número de telefone</th>
                                <th class="center-align">Data de nascimento</th>
                                <th class="center-align">CNPJ</th>
                                <th class="center-align">Última atualização</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($profissionals as $profissional)
                                <tr>
                                    <td><span class="avatar-center z-depth-1 circle search-circle">{{ substr($profissional->user->name, 0, 1) }}</span></td>
                                    <td>{{ $profissional->user->name }}</td>
                                    <td>{{ $profissional->user->email}}</td>
                                    <td>{{ $profissional->nu_telefone}}</td>
                                    <td class="center-align">{{ date('d/m/Y', strtotime($profissional->dt_nascimento))}}</td>
                                    <td class="center-align">@if($profissional->co_cnpj) {{$profissional->co_cnpj}} @else <i>Não informado</i> @endif</td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($profissional->updated_at))}}</td>
                                    <td>
                                        <div class="acoes-listagem">
                                            <div class="show-on-hover">
                                                @role('Administrador')
                                                {{--<a href="{{ route('profissional.edit', $profissional) }}"--}}
                                                {{--class="waves-effect waves-teal btn-flat btn-floating tooltipped"--}}
                                                {{--data-position="bottom" data-tooltip="Editar">--}}
                                                {{--<i class="material-icons grey-text text-darken-1">edit</i>--}}
                                                {{--</a>--}}
                                                @if (Route::has('profissional.destroy'))
                                                    <a data-url="{{ route('profissional.destroy', $profissional) }}"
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
                                <tr><td colspan="8" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col s12 center-align">
                                {{ $profissionals->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fixed-action-btn" style="bottom: 120px; right: 24px;">
                @role('Administrador')
                <a class="btn-floating btn-large red tooltipped"
                   data-position="left" data-tooltip="Novo profissional"
                   href="{{ route('profissional.create') }}">
                    <i class="large material-icons rotate">add</i>
                </a>
                @endrole
            </div>
        </div>
        <script src="{{ asset('js/custom/confirmacao.js') }}" defer></script>
    </main>
@endsection