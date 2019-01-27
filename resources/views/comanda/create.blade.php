@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12">
                <div class="page-title">
                    @if(isset($comanda))
                        Editar comanda
                    @else
                        Nova comanda
                    @endif
                </div>
            </div>
            <div class="col s12 m12 l8">
                <div class="card">
                    <ul class="tabs">
                        <li class="tab col s3"><a href="#tab-cliente">1. Cliente</a></li>
                        <li class="tab col s3 {{ isset($comanda) ? '' : 'disabled' }}"><a
                                    class="{{ isset($active) && $active == 'tab-servico' ? 'active' : '' }}"
                                    href="#tab-servico">2. Serviços</a></li>
                        <li class="tab col s3  {{ isset($comanda) ? '' : 'disabled' }}"><a
                                    class="{{ isset($active) && $active == 'tab-produto' ? 'active' : '' }}"
                                    href="#tab-produto">3. Produtos</a></li>
                        <li class="tab col s3 {{ isset($comanda) ? '' : 'disabled' }}"><a
                                    class="{{ isset($active) && $active == 'tab-pagamento' ? 'active' : '' }}"
                                    href="#tab-pagamento">4. Pagamento</a></li>
                    </ul>
                    <div class="card-content">
                        <div class="row">
                            <div id="tab-cliente" class="col s12">
                                @include('comanda.create-cliente')
                            </div>
                            <div id="tab-servico" class="col s12">
                                @if(isset($comanda) && isset($servicos) && isset($profissionals) && isset($comandaServicos))
                                    @include('comanda.create-servico')
                                @endif
                            </div>
                            <div id="tab-produto" class="col s12">
                                @if(isset($comanda) && isset($produtos) && isset($comandaProdutos))
                                    @include('comanda.create-produto')
                                @endif
                            </div>
                            <div id="tab-pagamento" class="col s12">
                                @if(isset($comanda) && isset($produtos) && isset($comandaProdutos))
                                    @include('comanda.create-pagamento')
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col s12 m6 left-align m-t-sm">
                                @if (Route::has('comanda.index'))
                                    <a class="waves-effect waves-grey btn-flat"
                                       href="{{ route('comanda.index') }}">
                                        <i class="material-icons left">arrow_back</i>
                                        Voltar
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if(isset($comanda) && isset($comandaResumo))
                <div class="col s12 m12 l2">
                    <div class="card stats-card">
                        <div class="card-content">
                            <div class="card-options">
                                <ul>
                                    <li class="red-text"><span class="badge cyan lighten-1">pagar</span></li>
                                </ul>
                            </div>
                            <span class="card-title">Total</span>
                            <h6 class="m-t-sm blue-grey-text"><b>Pagamento cartão</b></h6>
                            <h5 class="">R$ {{ number_format($subtotalOpcao, 2, ',', '.') }}</h5>
                            <div class="divider"></div>
                            <h6 class="m-t-md text-success blue-grey-text"><b>Pagamento</b></h6>
                            <h4 class="text-success stats-counter">R$ <span class="counter">{{ $subtotal }}</span></h4>
                        </div>
                    </div>
                </div>
                <div class="col s12 m12 l2">
                    <div class="card stats-card">
                        <div class="card-content">
                            <div class="card-options">
                                <ul>
                                    <li class="red-text">
                                        <span class="badge lighten-1 {{ $booPago ? 'green' : 'red' }}">
                                             {{ $booPago ? 'pago' : 'receber' }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <span class="card-title">Faltam</span>
                            <h6 class="m-t-sm blue-grey-text"><b>Receber com taxa</b></h6>
                            <h5 class="">R$ {{ number_format($totalOpcao, 2, ',', '.') }}</h5>
                            <div class="divider"></div>
                            <h6 class="m-t-md text-success blue-grey-text"><b>Receber</b></h6>
                            <h4 class="text-success stats-counter">R$ <span class="counter">{{ $total }}</span></h4>
                        </div>
                    </div>
                </div>
                <div class="col s12 m12 l4">
                    <div class="card stats-card">
                        <div class="card-content">
                            <div class="card-options">
                                <ul>
                                    @if ($booPagametoComCartao && $booPago && $troco)
                                        <li class="red-text"><span class="badge yellow lighten-3 grey-text text-darken-2">taxa</span></li>
                                    @endif
                                </ul>
                            </div>
                            <span class="card-title">Troco</span>
                            <h5 class="text-success center-align m-t-n-xxl">R$ {{ number_format($troco, 2, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col s12 l4">
                    <div class="card">
                        <div class="card-content">
                            <span class="card-title">Resumo da comanda</span>
                            <div class="row">
                                <table class="no-m-l no-m-r highlight table-border-bottom">
                                    <thead>
                                    <tr>
                                        <th class="center-align">Qtde.</th>
                                        <th>Descrição</th>
                                        <th class="center-align">Unitário<br>(R$)</th>
                                        <th class="right-align">Total<br>(R$)</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @forelse($comandaResumo as $item)
                                        <tr class="no-m-t no-m-b">
                                            <td class="center-align">{{ $item->nu_quantidade }}</td>
                                            <td>{{ $item->no_produto }}
                                                {!! ($item->nu_desconto_promocional) ? '<span class="badge-off">' . $item->nu_desconto_promocional . '% OFF</span>' : '' !!}
                                            </td>
                                            <td class="valor-extrato center-align">{{ number_format($item->vl_venda, 2, ',', '.') }}</td>
                                            <td class="valor-extrato blue-grey-text right-align">{{ number_format($item->nu_total, 2, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="center-align">Nenhum item na comanda.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                    @if (Route::has('comanda.update') && isset($comanda) && !$comanda->in_pago)
                                    @if ($booPago)
                                        <a class="waves-effect waves-light btn btn-full-width" href="#"
                                           onclick="event.preventDefault(); document.getElementById('fechar-comanda-form').submit();">
                                            Fechar comanda
                                        </a>
                                    @else
                                        <a class="waves-effect waves-light btn btn-full-width disabled tooltipped"
                                           href="#"
                                           data-position="top" data-tooltip="Falta valor a receber">
                                            Fechar comanda
                                        </a>
                                    @endif
                                    @endif
                            </div>
                        </div>
                    </div>
                </div>
                @if (Route::has('comanda.update') && isset($comanda))
                    <form id="fechar-comanda-form" action="{{ route('comanda.update', $comanda) }}" method="POST" style="display: none;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="vl_total" name="vl_total" value="{{ $totalPago }}">
                        <input type="hidden" id="in_pago" name="in_pago" value="1">
                        <input type="hidden" id="in_pago_cartao" name="in_pago_cartao" value="{{ $booPagametoComCartao ? 1 : 0 }}">
                    </form>
                @endif
            @endif
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>
        <script src="{{ asset('plugins/counter-up-master/jquery.counterup.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/comanda.create.js') }}" defer></script>
    </main>
@endsection