<!DOCTYPE html>
{{-- Usado para obter a lingua --}}
<html lang="@yield('language', 'pt-AO')">

<head>

    {{-- MetaTags do projecto --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="sgSchool - Painel moderno de gestão escolar para universidades">
    <meta name="keywords" content="educação, painel, universidade, gestão, administração">
    <meta name="author" content="Agostinho Pedro">
    <title>@yield('title', 'sgSchool')</title>
    {{-- Estilo principal da HomePage --}}

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site/css/vendor/bootstrap.min.css')}}">
    <link rel="stylesheet" href=" {{ asset('site/css/style.min.css')}}">
    <link rel="stylesheet" href="{{ asset('site/css/icomoon.css')}}">
    <link rel="stylesheet" href="{{ asset('site/css/template-bs5.css')}}">
    <link rel="stylesheet" href="{{ asset('site/css/custom.css')}}">
    <link href="{{ asset('site/css/enlight-modern.css')}}" rel="stylesheet">
    @yield('head')
    <style>
        * {
            box-sizing: border-box;
        }

        @media (min-width: 1200px) {
            .container {
                width: 96% !important;
                max-width: 1800px !important;
            }
        }

        @media (min-width: 1600px) {
            .container {
                width: 94% !important;
                max-width: 2000px !important;
            }
        }

        @media (min-width: 2000px) {
            .container {
                width: 92% !important;
                max-width: 2200px !important;
            }
        }

        /* Botões da navBar da HomePage */
        .probootstrap-navbar .btn-inscricao {
            border-radius: 18px !important;
            padding: 12px 24px !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            height: auto !important;
        }

        /* Secção Sobre */
        .about-section .container {
            width: 90%;
            max-width: 1250px;
        }

        .about-section .probootstrap-flex-block {
            width: 100%;
        }

        .about-section .probootstrap-text {
            width: 100%;
            max-width: 100%;
            padding: 45px 55px;
        }

        /* Logótipo SGSchool */
        .probootstrap-navbar .sgschool-logo {
            display: inline-flex !important;
            align-items: center;
            gap: 10px;
            padding: 25px 15px;
            margin: 0;
            color: #222 !important;
            font-size: 25px !important;
            font-weight: 800 !important;
            letter-spacing: 1px;
            text-decoration: none !important;
            line-height: 1;
            white-space: nowrap;
            visibility: visible !important;
            opacity: 1 !important;
        }

        .probootstrap-navbar .sgschool-logo i {
            font-size: 32px;
            color: #5855E4 !important;
        }

        .probootstrap-navbar .sgschool-logo .school-text {
            color: #5855E4 !important;
        }

        .probootstrap-navbar .sgschool-logo:hover {
            text-decoration: none !important;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .probootstrap-navbar .sgschool-logo {
                font-size: 21px !important;
                padding: 15px 10px;
            }

            .probootstrap-navbar .sgschool-logo i {
                font-size: 27px;
            }
        }

        @media (max-width: 767px) {
            .about-section .container {
                width: 100%;
            }

            .about-section .probootstrap-text {
                padding: 30px 20px;
            }
        }
    </style>

</head>

<body>
    {{-- Todo o corpo da pagina será colocado aqui! --}}
    @yield('content')

</body>

</html>