@extends('layouts.app')

@section('content')
    <main class="mn-inner">
        <div class="row">
            <div class="col s12 m12 l12">
                @if(!empty($produtos->all()))
                <div class="card">
                    <div class="card-content">
                        <div class="row">
                            <span class="card-title">Produtos</span>
                        </div>
                        <table id="produto-index" class="display responsive-table highlight">
                            <thead>
                            <tr>
                                <th class="center-align">Código de barras</th>
                                <th>Descrição</th>
                                <th>Observação</th>
                                <th class="center-align">Desconto promocional</th>
                                <th class="center-align">Última atualização</th>
                                <th class="right-align">Valor em Dinheiro (R$)</th>
                                <th class="right-align">Valor em Cartão (R$)</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($produtos as $produto)
                                <tr>
                                    <td class="center-align">
                                        @if($produto->co_produto){{$produto->co_produto}}@else - @endif
                                    </td>
                                    <td>{{ $produto->no_produto }}</td>
                                    <td>
                                         @if($produto->ds_observacao){{$produto->ds_observacao}}@else<i>Sem observação</i>@endif
                                    </td>
                                    <td class="center-align">
                                        @if($produto->nu_desconto_promocional){{$produto->nu_desconto_promocional}} %@else - @endif
                                    </td>
                                    <td class="center-align">{{ date('d/m/Y \à\s H:i', strtotime($produto->updated_at))}}</td>
                                    <td class="right-align">{{ number_format($produto->vl_venda, 2, ',', '.') }}</td>
                                    <td class="right-align">{{ number_format($produto->vl_venda_cartao, 2, ',', '.') }}</td>
                                    <td>
                                        <div class="acoes-listagem">
                                            <div class="show-on-hover">
                                                @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
                                                @if (Route::has('produto.edit'))
                                                    <a href="{{ route("produto.edit", $produto) }}"
                                                       class="waves-effect waves-light btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Editar produto">
                                                        <i class="material-icons grey-text text-darken-1">edit</i>
                                                    </a>
                                                @endif
                                                @if (Route::has('produto.destroy'))
                                                    <a data-url="{{ route('produto.destroy', $produto) }}"
                                                       class="modal-confirmacao waves-effect waves-red btn-flat btn-floating tooltipped"
                                                       data-position="bottom" data-tooltip="Excluir produto">
                                                        <i class="material-icons grey-text text-darken-1">delete_outline</i>
                                                    </a>
                                                @endif
                                                @endunlessrole
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col s12 center-align">
                                {{ $produtos->links() }}
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="no-content">
                    <i class="material-icons">local_mall</i>
                    <p>
                        Nenhum produto cadastrado
                    </p>
                </div>
                @endif
            </div>
            <div class="fixed-action-btn" style="bottom: 68px; right: 24px;">
                @unlessrole(\App\Domain\PerfilEntity::NO_PERFIL_USUARIO_COMUM)
                @if (Route::has('produto.create'))
                    <a class="btn-floating btn-large pink darken-3 tooltipped"
                       data-position="left" data-tooltip="Criar produto"
                       href="{{ route('produto.create') }}">
                        <i class="large material-icons rotate">add</i>
                    </a>
                @endif
                @endunlessrole
            </div>
        </div>
    </main>
@endsection