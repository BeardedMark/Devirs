<!DOCTYPE html>
<html lang="ru">

<head>
    <meta name="robots" content="noindex, nofollow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', '1SWEB - 1С для клиентов')</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flextrap@1.0.15/dist/reset.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flextrap@1.0.15/dist/style.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('base.css') }}">
    @stack('styles')

</head>

<body>
    @yield('app-content')

    <script src="{{ asset('js/scripts.js') }}"></script>
    @stack('scripts')
</body>

</html>
