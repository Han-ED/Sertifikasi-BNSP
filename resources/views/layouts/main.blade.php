<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
     {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

        <link href="{{ url('assets/css/about.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/activity.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/dashboard.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/footer.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/home.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/navbar.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/news.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/styleAll.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/contact.css') }}" rel="stylesheet">
        <link href="{{ url('assets/css/admin/newsCreate.css') }}" rel="stylesheet">

    {{-- buat masukin konten --}}
    @include('components.navbarNew')
        @yield('container')


    {{-- JS --}}
    <script src="{{ asset('assets/js/navbar.js') }}" defer></script>
    <script src="{{ asset('assets/js/home.js') }}" defer></script>
</body>
</html>
