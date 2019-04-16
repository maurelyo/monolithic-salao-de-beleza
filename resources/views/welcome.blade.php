<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Lience Software') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet" type="text/css">

        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .links > a {
                color: #2e302e;
                padding: 0 25px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .flex-center.position-ref.full-height {
                background: url({{ asset('images/bibinails.png') }}) no-repeat center center fixed;
                background-size: 50%;
            }

            .footer {
                position: absolute;
                bottom: 120px;
            }

            .footer > a {
                text-decoration: none;
                padding: 0 20px;
            }

            .footer > a:hover {
                filter: grayscale(20%);
            }
        </style>
    </head>
    <body>
        <div class="flex-center position-ref full-height">
            @if (Route::has('login'))
                <div class="top-right links">
                    @auth
                        <a href="{{ url('/home') }}">Página Inicial</a>
                    @else
                        <a href="{{ route('login') }}">Acesso Restrito</a>

                        {{--@if (Route::has('register'))--}}
                            {{--<a href="{{ route('register') }}">Cadastre-se</a>--}}
                        {{--@endif--}}
                    @endauth
                </div>
            @endif
            <div class="footer">
                <a href="https://api.whatsapp.com/send?phone=5561982369199&text=Olá,%20encontrei%20seu%20site%20bibinails.com.br%20e%20gostaria%20de%20agendar%20um%20horário."
                   title="WhatsApp"
                   target="_blank">
                    <img src="{{ asset('images/iconfinder_whatsapp_gold.png') }}"
                         width="62px" alt="WhatsApp">
                </a>
                <a href="https://www.instagram.com/unhasdabibiana/" target="_blank"
                   title="Instagram">
                    <img src="{{ asset('images/iconfinder_instagram_gold.png') }}"
                         width="62px" alt="Instagram">
                </a>
                <a href="https://www.facebook.com/Unhas-Decoradas-da-Bibiana-130873553728825/" target="_blank"
                   title="Facebook">
                    <img src="{{ asset('images/iconfinder_facebook_gold.png') }}"
                         width="62px" alt="Facebook">
                </a>
            </div>
        </div>
    </body>
</html>
