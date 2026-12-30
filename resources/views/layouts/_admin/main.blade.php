<!DOCTYPE html>
<html lang="@yield('language', 'pt-PT')">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="sgSchool - Painel moderno de gestão escolar para universidades">
    <meta name="keywords" content="educação, painel, universidade, gestão, administração">
    <meta name="author" content="Agostinho Pedro">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#ffffff">
    <meta name="referrer" content="strict-origin-when-cross-origin">

    <title>@yield('title', 'sgSchool')</title>
    @yield('head')
    <link rel="stylesheet" href="{{ asset('dashboard/assets/css/action-buttons.css') }}">

</head>

<body>
    @yield('content')
    <script src="{{ asset('dashboard/assets/js/admin-table-pagination.js') }}" defer></script>
</body>

</html>