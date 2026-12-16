<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('amreta.nama')) @hasSection('title') · {{ config('amreta.nama') }} @endif</title>
    <meta name="description" content="@yield('description', config('amreta.tagline').' — '.config('amreta.nama'))">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <a class="skip" href="#konten">Lewati ke konten</a>
    @include('partials.header')
    <main id="konten">
        @yield('content')
    </main>
    @include('partials.footer')
    <script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
