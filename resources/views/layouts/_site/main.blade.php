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
    <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,500,700|Open+Sans" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('site/css/vendor/bootstrap.min.css')}}">
    <link rel="stylesheet" href=" {{ asset('site/css/style.min.css')}}">
    <link rel="stylesheet" href="{{ asset('site/css/icomoon.css')}}">
    <link rel="stylesheet" href="{{ asset('site/css/template-bs5.css')}}">
    <link rel="stylesheet" href="{{ asset('site/css/custom.css')}}">
    <link href="{{ asset('site/css/enlight-modern.css')}}" rel="stylesheet">
    @yield('head')

</head>

<body>
    {{-- Todo o corpo da pagina será colocado aqui! --}}
    @yield('content')
</body>

</html>