@extends('errors::illustrated-layout')

@section('code', '503')
@section('title', __('Servico indisponivel'))

@section('image')
<div style="background-image: url({{ asset('/svg/503.svg') }});" class="absolute pin bg-cover bg-no-repeat md:bg-left lg:bg-center">
</div>
@endsection

@section('message', __($exception->getMessage() ?: __('Desculpe, estamos trabalhando em algumas novidades. Por favor, volte em breve :)')))
