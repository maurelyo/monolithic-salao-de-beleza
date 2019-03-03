@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">Lançamentos mensais</div>
            </div>
            <div class="col s12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-options">
                            <ul>
                                <li>
                                    @if (Route::has('folha-pagamento.update'))
                                        <form id="buscar-folha-pagamento-form"
                                              action="{{ route('folha-pagamento.update') }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" id="dt_inicial" name="dt_inicial" value="{{ $dtInicial->format('d/m/Y') }}">
                                            <input type="hidden" id="dt_final" name="dt_final" value="{{ $dtFinal->format('d/m/Y') }}">
                                        </form>
                                        <a href="#"
                                           onclick="event.preventDefault(); document.getElementById('buscar-folha-pagamento-form').submit();"
                                           class="tooltipped"
                                           data-position="bottom" data-tooltip="Fechar">
                                            <i class="material-icons">close</i>
                                        </a>
                                    @endif
                                </li>
                            </ul>
                        </div>
                        <div class="mailbox-view" style="padding: 5px 25px 10px 25px;">
                            <div class="mailbox-view-header">
                                <div class="left">
                                    <div class="left">
                                        <span class="mailbox-title">{{ $profissional->user->name }}</span>
                                        <span class="mailbox-author">
                                            CNPJ: {{ $profissional->co_cnpj ?? 'Não informado' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col s12">
                <div class="card">
                    <div class="card-content">
                        <table class="display responsive-table striped highligh">
                            <thead>
                            <tr>
                                <th class="center-align">ID</th>
                                <th class="center-align">Tipo</th>
                                <th>Descrição</th>
                                <th>Cliente</th>
                                <th class="center-align">Data</th>
                                <th class="right-align">Valor (R$)</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($lancamentos as $lancamento)
                                <tr>
                                    <td class="center-align">#{{ strtoupper(substr($lancamento->id, 1, 5)) }}</td>
                                    <td class="center-align">{{ $lancamento->noTipo }}</td>
                                    <td>{{ $lancamento->dsObservacao }}</td>
                                    <td>{{ $lancamento->noCliente }}</td>
                                    <td class="center-align">
                                        {{ date('d/m/Y \à\s H:i', strtotime($lancamento->createdAt))}}
                                    </td>
                                    <td class="right-align text-darken-4
                                        {{ $lancamento->booRetirada ? ' red-text' : ' blue-text' }}">
                                        {{ $lancamento->booRetirada ? '-' : '' }}
                                        {{ \App\Utils\Utils::money($lancamento->vlTotal) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="center-align red-text text-lighten-3">
                                        Nenhum registro encontrado.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
