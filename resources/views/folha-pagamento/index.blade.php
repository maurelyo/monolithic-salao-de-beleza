@extends('layouts.app')

@section('content')
    <main class="mn-inner filtro-superior">
        <div class="search-header">
            <div class="card card-transparent no-m">
                <div class="card-content no-s">
                    <div class="z-depth-1 search-tabs">
                        <div class="search-tabs-container">
                            <div class="col s12 m12 l12">
                                <div class="row search-tabs-row search-tabs-header">
                                    <form id="buscar-folha-pagamento-form"
                                          action="{{ route('folha-pagamento.update') }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col s12 m-t-lg">
                                                <div class="col s12 m3 input-field">
                                                </div>
                                                <div class="col s12 m3 input-field">
                                                    <label for="dt_inicial">Data inicial</label>
                                                    <input id="dt_inicial" name="dt_inicial" type="text" class="datepicker"
                                                           required
                                                           value="{{ isset($dtInicial) ? $dtInicial->format('d/m/Y') : old('dt_inicial') }}">
                                                    @if ($errors->has('dt_inicial'))
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('dt_inicial') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col s12 m3 input-field">
                                                    <label for="dt_final">Data final</label>
                                                    <input id="dt_final" name="dt_final" type="text" class="datepicker"
                                                           required
                                                           value="{{ isset($dtFinal) ? $dtFinal->format('d/m/Y') : old('dt_final') }}">
                                                    @if ($errors->has('dt_final'))
                                                        <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('dt_final') }}</strong>
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="col s12 m3 right">
                                                    <button type="submit"
                                                            class="waves-effect waves-light btn search-tabs-button right">
                                                        Consultar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="row search-tabs-row search-tabs-container grey lighten-4">
                                    <div class="col s12 m8">
                                        <ul class="tabs">
                                            @hasanyrole(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN . '|' . \App\Domain\PerfilEntity::NO_PERFIL_SECRETARIA)
                                            <li class="tab col s6">
                                                <a href="#faturamento" class="active">Fluxo de caixa</a>
                                            </li>
                                            @endhasanyrole
                                            <li class="tab col s6">
                                                <a id="btn-aba-folha-pagamento" href="#folha-pagamento">
                                                    Folha de pagamento
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col s12 m4 right-align search-stats">
                                        @if($booOcultar)
                                            <span class="secondary-stats">Nenhum período selecionado</span>
                                        @else
                                            @hasanyrole(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN . '|' . \App\Domain\PerfilEntity::NO_PERFIL_SECRETARIA)
                                            <span class="m-r-sm">Existem serviços de {{ count($pagamentos) }}
                                                profissionais</span>
                                            @endhasanyrole
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if($booOcultar)
            <div class="no-content">
                <i class="material-icons">date_range</i>
                <p>
                    Escolha o período para consulta
                </p>
            </div>
        @else
            @hasanyrole(\App\Domain\PerfilEntity::NO_PERFIL_ADMIN . '|' . \App\Domain\PerfilEntity::NO_PERFIL_SECRETARIA)
            <div id="faturamento" class="card card-transparent no-m">
                <div class="card-content invoice-relative-content search-results-container">

                    <div class="row no-m-t no-m-b">
                        <div class="col s12 m12 l4">
                            <div class="card stats-card">
                                <div class="card-content">
                                    <span class="card-title">Entradas</span>
                                    <span class="stats-counter">R$ {{ $vlTotalPagamento }}</span>
                                </div>
                                <div class="card-content">
                                    <div class="stats-info">
                                        <ul>
                                            <li>Total de Serviços
                                                <div class="blue-text text-darken-4 right">
                                                    R$ {{ $vlTotalServico }}</div>
                                            </li>
                                            <li>Total de Produtos
                                                <div class="blue-text text-darken-4 right">
                                                    R$ {{ $vlTotalProduto }}</div>
                                            </li>
                                            <li>Total de Taxas
                                                <div class="blue-text text-darken-4 right">
                                                    R$ {{ $vlTotalTaxa }}
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col s12 m12 l4">
                            <div class="card stats-card card-saidas-fluxo-caixa">
                                @if(!empty($retiradas->all()))
                                <div class="card-content">
                                    <span class="card-title">Saídas</span>
                                    <span class="stats-counter">R$ {{ $vlTotalRetirada }}</span>
                                </div>
                                <div class="card-content m-b-xxl">
                                    <div class="stats-info">
                                        <ul>
                                            @foreach($retiradas as $retirada)
                                                <li>
                                                    Despesas com {{ $retirada->no_tipo_retirada }}
                                                    <div class="red-text text-darken-4 right">
                                                        R$ {{ \App\Utils\Utils::money($retirada->vl_total_retirada) }}
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                @else
                                    <div class="card-content">
                                        <div class="no-content">
                                            <i class="material-icons">input</i>
                                            <p>
                                                Nenhuma retirada cadastrada
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col s12 m12 l4">
                            <div class="card stats-card cards-fluxo-caixa">
                                <div class="card-content">
                                    <div class="card-options">
                                        <ul>
                                            <li class="red-text"><span class="badge cyan lighten-1">bruto</span></li>
                                        </ul>
                                    </div>
                                    <span class="card-title">Disponibilidade de Caixa</span>
                                    @if ($vlDisponivel > 0)
                                        <span class="stats-counter green-text text-darken-4">R$ {{ $vlDisponivel }}</span>
                                        <div class="percent-info green-text"><i class="material-icons">trending_up</i>
                                        </div>
                                    @elseif($vlDisponivel == 0)
                                        <span class="stats-counter">R$ {{ $vlDisponivel }}</span>
                                    @else
                                        <span class="stats-counter red-text text-darken-4">R$ {{ $vlDisponivel }}</span>
                                        <div class="percent-info red-text"><i class="material-icons">trending_down</i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card stats-card cards-fluxo-caixa">
                                <div class="card-options">
                                    <ul>
                                        <li>
                                            <a id="btn-more-horiz" href="#"
                                               class="tooltipped"
                                               data-position="bottom" data-tooltip="Detalhar">
                                                <i class="material-icons grey-text text-darken-1">find_in_page</i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-content">
                                    <span class="card-title">Total a pagar</span>
                                    <span class="stats-counter">R$ {{ $vlTotalSalario }}
                                        <small>Folha de pagamento</small></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endhasanyrole
            <div id="folha-pagamento" class="card card-transparent no-m">
                <div class="card-content invoice-relative-content search-results-container">
                    <div class="col s12">
                        <div class="card">
                            <div class="card-content">
                                <table id="pagamento-index" class="display responsive-table highlight">
                                    <thead>
                                    <tr>
                                        <th class="hide-on-small-only"></th>
                                        <th>Nome</th>
                                        <th class="center-align">CNPJ</th>
                                        <th class="right-align">Total de serviços (R$)</th>
                                        <th class="right-align">Total de descontos (R$)</th>
                                        <th class="right-align">Líquido a receber (R$)</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tfoot>
                                    <tr>
                                        <th colspan="5" class="right-align">Total (R$)</th>
                                        <th class="right-align">{{ $vlTotalSalario }}</th>
                                        <th></th>
                                    </tr>
                                    </tfoot>
                                    <tbody>
                                    @forelse ($pagamentos as $pagamento)
                                        <tr>
                                            <td class="hide-on-small-only">
                                                <span class="avatar-center z-depth-1 circle search-circle">
                                                    {{ substr($pagamento->no_profissional, 0, 1) }}
                                                </span>
                                            </td>
                                            <td>{{ $pagamento->no_profissional }}</td>
                                            <td class="center-align">
                                                @if($pagamento->co_cnpj)
                                                    {{$pagamento->co_cnpj}} @else <i>Não informado</i>
                                                @endif
                                            </td>
                                            <td class="right-align">{{ \App\Utils\Utils::money($pagamento->vl_salario) }}</td>
                                            <td class="right-align">{{ \App\Utils\Utils::money($pagamento->vl_retirada) }}</td>
                                            <td class="right-align">{{ \App\Utils\Utils::money($pagamento->vl_salario_liquido) }}</td>
                                            <td class="center-align">
                                                @if (Route::has('folha-pagamento.show') && auth()->user()->can('FolhaPagamentoController@show'))
                                                    <a href="{{ route("folha-pagamento.show",[
                                                        $pagamento->id_profissional,
                                                        $dtInicial->format('Y-m-d'),
                                                        $dtFinal->format('Y-m-d')
                                                    ]) }}"
                                                       class="waves-effect waves-light btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Lançamentos mensais">
                                                        <i class="material-icons grey-text text-darken-1">assignment</i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="center-align red-text text-lighten-3">
                                                Nenhum serviço realizado
                                            </td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                                <div class="row">
                                    <div class="col s12 center-align">
                                        {{ $pagamentos->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </main>
    <script src="{{ asset('js/custom/folha-pagamento.index.js') }}" defer></script>
@endsection