<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Peta Harga Tanah')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        #map {
            height: 100vh;
            width: 100%;
        }
    </style>
    @stack('styles') <!-- For additional custom styles -->
</head>

<body class="bg-gray-100">
    @include('users.partials.navbar')

    @yield('content') <!-- Content of the page -->

    @stack('scripts') <!-- For additional custom scripts -->
</body>

</html>
