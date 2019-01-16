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
                                <th></th>
                                <th>Data de abertura</th>
                                <th>Data de fechamento</th>
                                <th>Valor inicial</th>
                                <th>Valor fechamento</th>
                                <th>Observações</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($caixas as $caixa)
                                <tr>
                                    <td></td>
                                    <td>{{ date('d/m/Y', strtotime($caixa->created_at))}}</td>
                                    <td>{{ date('d/m/Y', strtotime($caixa->dt_fechamento))}}</td>
                                    <td>{{ $caixa->vl_inicial }}</td>
                                    <td>{{ $caixa->vl_final }}</td>
                                    <td>{{ $caixa->ds_observacao}}</td>
                                    <td>{{ date('d/m/Y', strtotime($caixa->created_at))}}</td>
                                    <td>
                                        <a href="{{ route('caixa.edit', $caixa) }}"
                                           class="waves-effect waves-teal btn-flat btn-floating tooltipped"
                                           data-position="bottom" data-tooltip="Editar">
                                            <i class="material-icons grey-text">edit</i>
                                        </a>
                                        <a href="{{ route('caixa.destroy', $caixa) }}"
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
                   data-position="left" data-tooltip="Novo caixa"
                   href="{{ route('caixa.create') }}">
                    <i class="large material-icons">add</i>
                </a>
            </div>
        </div>
{{--        <script src="{{ asset('plugins/datatables/js/jquery.dataTables.min.js') }}" defer></script>--}}
{{--        <script src="{{ asset('js/custom/caixa.index.js') }}" defer></script>--}}
    </main>
@endsection