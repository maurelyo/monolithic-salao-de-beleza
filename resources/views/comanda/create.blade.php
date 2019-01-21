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
        </div>
        <script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
        <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.bundle.js') }}" defer></script>
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>
        <script src="{{ asset('js/custom/comanda.create.js') }}" defer></script>
    </main>
@endsection