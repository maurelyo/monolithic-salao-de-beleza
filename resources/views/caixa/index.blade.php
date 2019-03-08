@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Caixas antigos</div>
            </div>
            <div class="col s12 m12 l12">
                <div class="card">
                    <div class="card-content">
                        <table id="caixa-index" class="display responsive-table striped highligh">
                            <thead>
                            <tr>
                                <th class="center-align">ID</th>
                                <th class="center-align">Data de abertura</th>
                                <th class="center-align">Data de fechamento</th>
                                <th class="center-align">Responsável</th>
                                <th>Observações</th>
                                <th class="right-align">Saldo inicial (R$)</th>
                                <th class="right-align">Entrada (R$)</th>
                                <th class="right-align">Saída (R$)</th>
                                <th class="right-align">Acumulado (R$)</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($caixas as $caixa)
                                <tr>
                                    <td class="center-align">#{{ strtoupper(substr($caixa->id_caixa, 1, 5)) }}</td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($caixa->created_at))}}</td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($caixa->dt_fechamento))}}</td>
                                    <td class="center-align">{{ $caixa->no_usuario }}</td>
                                    <td>@if($caixa->ds_observacao){{$caixa->ds_observacao}}@else<i>Sem comentários</i>@endif</td>
                                    <td class="right-align">{{ number_format($caixa->vl_inicial, 2, ',', '.') }}</td>
                                    <td class="right-align">{{ number_format($caixa->vl_total, 2, ',', '.') }}</td>
                                    <td class="right-align">{{ number_format($caixa->vl_total_retirada, 2, ',', '.') }}</td>
                                    <td class="right-align {{ $caixa->vl_final < 0 ? 'red-text text-darken-4' : 'blue-text text-darken-4' }}">
                                        {{ number_format($caixa->vl_final, 2, ',', '.') }}
                                    </td>
                                    <td class="center-align">
                                        @if (Route::has('caixa.show'))
                                            <a href="{{ route("caixa.show", $caixa->id_caixa) }}"
                                               class="waves-effect waves-light btn-flat btn-floating tooltipped"
                                               data-position="bottom" data-tooltip="Detalhar">
                                                <i class="material-icons grey-text text-darken-1">find_in_page</i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col s12 center-align">
                                {{ $caixas->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection