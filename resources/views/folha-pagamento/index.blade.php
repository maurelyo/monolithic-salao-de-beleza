@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m8">
                <div class="page-title">Folha de pagamento</div>
            </div>
            <div class="col s12 m4">
                {{--<div class="card">--}}
                    {{--<div class="card-content">--}}
                        <select id="id_tipo_pagamento" name="id_tipo_pagamento">
                            <option value="" disabled selected>Selecione o período</option>
                            {{--@foreach($tipoPagamentos as $tipoPagamento)--}}
                            {{--<option value="{{ $tipoPagamento->id_tipo_pagamento }}">{{ $tipoPagamento->no_tipo_pagamento }}</option>--}}
                            {{--@endforeach--}}

                            <option value="201902">Março 2019</option>
                            <option value="201901">Fevereiro 2019</option>
                        </select>
                    {{--</div>--}}
                {{--</div>--}}
            </div>
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <table id="pagamento-index" class="display responsive-table striped highligh">
                            <thead>
                            <tr>
                                <th></th>
                                <th>Nome</th>
                                <th class="center-align">CNPJ</th>
                                <th class="right-align">Salário bruto (R$)</th>
                                <th class="right-align">Vale (R$)</th>
                                <th class="right-align">Salário líquido (R$)</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($pagamentos as $pagamento)
                                <tr>
                                    <td><span class="avatar-center z-depth-1 circle search-circle">{{ substr($pagamento->no_profissional, 0, 1) }}</span></td>
                                    <td>{{ $pagamento->no_profissional }}</td>
                                    <td class="center-align">@if($pagamento->co_cnpj) {{$pagamento->co_cnpj}} @else <i>Não informado</i> @endif</td>
                                    <td class="right-align">{{ number_format($pagamento->vl_salario, 2, ',', '.') }}</td>
                                    <td class="right-align">{{ number_format($pagamento->vl_retirada, 2, ',', '.') }}</td>
                                    <td class="right-align">{{ number_format($pagamento->vl_salario - $pagamento->vl_retirada, 2, ',', '.') }}</td>
                                    <td class="center-align">
                                        @if (Route::has('folha-pagamento.show'))
                                            <a href="{{ route("folha-pagamento.show", $pagamento->id_profissional) }}"
                                               class="waves-effect waves-light btn-flat btn-floating tooltipped"
                                               data-position="bottom" data-tooltip="Lançamentos mensais">
                                                <i class="material-icons grey-text text-darken-1">assignment</i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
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
    </main>
@endsection