<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Smart Digital Banking System')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Link the external CSS file --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="app-wrapper">
    @yield('content')
</div>
</body>
</html>
