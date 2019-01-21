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
                        <li class="tab col s3 {{ isset($comanda) ? '' : 'disabled' }}"><a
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
                    </div>
                </div>
            </div>
            @if(isset($comanda) && isset($comandaSubtotal))
                <div class="col s12 m12 l4">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-options">
                                <ul>
                                    <li>
                                        @if (Route::has('comanda.index'))
                                            <a href="{{ route('comanda.index') }}" class="tooltipped"
                                               data-position="bottom" data-tooltip="Fechar">
                                                <i class="material-icons">close</i>
                                            </a>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                            <span class="card-title">Subtotal</span>
                            <div class="row">
                                <div class="stats-info">
                                    <ul>
                                        @forelse($comandaSubtotal as $item)
                                            <li>{{ $item->no_produto }}
                                                <div class="percent-info blue-text text-darken-3 right">{{ number_format($item->vl_venda, 2, ',', '.') }}</div>
                                            </li>
                                        @empty
                                            <li class="center-align">Nenhum item na comanda.</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/comanda.create.js') }}" defer></script>
    </main>
@endsection