@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Serviços</div>
            </div>
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <table id="servico-index" class="display responsive-table striped highlight">
                            <thead>
                            <tr>
                                <th class="center-align">ID</th>
                                <th>Descrição</th>
                                <th class="center-align">Duração aproximada<br>(minutos)</th>
                                <th>Comentário</th>
                                <th class="center-align">Desconto promocional</th>
                                <th class="center-align">Comissão Bibi</th>
                                <th class="center-align">Última atualização</th>
                                <th class="right-align">Valor em Dinheiro (R$)</th>
                                <th class="right-align">Valor em Cartão (R$)</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($servicos as $servico)
                                <tr>
                                    <td class="center-align">#{{ strtoupper(substr($servico->id_servico, 1, 5)) }}</td>
                                    <td>{{ $servico->no_servico}}</td>
                                    <td class="center-align">@if($servico->nu_duracao_aproximada){{$servico->nu_duracao_aproximada}}@else <i>Não informado</i> @endif</td>
                                    <td>
                                        @if($servico->ds_observacao){{$servico->ds_observacao}}@else<i>Sem comentários</i>@endif
                                    </td>
                                    <td class="center-align">@if($servico->nu_desconto_promocional) {{$servico->nu_desconto_promocional}} % @else - @endif</td>
                                    <td class="center-align">{{$servico->nu_comissao_percentual}} %</td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($servico->updated_at))}}</td>
                                    <td class="right-align">{{ number_format($servico->vl_venda, 2, ',', '.') }}</td>
                                    <td class="right-align">{{ number_format($servico->vl_venda_cartao, 2, ',', '.') }}</td>
                                    <td>
                                        <div class="acoes-listagem">
                                            <div class="show-on-hover">
                                                @role('Administrador')
                                                @if (Route::has('servico.edit'))
                                                    <a href="{{ route("servico.edit", $servico) }}"
                                                       class="waves-effect waves-red btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Editar serviço">
                                                        <i class="material-icons grey-text text-darken-1">edit</i>
                                                    </a>
                                                @endif
                                                @if (Route::has('servico.destroy'))
                                                    <a data-url="{{ route('servico.destroy', $servico) }}"
                                                       class="modal-confirmacao waves-effect waves-red btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Excluir serviço">
                                                        <i class="material-icons grey-text text-darken-1">delete_outline</i>
                                                    </a>
                                                @endif
                                                @endrole
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col s12 center-align">
                                {{ $servicos->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fixed-action-btn" style="bottom: 70px; right: 24px;">
                @role('Administrador')
                @if (Route::has('servico.store'))
                    <a class="btn-floating btn-large pink darken-3 tooltipped"
                       data-position="left" data-tooltip="Criar serviço"
                       href="{{ route('servico.create') }}">
                        <i class="large material-icons rotate">add</i>
                    </a>
                @endif
                @endrole
            </div>
        </div>
        <script src="{{ asset('js/custom/confirmacao.js') }}" defer></script>
    </main>
@endsection