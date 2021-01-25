@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <div class="row">
                            <span class="card-title">Profissionais</span>
                        </div>
                        <table id="profissional-index" class="display responsive-table highlight">
                            <thead>
                            <tr>
                                <th class="hide-on-small-only"></th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Número de telefone</th>
                                <th class="center-align">Aniversário</th>
                                <th class="center-align">CNPJ</th>
                                <th class="center-align">Última atualização</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($profissionals as $profissional)
                                <tr>
                                    <td class="hide-on-small-only"><span class="avatar-center z-depth-1 circle search-circle">{{ substr($profissional->no_profissional, 0, 1) }}</span></td>
                                    <td>{{ $profissional->no_profissional }}</td>
                                    <td>{{ $profissional->no_email}}</td>
                                    <td>{{ $profissional->nu_telefone}}</td>
                                    <td class="center-align">{{ date('d/m/Y', strtotime($profissional->dt_nascimento))}}</td>
                                    <td class="center-align">@if($profissional->co_cnpj) {{$profissional->co_cnpj}} @else <i>Não informado</i> @endif</td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($profissional->updated_at))}}</td>
                                    <td>
                                        <div class="acoes-listagem">
                                            <div class="show-on-hover">
                                                @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
                                                @if (Route::has('profissional.destroy'))
                                                    <a data-url="{{ route('profissional.destroy', $profissional->id_profissional) }}"
                                                       class="modal-confirmacao waves-effect waves-red btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Excluir profissional">
                                                        <i class="material-icons grey-text text-darken-1">delete_outline</i>
                                                    </a>
                                                @endif
                                                @endunlessrole
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="center-align red-text text-lighten-3">Nenhum profissional cadastrado</td></tr>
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
            @if (Route::has('profissional.create') && auth()->user()->can('ProfissionalController@create'))
            <div class="fixed-action-btn" style="bottom: 68px; right: 24px;">
                <a class="btn-floating btn-large pink darken-3 tooltipped"
                   data-position="left" data-tooltip="Criar profissional"
                   href="{{ route('profissional.create') }}">
                    <i class="large material-icons rotate">add</i>
                </a>
            </div>
            @endif
        </div>
    </main>
@endsection