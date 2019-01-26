@extends('layouts.app')

@section('content')
    {{--<script>--}}
        {{--$(document).ready(function () {--}}
            {{--@if(isset($booCaixaAberto))--}}
            {{--alert(123);--}}
            {{--Materialize.toast('O caixa já está aberto', 4000)--}}
            {{--@endif--}}
        {{--});--}}
    {{--</script>--}}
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
                                <th>Responsável</th>
                                <th>Observações</th>
                                <th class="right-align">Dinheiro inicial na gaveta (R$)</th>
                                <th class="right-align">Subtotal vendas (R$)</th>
                                <th class="right-align">Saldo total (R$)</th>
                                {{--<th></th>--}}
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($caixas as $caixa)
                                <tr>
                                    <td class="center-align">#{{ strtoupper(substr($caixa->id_caixa, 1, 5)) }}</td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($caixa->created_at))}}</td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($caixa->dt_fechamento))}}</td>
                                    <td>{{ $caixa->user->name }}</td>
                                    <td>@if($caixa->ds_observacao){{$caixa->ds_observacao}}@else<i>Sem comentários</i>@endif</td>
                                    <td class="right-align">{{ number_format($caixa->vl_inicial, 2, ',', '.') }}</td>
                                    <td class="right-align">{{ number_format($caixa->vl_final - $caixa->vl_inicial, 2, ',', '.') }}</td>
                                    <td class="right-align">{{ number_format($caixa->vl_final, 2, ',', '.') }}</td>
                                    {{--<td>--}}
                                        {{--<a href="{{ route('caixa.edit', $caixa) }}"--}}
                                           {{--class="waves-effect waves-teal btn-flat btn-floating tooltipped"--}}
                                           {{--data-position="bottom" data-tooltip="Editar">--}}
                                            {{--<i class="material-icons grey-text text-darken-1">edit</i>--}}
                                        {{--</a>--}}
                                        {{--<a href="{{ route('caixa.destroy', $caixa) }}"--}}
                                           {{--class="waves-effect waves-red btn-flat btn-floating tooltipped"--}}
                                           {{--data-position="bottom" data-tooltip="Excluir">--}}
                                            {{--<i class="material-icons grey-text text-darken-1">delete_outline</i>--}}
                                        {{--</a>--}}
                                    {{--</td>--}}
                                </tr>
                            @empty
                                <tr><td colspan="8" class="center-align red-text text-lighten-3">Nenhum registro encontrado.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
{{--        <script src="{{ asset('js/custom/caixa.index.js') }}" defer></script>--}}
    </main>
@endsection