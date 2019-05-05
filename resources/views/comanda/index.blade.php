@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <div class="row">
                            <span class="card-title">Histórico de vendas</span>
                        </div>
                        <table id="comanda-index" class="display responsive-table highlight">
                            <thead>
                            <tr>
                                <th class="center-align">ID</th>
                                <th>Cliente</th>
                                {{--<th>Serviço(s)</th>--}}
                                {{--<th>Profissional</th>--}}
                                {{--<th>Produto(s)</th>--}}
                                <th class="center-align">Pago</th>
                                <th class="center-align">Última atualização</th>
                                <th class="right-align">Valor Total (R$)</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($comandas as $comanda)
                                <tr>
                                    <td class="center-align">#{{ strtoupper(substr($comanda->id_comanda, 1, 5)) }}</td>
                                    <td>{{ $comanda->no_cliente }}</td>
                                    {{--<td>@if($comanda->no_servico) {{$comanda->no_servico}} @else <i>Não informado</i> @endif</td>--}}
{{--                                    <td>@if($comanda->no_profissional) {{$comanda->no_profissional}} @else <i>Não informado</i> @endif</td>--}}
{{--                                    <td>@if($comanda->no_produto) {{$comanda->no_produto}} @else <i>Não informado</i> @endif</td>--}}
                                    <td class="center-align">
                                        @if($comanda->in_pago)
                                            <i class="material-icons green-text text-lighten-1">check_circle</i>
                                        @else
                                            <i class="material-icons amber-text text-darken-3">warning</i>
                                        @endif
                                    </td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($comanda->updated_at))}}</td>
                                    <td class="right-align">{{ number_format($comanda->vl_total, 2, ',', '.') }}</td>
                                    <td>
                                        <div class="acoes-listagem">
                                            <div class="show-on-hover">
                                                @role('Administrador')
                                                @if (Route::has('comanda.edit') && !$comanda->in_pago)
                                                    <a href="{{ route('comanda.edit', $comanda->id_comanda) }}"
                                                       class="waves-effect waves-teal btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Ver e editar comanda">
                                                        <i class="material-icons grey-text text-darken-1">add_shopping_cart</i>
                                                    </a>
                                                @endif
                                                @endrole
                                                @if (Route::has('comanda.show') && $comanda->in_pago)
                                                    <a data-url="{{ route('comanda.show', $comanda->id_comanda) }}"
                                                       class="btn-ver-recibo waves-effect waves-teal btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Ver recibo">
                                                        <i class="material-icons grey-text text-darken-1">receipt</i>
                                                    </a>
                                                @endif

                                                <a data-url="{{ route('comanda.show', $comanda->id_comanda) }}"
                                                   class="btn-comprovante-profissional waves-effect waves-teal btn-flat btn-floating tooltipped"
                                                   data-position="bottom" data-tooltip="Comprovante do profissional">
                                                    <i class="material-icons grey-text text-darken-1">print</i>
                                                </a>

{{--                                                <a class="dropdown-button waves-effect waves-teal btn-flat btn-floating tooltipped" href="#"--}}
{{--                                                   data-position="bottom" data-tooltip="Mais ações" data-activates="dropdown">--}}
{{--                                                    <i class="material-icons grey-text">more_vert</i>--}}
{{--                                                </a>--}}
{{--                                                <ul id="dropdown" class="dropdown-content">--}}
{{--                                                    <li>--}}
{{--                                                        <a class="" href="#">--}}
{{--                                                            <i class="material-icons">print</i>--}}
{{--                                                            Comprovante do profissional--}}
{{--                                                        </a>--}}
{{--                                                    </li>--}}
{{--                                                </ul>--}}
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="center-align red-text text-lighten-3">Nenhuma comanda cadastrada</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col s12 center-align">
                                {{ $comandas->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="fixed-action-btn" style="bottom: 68px; right: 24px;">
                @role('Administrador')
                @if (Route::has('comanda.create'))
                    <a class="btn-floating btn-large pink darken-3 tooltipped"
                       data-position="left" data-tooltip="Criar comanda"
                       href="{{ route('comanda.create') }}">
                        <i class="large material-icons rotate">add</i>
                    </a>
                @endif
                @endrole
            </div>
        </div>
        <script src="{{ asset('js/custom/comanda.index.js') }}" defer></script>
        <script src="{{ asset('js/epos/epos-2.9.0.js') }}" defer></script>
        <script src="{{ asset('js/epos/recibo-profissional.js') }}" defer></script>
    </main>
@endsection