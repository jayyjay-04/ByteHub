<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <title>

        {{ $title ?? 'ByteHub' }}

    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-[#eef0f3]">

    <x-alert-error />

    {{-- Header --}}
    @include('layouts.header')

    <div class="flex">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Content --}}
        <main id="mainContent" class="flex-1 p-6 transition-all duration-300">

            @yield('content')

        </main>

    </div>

    <!-- Html5 QR Code Library -->

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <!-- Page Scripts -->

    @stack('scripts')

</body>

</html>

<script>
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
